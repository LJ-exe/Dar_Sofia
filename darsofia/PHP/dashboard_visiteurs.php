<?php
session_start();

require_once __DIR__ . '/db.php';
$pdo = db_pdo();

// 1️⃣ Total des visites
$stmt = $pdo->query("SELECT SUM(visites) as total_visiteurs FROM visiteurs");
$total = $stmt->fetch(PDO::FETCH_ASSOC);
$_SESSION['global_visitors'] = $total['total_visiteurs'] ?? 0;

// 2️⃣ Récupérer tous les visiteurs
$stmt = $pdo->query("SELECT * FROM visiteurs ORDER BY last_visit DESC");
$visiteurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Visiteurs - Admin</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f9f9f9; padding:20px; }
        h1 { text-align:center; color:#333; }
        table { width:100%; border-collapse:collapse; margin-top:20px; }
        th, td { padding:10px; border:1px solid #ccc; text-align:center; }
        th { background:#555; color:#fff; }
        tr:nth-child(even) { background:#f2f2f2; }
        .total { font-size:1.2em; margin-bottom:10px; }
    </style>
</head>
<body>

<h1>📊 Dashboard des Visiteurs</h1>

<div class="total">
    Total visites globales : <?= $_SESSION['global_visitors'] ?>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Nom / Client ID</th>
        <th>Visites</th>
        <th>Première visite</th>
        <th>Dernière visite</th>
        <th>Page d'entrée</th>
        <th>Provenance</th>
    </tr>

    <?php foreach ($visiteurs as $v): ?>
    <tr>
        <td><?= $v['id'] ?></td>
        <td><?= htmlspecialchars($v['Nom']) ?></td>
        <td><?= $v['visites'] ?></td>
        <td><?= $v['first_visit'] ?></td>
        <td><?= $v['last_visit'] ?></td>
        <td><?= htmlspecialchars($v['entry_url']) ?></td>
        <td><?= htmlspecialchars($v['came_from_url']) ?></td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
