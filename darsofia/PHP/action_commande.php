<?php
require_once __DIR__ . '/db.php';
$conn = db_mysqli();

$action = $_GET['action'] ?? null;
$id     = $_GET['id'] ?? null;

/* ======================================================
   CHARGER COMMANDE (MODIFIER)
   ====================================================== */
if ($action === 'charger' && $id) {

    $stmt = $conn->prepare("
        SELECT statut
        FROM commmande
        WHERE id = ?
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    echo json_encode($stmt->get_result()->fetch_assoc());
    exit;
}

/* ======================================================
   CONSULTER COMMANDE (DÉTAIL COMPLET)
   ====================================================== */
if ($action === 'consulter' && $id) {

    // Infos commande + client
    $stmt = $conn->prepare("
        SELECT 
            co.statut,
            co.date_commande,
            c.nm_rs AS client_nom,
            c.email AS client_email
        FROM commmande co
        JOIN devis d ON co.devis_id = d.id
        JOIN client c ON d.client_id = c.id
        WHERE co.id = ?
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
        FROM devis d
        JOIN divis_produit dp ON d.id = dp.devis_id
        JOIN carrelage ca ON ca.id = dp.carrelage_id
        JOIN commmande co ON co.devis_id = d.id
        WHERE co.id = ?
    ");
    $stmtP->bind_param("i", $id);
    $stmtP->execute();
    $produits = $stmtP->get_result()->fetch_all(MYSQLI_ASSOC);

    // Total TTC
    $stmtT = $conn->prepare("
        SELECT 
            SUM(dp.quantite * ca.prix) * (1 - d.remise/100) * (1 + d.tva/100) AS total_ttc
        FROM commmande co
        JOIN devis d ON co.devis_id = d.id
        JOIN divis_produit dp ON dp.devis_id = d.id
        JOIN carrelage ca ON ca.id = dp.carrelage_id
        WHERE co.id = ?
        GROUP BY co.id
    ");
    $stmtT->bind_param("i", $id);
    $stmtT->execute();
    $total = $stmtT->get_result()->fetch_assoc();

    echo json_encode([
        'client_nom'   => $info['client_nom'],
        'client_email' => $info['client_email'],
        'statut'       => $info['statut'],
        'date_commande'=> $info['date_commande'],
        'produits'     => $produits,
        'total_ttc'    => $total['total_ttc'] ?? 0
    ]);
    exit;
}

/* ======================================================
   MODIFIER STATUT COMMANDE
   ====================================================== */
if ($action === 'modifier' && $id && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $conn->prepare("
        UPDATE commmande
        SET statut = ?
        WHERE id = ?
    ");
    $stmt->bind_param(
        "si",
        $_POST['statut'],
        $id
    );
    $stmt->execute();

    header("Location: commande.php?updated=1");
    exit;
}

/* ======================================================
   SUPPRIMER COMMANDE
   ====================================================== */
if ($action === 'supprimer' && $id) {

    $stmt = $conn->prepare("
        DELETE FROM commmande
        WHERE id = ?
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: commande.php?deleted=1");
    exit;
}

http_response_code(400);
echo "Action invalide";
