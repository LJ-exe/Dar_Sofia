<?php
require_once __DIR__ . '/db.php';
$conn = db_mysqli();

$action = $_GET['action'] ?? null;
$id     = $_GET['id'] ?? null;

/* ======================================================
   CHARGER DEVIS + PRODUITS (POUR MODIFICATION)
   ====================================================== */
if ($action === 'charger' && $id) {

    // Infos devis
    $stmt = $conn->prepare("
        SELECT statut, tva, remise
        FROM devis
        WHERE id = ?
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $devis = $stmt->get_result()->fetch_assoc();

    // Produits du devis
    $stmtP = $conn->prepare("
        SELECT 
            dp.carrelage_id,
            dp.quantite,
            ca.nom
        FROM divis_produit dp
        JOIN carrelage ca ON ca.id = dp.carrelage_id
        WHERE dp.devis_id = ?
    ");
    $stmtP->bind_param("i", $id);
    $stmtP->execute();
    $produits = $stmtP->get_result()->fetch_all(MYSQLI_ASSOC);

    echo json_encode([
        'statut'   => $devis['statut'],
        'tva'      => $devis['tva'],
        'remise'   => $devis['remise'],
        'produits' => $produits
    ]);
    exit;
}

/* ======================================================
   CONSULTER DEVIS (DÉTAIL COMPLET)
   ====================================================== */
if ($action === 'consulter' && $id) {

    // Infos devis + client
    $stmt = $conn->prepare("
        SELECT 
            d.statut,
            c.nm_rs AS client_nom,
            c.email AS client_email
        FROM devis d
        JOIN client c ON c.id = d.client_id
        WHERE d.id = ?
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $info = $stmt->get_result()->fetch_assoc();

    // Produits détaillés
    $stmtP = $conn->prepare("
        SELECT 
            ca.nom,
            ca.reference,
            ca.largeur,
            ca.longeur,
            ca.prix,
            dp.quantite
        FROM divis_produit dp
        JOIN carrelage ca ON ca.id = dp.carrelage_id
        WHERE dp.devis_id = ?
    ");
    $stmtP->bind_param("i", $id);
    $stmtP->execute();
    $produits = $stmtP->get_result()->fetch_all(MYSQLI_ASSOC);

    // Totaux
    $stmtT = $conn->prepare("
        SELECT 
            SUM(dp.quantite * ca.prix) * (1 - d.remise/100) AS total_ht,
            SUM(dp.quantite * ca.prix) * (1 - d.remise/100) * (1 + d.tva/100) AS total_ttc
        FROM devis d
        JOIN divis_produit dp ON dp.devis_id = d.id
        JOIN carrelage ca ON ca.id = dp.carrelage_id
        WHERE d.id = ?
        GROUP BY d.id
    ");
    $stmtT->bind_param("i", $id);
    $stmtT->execute();
    $totaux = $stmtT->get_result()->fetch_assoc();

    echo json_encode([
        'client_nom'    => $info['client_nom'],
        'client_email'  => $info['client_email'],
        'statut'        => $info['statut'],
        'produits'      => $produits,
        'sous_total_ht' => $totaux['total_ht'] ?? 0,
        'sous_total_ttc'=> $totaux['total_ttc'] ?? 0
    ]);
    exit;
}

/* ======================================================
   MODIFIER DEVIS + PRODUITS
   ====================================================== */
if ($action === 'modifier' && $id && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $conn->begin_transaction();

    try {
        // Mise à jour devis
        $stmt = $conn->prepare("
            UPDATE devis
            SET statut = ?, tva = ?, remise = ?
            WHERE id = ?
        ");
        $stmt->bind_param(
            "sdii",
            $_POST['statut'],
            $_POST['tva'],
            $_POST['remise'],
            $id
        );
        $stmt->execute();

        // Supprimer anciennes lignes
        $stmtDel = $conn->prepare("
            DELETE FROM divis_produit WHERE devis_id = ?
        ");
        $stmtDel->bind_param("i", $id);
        $stmtDel->execute();

        // Réinsérer lignes produits
        foreach ($_POST['carrelage_id'] as $i => $carrelage_id) {
            $quantite = $_POST['quantite'][$i];

            $stmtIns = $conn->prepare("
                INSERT INTO divis_produit (devis_id, carrelage_id, quantite)
                VALUES (?, ?, ?)
            ");
            $stmtIns->bind_param(
                "iii",
                $id,
                $carrelage_id,
                $quantite
            );
            $stmtIns->execute();
        }
        // ... (début du code inchangé)

if ($_POST['statut'] === 'validé') {

    // 3️⃣ INSERT COMMANDE
    // Changement : Utilisation de $id au lieu de $devis_id
    $sqlCommande = "INSERT INTO commmande (devis_id, date_commande, statut) VALUES (?, NOW(), ?)";

    $statut_commande = 'en cours';

    $stmtCommande = $conn->prepare($sqlCommande);
    // CORRECTION ICI : on utilise $id
    $stmtCommande->bind_param("is", $id, $statut_commande); 
    $stmtCommande->execute();

    $commande_id = $conn->insert_id;

    // 4️⃣ INSERT FACTURE
    $sqlFacture = "INSERT INTO facture (commande_id, statut) VALUES (?, ?)";
    $statut_facture = 'impayé';

    $stmtFacture = $conn->prepare($sqlFacture);
    $stmtFacture->bind_param("is", $commande_id, $statut_facture);
    $stmtFacture->execute();
}

// ... (fin du code)

        $conn->commit();
        header("Location: devis.php?updated=1");
        exit;

    } catch (Exception $e) {
        $conn->rollback();
        die("Erreur modification devis : " . $e->getMessage());
    }
}

/* ======================================================
   SUPPRIMER DEVIS (ET SES PRODUITS)
   ====================================================== */
if ($action === 'supprimer' && $id) {

    $conn->begin_transaction();

    try {
        $stmt = $conn->prepare("
            DELETE FROM divis_produit WHERE devis_id = ?
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $stmt = $conn->prepare("
            DELETE FROM devis WHERE id = ?
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $conn->commit();
        header("Location: devis.php?deleted=1");
        exit;

    } catch (Exception $e) {
        $conn->rollback();
        die("Erreur suppression devis : " . $e->getMessage());
    }
}

/* ======================================================
   ACTION INVALIDE
   ====================================================== */
http_response_code(400);
echo "Action invalide";
$conn->close();
