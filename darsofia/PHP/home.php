 <?php 
require_once('passwordProtection.php');


// --- Connexion à la DB ---
require_once __DIR__ . '/db.php';
$pdo = db_pdo();

// --- Clients ---
$clients = $pdo->query("SELECT * FROM client ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
$total_clients = count($clients);

// --- Total visites globales ---
$visiteurs = $pdo->query("SELECT * FROM visiteurs ORDER BY last_visit DESC")->fetchAll(PDO::FETCH_ASSOC);
$total_visites = array_sum(array_column($visiteurs, 'visites'));

// --- Nombre total de visites aujourd'hui ---
$today = date("Y-m-d");
$stmt = $pdo->prepare("SELECT SUM(visites) as total_visites_today FROM visiteurs WHERE DATE(last_visit) = ?");
$stmt->execute([$today]);
$total_visites_today = $stmt->fetch(PDO::FETCH_ASSOC)['total_visites_today'] ?? 0;

// Pour Chart.js : labels et données (un seul point aujourd'hui)
$labels = [$today];
$data_visites = [$total_visites_today];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Dashboard</title>
    <link rel="stylesheet" href="AdminStyle.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>/* --- Variables de Design --- */
:root {
    --primary-color: #4361ee;
    --primary-light: #4361ee15;
    --bg-color: #f8f9fd;
    --card-bg: #ffffff;
    --text-dark: #2b2d42;
    --text-gray: #8d99ae;
    --border-color: #edf2f4;
    --shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    --radius: 12px;
}

/* --- Global & Container --- */
.admin-main {
    font-family: 'Inter', -apple-system, sans-serif;
    background-color: var(--bg-color);
    padding: 2rem;
    color: var(--text-dark);
}

.admin-main h1 {
    font-size: 1.8rem;
    margin-bottom: 2rem;
    font-weight: 700;
}

/* --- Bouton Visiter le site --- */
.visit-site-simple {
    display: inline-block;
    text-decoration: none;
    color: var(--primary-color);
    font-weight: 600;
    margin-bottom: 1.5rem;
    padding: 8px 16px;
    background: var(--primary-light);
    border-radius: 8px;
    transition: all 0.3s ease;
}

.visit-site-simple:hover {
    background: var(--primary-color);
    color: white;
    transform: translateX(5px);
}

/* --- Grille du Dashboard --- */
.dashboard {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

/* --- Cartes (Cards) --- */
.card {
    background: var(--card-bg);
    padding: 1.5rem;
    border-radius: var(--radius);
    border: 1px solid var(--border-color);
    box-shadow: var(--shadow);
    flex: 1 1 calc(50% - 20px); /* Deux colonnes pour les petites cartes */
}

.card h3 {
    font-size: 1rem;
    color: var(--text-gray);
    margin-top: 0;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 8px;
}

.badge {
    font-size: 2.2rem;
    font-weight: 800;
    color: var(--primary-color);
    display: block;
}

/* --- Tableau des Clients --- */
.card table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1rem;
}

.card th {
    background-color: #f1f3f9;
    color: var(--text-gray);
    font-weight: 600;
    font-size: 0.85rem;
    text-transform: uppercase;
    padding: 12px;
    text-align: left;
}

.card td {
    padding: 14px 12px;
    border-bottom: 1px solid var(--border-color);
    font-size: 0.95rem;
}

.card tr:last-child td {
    border-bottom: none;
}

.card tr:hover td {
    background-color: #fcfdfe;
}

/* Style spécifique pour le type de client */
.card td:nth-child(3) {
    font-weight: 600;
    color: var(--primary-color);
}

/* --- Graphique --- */
canvas {
    max-height: 350px;
    width: 100% !important;
    margin-top: 1rem;
}

/* --- Responsive --- */
@media (max-width: 768px) {
    .card {
        flex: 1 1 100% !important;
    }
    
    .card {
        overflow-x: auto; /* Permet au tableau de défiler sur mobile */
    }
}</style>
</head>
<body>

<header>
    <img src="logo.png" alt="logo">
    <nav>
        <ul><li><a href="Acceuille.php" class="active">Accueil</a></li></ul>
        <ul><li><a href="devis.php">Devis</a></li><li><a href="commande.php">Commandes</a></li><li><a href="facture.php">Facturation</a></li></ul>
        <ul><li><a href="<?php echo getenv("MAIL_UI_URL") ?: "#"; ?>">Boite de réception</a></li><li><a href="Client.php">Clients</a></li></ul>
        <ul><li><a href="produit.php">Catalogue</a></li></ul>
        <ul><li><a href="logout.php">Déconnexion</a></li></ul>
    </nav>
</header>

<main class="admin-main">
<a href="Acceuille.php" class="visit-site-simple" target="_blank">
    Visiter mon site <span class="arrow">↗</span>
</a>


   <h1>Tableau de bord</h1>

   <section class="dashboard">

        <div class="card">
            <h3>👥 Total des visites</h3>
            <span class="badge"><?= $total_visites ?></span>
        </div>

        <div class="card">
            <h3>🧑 Clients inscrits</h3>
            <span class="badge"><?= $total_clients ?></span>
        </div>

        <div class="card" style="flex:1 1 100%; text-align:left;">
            <h3>📋 Liste des clients</h3>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Type</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Ville</th>
                    <th>Adresse</th>
                </tr>
                <?php foreach($clients as $c): ?>
                <tr>
                    <td><?= $c['id'] ?></td>
                    <td><?= htmlspecialchars($c['nm_rs']) ?></td>
                    <td><?= htmlspecialchars($c['type']) ?></td>
                    <td><?= htmlspecialchars($c['email']) ?></td>
                    <td><?= htmlspecialchars($c['phone']) ?></td>
                    <td><?= htmlspecialchars($c['ville']) ?></td>
                    <td><?= htmlspecialchars($c['adresse']) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <div class="card" style="flex:1 1 100%; text-align:left;">
            <h3>📈 Nombre total de visites des clients aujourd'hui (<?= $today ?>)</h3>
            <canvas id="visitesTodayChart"></canvas>
        </div>

   </section>

</main>

<script>
const ctx = document.getElementById('visitesTodayChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            label: "Visites globales clients aujourd'hui",
            data: <?= json_encode($data_visites) ?>,
            fill: true,
            borderColor: 'rgba(54, 162, 235, 1)',
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            tension: 0.3,
            pointRadius: 5
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: true } },
        scales: {
            y: { beginAtZero:true, title: { display:true, text:'Nombre de visites' }, stepSize:1 },
            x: { title: { display:true, text:'Date' } }
        }
    }
});
</script>

</body>
</html>
