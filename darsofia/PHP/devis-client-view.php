<?php
session_start();
if (!isset($_SESSION['client_id'])) {
    header("Location: login-signup.php");
    exit;
}

require_once __DIR__ . '/db.php';
$conn = db_mysqli();

$id         = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$client_id  = (int)$_SESSION['client_id'];

if (!$id) { header("Location: Profil.php"); exit; }

// Sécurité : le devis doit appartenir au client connecté
$stmt = $conn->prepare("
    SELECT
        d.id, d.date_creation, d.date_echeance,
        d.statut, d.remise, d.tva, d.mode_paiment,
        c.nm_rs AS client_nom, c.email AS client_email,
        c.phone AS client_tel, c.adresse AS client_adresse,
        c.ville AS client_ville
    FROM devis d
    JOIN client c ON c.id = d.client_id
    WHERE d.id = ? AND d.client_id = ?
");
$stmt->bind_param("ii", $id, $client_id);
$stmt->execute();
$devis = $stmt->get_result()->fetch_assoc();

if (!$devis) { header("Location: Profil.php"); exit; }

// Produits du devis
$stmtP = $conn->prepare("
    SELECT
        ca.nom, ca.reference, ca.marque,
        ca.largeur, ca.longeur, ca.prix,
        dp.quantite,
        (dp.quantite * ca.prix) AS total_ligne
    FROM divis_produit dp
    JOIN carrelage ca ON ca.id = dp.carrelage_id
    WHERE dp.devis_id = ?
");
$stmtP->bind_param("i", $id);
$stmtP->execute();
$produits = $stmtP->get_result()->fetch_all(MYSQLI_ASSOC);

// Calculs
$sous_total_brut = array_sum(array_column($produits, 'total_ligne'));
$remise_montant  = $sous_total_brut * ($devis['remise'] / 100);
$total_ht        = $sous_total_brut - $remise_montant;
$tva_montant     = $total_ht * ($devis['tva'] / 100);
$total_ttc       = $total_ht + $tva_montant;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
    <title>Devis N° <?= str_pad($devis['id'], 5, '0', STR_PAD_LEFT) ?> – DARSOFIA</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4f7f9;
            color: #222;
        }

        .toolbar {
            background: #fff;
            border-bottom: 1px solid #e5e5e5;
            padding: 14px 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            position: sticky;
            top: 0;
            z-index: 10;
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
        }
        .toolbar a {
            color: #0056b3;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }
        .toolbar a:hover { text-decoration: underline; }
        .toolbar span { color: #bbb; }
        .toolbar .title-bar {
            font-size: 15px;
            font-weight: 700;
            color: #222;
        }
        .btn-print {
            margin-left: auto;
            background: #0056b3;
            color: #fff;
            border: none;
            padding: 9px 22px;
            border-radius: 6px;
            font-weight: 700;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-print:hover { background: #003d82; }

        /* PAGE */
        .page {
            width: 794px;
            min-height: 1000px;
            margin: 36px auto;
            background: #fff;
            padding: 52px 56px;
            box-shadow: 0 4px 24px rgba(0,0,0,.12);
            border-radius: 4px;
        }

        /* EN-TÊTE */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 3px solid #0056b3;
            padding-bottom: 24px;
            margin-bottom: 32px;
        }
        .header-left img { height: 52px; }
        .company-name {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 2px;
            color: #111;
            margin-top: 6px;
        }
        .company-sub { font-size: 12px; color: #999; letter-spacing: 1px; }

        .header-right { text-align: right; }
        .devis-label {
            font-size: 26px;
            font-weight: 800;
            color: #0056b3;
            text-transform: uppercase;
            letter-spacing: 3px;
        }
        .devis-num { font-size: 14px; color: #666; margin-top: 4px; }
        .devis-dates { margin-top: 10px; font-size: 12px; color: #777; line-height: 1.9; }

        /* META */
        .meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 32px;
            gap: 20px;
        }
        .meta-box {
            background: #f7f9fc;
            border-left: 4px solid #0056b3;
            padding: 14px 18px;
            flex: 1;
            font-size: 13px;
            line-height: 1.9;
            border-radius: 0 4px 4px 0;
        }
        .meta-box h4 {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #aaa;
            margin-bottom: 6px;
        }

        /* STATUT */
        .statut-badge {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .statut-brouillon  { background:#eee;    color:#555; }
        .statut-envoyé     { background:#dbeafe; color:#1d4ed8; }
        .statut-validé     { background:#dcfce7; color:#16a34a; }
        .statut-refusé     { background:#fee2e2; color:#dc2626; }

        /* TABLEAU */
        .section-title {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #aaa;
            margin-bottom: 10px;
        }
        table.produits {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
            font-size: 13px;
        }
        table.produits thead tr { background: #0056b3; color: #fff; }
        table.produits thead th {
            padding: 10px 12px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
        }
        table.produits thead th:last-child,
        table.produits tbody td:last-child { text-align: right; }
        table.produits tbody tr { border-bottom: 1px solid #eee; }
        table.produits tbody tr:nth-child(even) { background: #f9fbff; }
        table.produits tbody td { padding: 10px 12px; }

        table.produits tfoot td { padding: 8px 12px; font-size: 13px; }
        table.produits tfoot .label { color: #888; text-align: right; }
        table.produits tfoot .val   { text-align: right; font-weight: 600; }
        table.produits tfoot tr.total-ttc td {
            background: #0056b3;
            color: #fff;
            font-size: 15px;
            font-weight: 800;
        }
        table.produits tfoot tr.total-ttc .val { color: #7dd3fc; }

        .footer-note {
            margin-top: 40px;
            border-top: 1px solid #eee;
            padding-top: 16px;
            font-size: 11px;
            color: #bbb;
            text-align: center;
            line-height: 1.9;
        }

        @media print {
            body { background: #fff; }
            .toolbar, header, footer { display: none !important; }
            .page { margin: 0; box-shadow: none; padding: 28px 36px; }
        }

        @media (max-width: 850px) {
            .page { width: 100%; margin: 0; padding: 24px 16px; box-shadow: none; }
            .meta { flex-direction: column; }
        }
    </style>
</head>
<body>

<!-- Toolbar non-imprimable -->
<div class="toolbar">
    <a href="Profil.php">← Retour à mon profil</a>
    <span>/</span>
    <span class="title-bar">Devis N° <?= str_pad($devis['id'], 5, '0', STR_PAD_LEFT) ?></span>
    <button class="btn-print" onclick="window.print()">🖨 Imprimer / PDF</button>
</div>

<div class="page">

    <!-- EN-TÊTE -->
    <div class="header">
        <div class="header-left">
            <img src="logo.png" alt="Darsofia">
            <div class="company-name">DARSOFIA</div>
            <div class="company-sub">Carrelage &amp; Revêtements</div>
        </div>
        <div class="header-right">
            <div class="devis-label">Devis</div>
            <div class="devis-num">N° <?= str_pad($devis['id'], 5, '0', STR_PAD_LEFT) ?></div>
            <div class="devis-dates">
                Date de création : <strong><?= date('d/m/Y', strtotime($devis['date_creation'])) ?></strong><br>
                Date d'échéance : <strong><?= date('d/m/Y', strtotime($devis['date_echeance'])) ?></strong><br>
                Mode de paiement : <strong><?= htmlspecialchars($devis['mode_paiment']) ?></strong>
            </div>
        </div>
    </div>

    <!-- CLIENT + STATUT -->
    <div class="meta">
        <div class="meta-box">
            <h4>Client</h4>
            <strong><?= htmlspecialchars($devis['client_nom']) ?></strong><br>
            <?= htmlspecialchars($devis['client_email']) ?><br>
            <?= htmlspecialchars($devis['client_tel']) ?><br>
            <?= htmlspecialchars($devis['client_adresse']) ?>, <?= htmlspecialchars($devis['client_ville']) ?>
        </div>
        <div class="meta-box">
            <h4>Statut</h4>
            <span class="statut-badge statut-<?= htmlspecialchars($devis['statut']) ?>">
                <?= htmlspecialchars($devis['statut']) ?>
            </span>
            <br><br>
            <?php if ($devis['remise'] > 0): ?>
                Remise appliquée : <strong><?= $devis['remise'] ?>%</strong><br>
            <?php endif; ?>
            TVA : <strong><?= $devis['tva'] ?>%</strong>
        </div>
    </div>

    <!-- PRODUITS -->
    <div class="section-title">Détail des produits</div>
    <table class="produits">
        <thead>
            <tr>
                <th>#</th>
                <th>Produit</th>
                <th>Référence</th>
                <th>Format (cm)</th>
                <th>Marque</th>
                <th>Qté</th>
                <th>Prix unit. (DH)</th>
                <th>Total HT (DH)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produits as $i => $p): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><strong><?= htmlspecialchars($p['nom']) ?></strong></td>
                <td><?= htmlspecialchars($p['reference']) ?></td>
                <td><?= $p['largeur'] ?> × <?= $p['longeur'] ?></td>
                <td><?= htmlspecialchars($p['marque']) ?></td>
                <td><?= $p['quantite'] ?></td>
                <td><?= number_format($p['prix'], 2) ?></td>
                <td><?= number_format($p['total_ligne'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6"></td>
                <td class="label">Sous-total brut</td>
                <td class="val"><?= number_format($sous_total_brut, 2) ?> DH</td>
            </tr>
            <?php if ($devis['remise'] > 0): ?>
            <tr>
                <td colspan="6"></td>
                <td class="label">Remise (<?= $devis['remise'] ?>%)</td>
                <td class="val" style="color:#dc2626">− <?= number_format($remise_montant, 2) ?> DH</td>
            </tr>
            <?php endif; ?>
            <tr>
                <td colspan="6"></td>
                <td class="label">Total HT</td>
                <td class="val"><?= number_format($total_ht, 2) ?> DH</td>
            </tr>
            <tr>
                <td colspan="6"></td>
                <td class="label">TVA (<?= $devis['tva'] ?>%)</td>
                <td class="val"><?= number_format($tva_montant, 2) ?> DH</td>
            </tr>
            <tr class="total-ttc">
                <td colspan="6"></td>
                <td class="label" style="color:rgba(255,255,255,.7)">Total TTC</td>
                <td class="val"><?= number_format($total_ttc, 2) ?> DH</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer-note">
        Ce devis est valable jusqu'au <?= date('d/m/Y', strtotime($devis['date_echeance'])) ?>.<br>
        DARSOFIA – Carrelage &amp; Revêtements &nbsp;|&nbsp; Pour toute question, contactez-nous.
    </div>

</div>

</body>
</html>
