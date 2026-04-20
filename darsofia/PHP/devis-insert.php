<?php

require_once __DIR__ . '/db.php';
$conn = db_mysqli();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $client_id      = $_POST['client_id'];
    $date_creation  = $_POST['dateCreation'];
    $date_echeance  = $_POST['dateEcheance'];
    $remise         = $_POST['remise'];
    $tva            = $_POST['tva'];
    $statut         = $_POST['statutDevis'];
    $mode_paiement  = $_POST['modePaiement'];

    $produits  = $_POST['carrelage_id'];
    $quantites = $_POST['quantite'];

    $conn->begin_transaction();

    try {

        // 1️⃣ INSERT DEVIS (inchangé)
        $sqlDevis = "INSERT INTO devis
        (client_id, date_creation, date_echeance, remise, tva, statut, mode_paiment)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sqlDevis);
        $stmt->bind_param(
            "issddss",
            $client_id,
            $date_creation,
            $date_echeance,
            $remise,
            $tva,
            $statut,
            $mode_paiement
        );
        $stmt->execute();

        $devis_id = $conn->insert_id;

        // 2️⃣ INSERT devis_produit (inchangé)
        $sqlProduit = "INSERT INTO divis_produit
        (devis_id, carrelage_id, quantite)
        VALUES (?, ?, ?)";

        $stmtProduit = $conn->prepare($sqlProduit);

        foreach ($produits as $index => $produit_id) {
            $qte = $quantites[$index];
            $stmtProduit->bind_param("iii", $devis_id, $produit_id, $qte);
            $stmtProduit->execute();
        }
/* ===========================
   👉 ICI TU AJOUTES LE CODE 👈
   =========================== */

/* 4️⃣ CALCUL DES TOTAUX */
$sqlTotalHT = "
    SELECT SUM(dp.quantite * ca.prix)
    FROM divis_produit dp
    JOIN carrelage ca ON ca.id = dp.carrelage_id
    WHERE dp.devis_id = ?
";
$stmt = $conn->prepare($sqlTotalHT);
$stmt->bind_param("i", $devis_id);
$stmt->execute();
$stmt->bind_result($total_ht_brut);
$stmt->fetch();
$stmt->close();

$total_ht = $total_ht_brut * (1 - ($remise / 100));
$total_ttc = $total_ht * (1 + ($tva / 100));

/* 5️⃣ UPDATE devis */
$stmt = $conn->prepare("
    UPDATE devis
    SET total_ht = ?, total_ttc = ?
    WHERE id = ?
");
$stmt->bind_param("ddi", $total_ht, $total_ttc, $devis_id);
$stmt->execute();
$stmt->close();


        // ================= RÈGLES DE GESTION =================
        // COMMANDE + FACTURE UNIQUEMENT SI devis accepté

        if ($statut === 'validé') {

            // 3️⃣ INSERT COMMANDE
            $sqlCommande = "INSERT INTO commmande
            (devis_id, date_commande, statut)
            VALUES (?, NOW(), ?)";

            $statut_commande = 'en cours';

            $stmtCommande = $conn->prepare($sqlCommande);
            $stmtCommande->bind_param("is", $devis_id, $statut_commande);
            $stmtCommande->execute();

            $commande_id = $conn->insert_id;

            // 4️⃣ INSERT FACTURE
            $sqlFacture = "INSERT INTO facture
            (commande_id, statut)
            VALUES (?, ?)";

            $statut_facture = 'impayé';

            $stmtFacture = $conn->prepare($sqlFacture);
            $stmtFacture->bind_param(
                "is",
                $commande_id,
                $statut_facture
            );
            $stmtFacture->execute();
        }

        // 5️⃣ COMMIT
        $conn->commit();
        // 🔁 REDIRECTION SELON LA SOURCE
if (isset($_POST['source']) && $_POST['source'] === 'client') {
    header("Location: devis-client-view.php?id=$devis_id");
} else {
    header("Location: devis.php?success=1");
}
exit;

        exit();

    } catch (Exception $e) {
        $conn->rollback();
        die("Erreur devis : " . $e->getMessage());
    }
}

$conn->close();
?>
