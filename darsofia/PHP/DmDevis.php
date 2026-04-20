<?php
session_start();

if (!isset($_SESSION['client_id'])) {
    header("Location: login-signup.php");
    exit;
}

require_once __DIR__ . '/db.php';
$pdo = db_pdo();

// Initialisation panier
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

/* ======================
   AJOUT AU PANIER
====================== */
if (isset($_POST['add_panier'])) {
    $id  = (int) $_POST['carrelage_id'];
    $qte = max(1, (int) $_POST['quantite']);

    $_SESSION['panier'][$id] = ($_SESSION['panier'][$id] ?? 0) + $qte;
}

/* ======================
   MISE À JOUR QUANTITÉS
====================== */
if (isset($_POST['update'])) {
    foreach ($_POST['quantite'] as $id => $qte) {
        if ($qte > 0) {
            $_SESSION['panier'][$id] = (int) $qte;
        }
    }
}

/* ======================
   SUPPRESSION PRODUIT
====================== */
if (isset($_GET['remove'])) {
    unset($_SESSION['panier'][$_GET['remove']]);
}

/* ======================
   PRODUITS DU PANIER
====================== */
$produits_panier = [];
if (!empty($_SESSION['panier'])) {
    $ids = implode(',', array_keys($_SESSION['panier']));
    $produits_panier = $pdo->query(
        "SELECT * FROM carrelage WHERE id IN ($ids)"
    )->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
    
<head>
     <link rel="stylesheet" href="style.css">
     <script src="script.js" defer></script>
<meta charset="UTF-8">

<title>Demande de devis</title>
<style>/* --- Conteneur Principal --- */
body {
    background-color: #f4f7f9;
    font-family: 'Poppins', sans-serif;
}

h1 {
    text-align: center;
    color: #0056b3;
    margin-top: 30px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* --- Table de Récapitulatif --- */
.table-wrapper {
    width: 90%;
    max-width: 800px;
    margin: 20px auto;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

table {
    width: 100%;
    min-width: 420px;
    border-collapse: collapse;
    background: white;
}

table th {
    background-color: #0056b3;
    color: white;
    padding: 15px;
    text-align: left;
    font-size: 0.9rem;
}

table td {
    padding: 15px;
    border-bottom: 1px solid #eee;
    color: #444;
}

/* Style de l'input quantité dans le tableau */
table input[type="number"] {
    width: 60px;
    padding: 5px;
    border: 1px solid #ddd;
    border-radius: 4px;
    text-align: center;
}

/* --- Boutons d'Action --- */
/* Bouton Modifier (Léger) */
button[name="update"] {
    display: block;
    margin: 10px auto;
    background: transparent;
    color: #0056b3;
    border: 1px solid #0056b3;
    padding: 8px 20px;
    border-radius: 5px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.3s;
}

button[name="update"]:hover {
    background: #e7f1ff;
}

/* Bouton Confirmer (Principal - Vert "Succès") */
button[type="submit"]:not([name="update"]) {
    display: block;
    width: 90%;
    max-width: 400px;
    margin: 30px auto;
    background-color: #27ae60; /* Vert pour la validation */
    color: white;
    border: none;
    padding: 18px;
    font-size: 1.1rem;
    font-weight: 600;
    border-radius: 8px;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(39, 174, 96, 0.3);
    transition: transform 0.2s, background 0.3s;
}

button[type="submit"]:not([name="update"]):hover {
    background-color: #219150;
    transform: translateY(-2px);
}

/* --- Liens de Navigation --- */
.back-link {
    display: block;
    text-align: center;
    margin-top: 15px;
    color: #666;
    text-decoration: none;
    font-size: 0.9rem;
}

.back-link:hover {
    text-decoration: underline;
    color: #0056b3;
}

/* Style du lien Supprimer (X) */
td a[href*="remove"] {
    text-decoration: none;
    font-size: 1.2rem;
    color: #e74c3c;
    transition: opacity 0.2s;
}

td a:hover {
    opacity: 0.7;
}
/* Style du lien "Retour au panier" transformé en bouton secondaire */
.back-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin: 20px auto;
    padding: 10px 20px;
    color: #0056b3; /* Bleu assorti à votre thème */
    background-color: #ffffff;
    border: 2px solid #0056b3;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    cursor: pointer;
}

/* Effet au survol */
.back-link:hover {
    background-color: #0056b3;
    color: #ffffff;
    box-shadow: 0 4px 8px rgba(0, 86, 179, 0.2);
    transform: translateX(-5px); /* Petit décalage vers la gauche pour suggérer le "retour" */
}

/* Ajout d'une petite flèche avant le texte via CSS */
.back-link::before {
    content: "←";
    margin-right: 8px;
    font-size: 1.1rem;
}</style>
</head>
<body>
<header>
        <div class="menu">
            <button class="menu-btn" aria-label="Ouvrir le menu">☰</button>
            <nav class="nav-menu">
                <ul>
                    <li><a href="Acceuille.php">Accueil</a></li>
                    <li><a href="Catalogue.php">Catalogue</a></li>
                    <li><a href="DmDevis.php">Demande de devis</a></li>
                    <li><a href="Contact.php">Support</a></li>
                    <li><a href="Profil.php">Profil</a></li>
                </ul>
            </nav>
        </div>
        <div class="logo"><a href="Acceuille.php"><img src="logo.png" alt="logo"></a></div>
        <div class="nav-droite">
            <a href="Profil.php"><img src="iconProfil.jpg" alt="Profil"></a>
            <a href="Panier.php"><img src="iconPanier.jpg" alt="Panier"></a>
        </div>
    </header>
<h1>🧾 Demande de devis</h1>

<?php if (!$produits_panier): ?>
    <p>Panier vide</p>
<?php else: ?>

<!-- ====== PANIER ====== -->
<form method="post">
<div class="table-wrapper"><table border="1" cellpadding="8">
<tr>
    <th>Produit</th>
    <th>Quantité</th>
    <th>Action</th>
</tr>

<?php foreach ($produits_panier as $p): ?>
<tr>
    <td><?= htmlspecialchars($p['nom']) ?></td>
    <td>
        <input
            type="number"
            name="quantite[<?= $p['id'] ?>]"
            value="<?= $_SESSION['panier'][$p['id']] ?>"
            min="1"
        >
    </td>
    <td>
        <a href="?remove=<?= $p['id'] ?>">❌</a>
    </td>
</tr>
<?php endforeach; ?>
</table></div>

<button type="submit" name="update">🔄 confirmer les modification</button>
</form>

<br>

<!-- ====== CONFIRMATION → devis-insert.php ====== -->
<form method="post" action="devis-insert.php">
    <input type="hidden" name="source" value="client">
    <!-- CHAMPS ATTENDUS PAR devis-insert.php -->
    <input type="hidden" name="client_id" value="<?= $_SESSION['client_id'] ?>">
    <input type="hidden" name="dateCreation" value="<?= date('Y-m-d') ?>">
    <input type="hidden" name="dateEcheance" value="<?= date('Y-m-d', strtotime('+30 days')) ?>">
    <input type="hidden" name="remise" value="0">
    <input type="hidden" name="tva" value="20">
    <input type="hidden" name="statutDevis" value="envoyé">
    <input type="hidden" name="modePaiement" value="non défini">

    <!-- PRODUITS DU PANIER -->
    <?php foreach ($_SESSION['panier'] as $carrelage_id => $quantite): ?>
        <input type="hidden" name="carrelage_id[]" value="<?= $carrelage_id ?>">
        <input type="hidden" name="quantite[]" value="<?= $quantite ?>">
    <?php endforeach; ?>

   <button type="submit" name="confirm_devis">
    ✅ Confirmer la commande (demande de devis)
</button>
</form>
<div style="text-align: center;">
    <a href="panier.php" class="back-link">Retour au panier</a>
</div>

<?php endif; ?>
 
    <footer>
        <p>
            &copy;DARSOFIA, Tout droits réserver.
        </p>
    </footer>
</body>
</html>
