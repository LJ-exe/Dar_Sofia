<?php
require_once('passwordProtection.php');
require_once __DIR__ . '/db.php';
$conn = db_mysqli();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header("Location: devis.php"); exit; }

// Infos devis + client
$stmt = $conn->prepare("
    SELECT
        d.id, d.date_creation, d.date_echeance,
        d.statut, d.remise, d.tva, d.mode_paiment,
        c.nm_rs AS client_nom, c.email AS client_email,
        c.phone AS client_tel, c.adresse AS client_adresse,
        c.ville AS client_ville
    FROM devis d
    JOIN client c ON c.id = d.client_id
    WHERE d.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$devis = $stmt->get_result()->fetch_assoc();
if (!$devis) { header("Location: devis.php"); exit; }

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
    <title>Devis N° <?= $devis['id'] ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f0f0f0;
            color: #222;
        }

        .toolbar {
            background: #111;
            color: #fff;
            padding: 12px 32px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .toolbar a {
            color: #aaa;
            text-decoration: none;
            font-size: 14px;
        }
        .toolbar a:hover { color: #fff; }
        .toolbar span { color: #555; }

        .btn-print {
            margin-left: auto;
            background: #c8a96e;
            color: #111;
            border: none;
            padding: 8px 20px;
            border-radius: 4px;
            font-weight: 700;
            cursor: pointer;
            font-size: 14px;
            letter-spacing: 0.5px;
        }
        .btn-print:hover { background: #b8935a; }

        /* ---- PAGE DEVIS ---- */
        .page {
            width: 794px;
            min-height: 1123px;
            margin: 30px auto;
            background: #fff;
            padding: 48px 52px;
            box-shadow: 0 4px 24px rgba(0,0,0,.15);
        }

        /* EN-TÊTE */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 3px solid #111;
            padding-bottom: 24px;
            margin-bottom: 32px;
        }
        .header-left img { height: 56px; }
        .header-left .company-name {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: 2px;
            color: #111;
            margin-top: 6px;
        }
        .header-left .company-sub {
            font-size: 12px;
            color: #777;
            letter-spacing: 1px;
        }
        .header-right { text-align: right; }
        .header-right .devis-label {
            font-size: 28px;
            font-weight: 800;
            color: #c8a96e;
            text-transform: uppercase;
            letter-spacing: 3px;
        }
        .header-right .devis-num {
            font-size: 14px;
            color: #555;
            margin-top: 4px;
        }
        .header-right .devis-dates {
            margin-top: 10px;
            font-size: 12px;
            color: #666;
            line-height: 1.8;
        }

        /* BLOC CLIENT */
        .meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 32px;
        }
        .meta-box {
            background: #f7f7f7;
            border-left: 4px solid #c8a96e;
            padding: 14px 18px;
            width: 48%;
            font-size: 13px;
            line-height: 1.9;
            border-radius: 0 4px 4px 0;
        }
        .meta-box h4 {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #999;
            margin-bottom: 6px;
        }
        .meta-box strong { color: #111; }

        /* BADGE STATUT */
        .statut-badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .statut-brouillon  { background: #eee;  color: #555; }
        .statut-envoyé     { background: #dbeafe; color: #1d4ed8; }
        .statut-validé     { background: #dcfce7; color: #16a34a; }
        .statut-refusé     { background: #fee2e2; color: #dc2626; }

        /* TABLEAU PRODUITS */
        .section-title {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #999;
            margin-bottom: 10px;
        }

        table.produits {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
            font-size: 13px;
        }
        table.produits thead tr {
            background: #111;
            color: #fff;
        }
        table.produits thead th {
            padding: 10px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 12px;
            letter-spacing: 0.4px;
        }
        table.produits thead th:last-child,
        table.produits tbody td:last-child { text-align: right; }

        table.produits tbody tr { border-bottom: 1px solid #eee; }
        table.produits tbody tr:nth-child(even) { background: #fafafa; }
        table.produits tbody td { padding: 10px 12px; }

        table.produits tfoot td {
            padding: 8px 12px;
            font-size: 13px;
        }
        table.produits tfoot .label { color: #777; text-align: right; }
        table.produits tfoot .val   { text-align: right; font-weight: 600; }
        table.produits tfoot tr.total-ttc td {
            background: #111;
            color: #fff;
            font-size: 15px;
            font-weight: 800;
        }
        table.produits tfoot tr.total-ttc td.val { color: #c8a96e; }

        /* NOTE BAS DE PAGE */
        .footer {
            margin-top: 40px;
            border-top: 1px solid #eee;
            padding-top: 16px;
            font-size: 11px;
            color: #aaa;
            text-align: center;
            line-height: 1.8;
        }

        /* PRINT */
        @media print {
            body { background: #fff; }
            .toolbar { display: none; }
            .page {
                margin: 0;
                box-shadow: none;
                padding: 28px 36px;
            }
        }

        @media (max-width: 860px) {
            .page {
                width: 100%;
                margin: 0;
                padding: 24px 16px;
                box-shadow: none;
                border-radius: 0;
            }
            .header { flex-direction: column; gap: 16px; }
            .header-right { text-align: left; }
            .meta { flex-direction: column; }
            .meta-box { width: 100%; }
            table.produits { min-width: 560px; }
            .page > div:has(table) { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        }

        @media (max-width: 860px) {
            .produits-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        }
    </style>
</head>
<body>

<div class="toolbar">
    <a href="devis.php">← Retour aux devis</a>
    <span>/</span>
    <span>Devis N° <?= $devis['id'] ?></span>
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
            <h4>Statut du devis</h4>
            <span class="statut-badge statut-<?= htmlspecialchars($devis['statut']) ?>">
                <?= htmlspecialchars($devis['statut']) ?>
            </span><br><br>
            <?php if ($devis['remise'] > 0): ?>
                Remise appliquée : <strong><?= $devis['remise'] ?>%</strong><br>
            <?php endif; ?>
            TVA : <strong><?= $devis['tva'] ?>%</strong>
        </div>
    </div>

    <!-- TABLEAU PRODUITS -->
    <div class="section-title">Détail des produits</div>
    <div class="produits-wrap">
    <table class="produits">
        <thead>
            <tr>
                <th>#</th>
                <th>Produit</th>
                <th>Référence</th>
                <th>Format (cm)</th>
                <th>Marque</th>
                <th>Qté</th>
                <th>Prix unit. (€)</th>
                <th>Total HT (€)</th>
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
                <td class="val"><?= number_format($sous_total_brut, 2) ?> €</td>
            </tr>
            <?php if ($devis['remise'] > 0): ?>
            <tr>
                <td colspan="6"></td>
                <td class="label">Remise (<?= $devis['remise'] ?>%)</td>
                <td class="val" style="color:#dc2626">− <?= number_format($remise_montant, 2) ?> €</td>
            </tr>
            <?php endif; ?>
            <tr>
                <td colspan="6"></td>
                <td class="label">Total HT</td>
                <td class="val"><?= number_format($total_ht, 2) ?> €</td>
            </tr>
            <tr>
                <td colspan="6"></td>
                <td class="label">TVA (<?= $devis['tva'] ?>%)</td>
                <td class="val"><?= number_format($tva_montant, 2) ?> €</td>
            </tr>
            <tr class="total-ttc">
                <td colspan="6"></td>
                <td class="label" style="color:#aaa">Total TTC</td>
                <td class="val"><?= number_format($total_ttc, 2) ?> €</td>
            </tr>
        </tfoot>
    </table>

    </div><!-- /produits-wrap -->

    <!-- PIED DE PAGE -->
    <div class="footer">
        Ce devis est valable jusqu'au <?= date('d/m/Y', strtotime($devis['date_echeance'])) ?>.<br>
        Pour toute question, contactez-nous — DARSOFIA, Carrelage &amp; Revêtements.
    </div>

</div>

</body>
</html>
