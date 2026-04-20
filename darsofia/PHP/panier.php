<?php
session_start();

// Client obligatoirement connecté
if (!isset($_SESSION['client_id'])) {
    header("Location: login-signup.php");
    exit;
}

// Connexion DB
require_once __DIR__ . '/db.php';
$pdo = db_pdo();

// Initialiser le panier
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

/* =========================
   AJOUT AU PANIER
========================= */
if (isset($_POST['add_panier'])) {
    $id = (int)$_POST['carrelage_id'];
    $qte = max(1, (int)$_POST['quantite']);

    $_SESSION['panier'][$id] = ($_SESSION['panier'][$id] ?? 0) + $qte;
}

/* =========================
   MISE À JOUR QUANTITÉS
========================= */
if (isset($_POST['update_panier'])) {
    foreach ($_POST['quantite'] as $id => $qte) {
        if ($qte > 0) {
            $_SESSION['panier'][$id] = (int)$qte;
        }
    }
}

/* =========================
   SUPPRESSION PRODUIT
========================= */
if (isset($_GET['remove'])) {
    unset($_SESSION['panier'][$_GET['remove']]);
}

/* =========================
   RÉCUPÉRATION PRODUITS
========================= */
$produits = [];
if (!empty($_SESSION['panier'])) {
    $ids = implode(',', array_keys($_SESSION['panier']));
    $produits = $pdo->query("SELECT * FROM carrelage WHERE id IN ($ids)")
                    ->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Mon panier</title>
<style>/* Importation de la police pour la cohérence */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

:root {
    --bleu-principal: #0056b3;
    --bleu-clair: #f0f7ff;
    --blanc: #ffffff;
    --danger: #e74c3c;
    --gris-bordure: #e1e8ed;
    --ombre: 0 4px 12px rgba(0,0,0,0.08);
}

body {
    font-family: 'Poppins', sans-serif;
    background-color: #f8f9fa;
    color: #333;
    padding: 40px 20px;
    margin: 0;
}

h1 {
    text-align: center;
    color: var(--bleu-principal);
    font-weight: 600;
    margin-bottom: 30px;
}

/* --- Conteneur du Panier --- */
form {
    max-width: 900px;
    margin: 0 auto;
    background: var(--blanc);
    padding: 20px;
    border-radius: 12px;
    box-shadow: var(--ombre);
    overflow-x: auto;
}

.table-scroll {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

table {
    width: 100%;
    min-width: 420px;
    border-collapse: collapse;
    margin-bottom: 20px;
}

th {
    background-color: var(--bleu-clair);
    color: var(--bleu-principal);
    text-align: left;
    padding: 15px;
    font-weight: 600;
    border-bottom: 2px solid var(--bleu-principal);
}

td {
    padding: 15px;
    border-bottom: 1px solid var(--gris-bordure);
    vertical-align: middle;
}

tr:hover {
    background-color: #fafafa;
}

/* --- Style des Inputs --- */
input[type="number"] {
    width: 60px;
    padding: 8px;
    border: 2px solid var(--gris-bordure);
    border-radius: 6px;
    text-align: center;
    font-weight: bold;
    color: var(--bleu-principal);
    transition: border-color 0.3s;
}

input[type="number"]:focus {
    border-color: var(--bleu-principal);
    outline: none;
}

/* --- Boutons et Liens --- */
.actions {
    display: flex;
    justify-content: flex-end;
    gap: 15px;
    margin-top: 20px;
}

button[name="update_panier"] {
    background-color: var(--blanc);
    color: var(--bleu-principal);
    border: 2px solid var(--bleu-principal);
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

button[name="update_panier"]:hover {
    background-color: var(--bleu-principal);
    color: white;
}

/* Boutons de confirmation en bas */
.btn-confirm {
    display: inline-block;
    background-color: var(--bleu-principal);
    color: white;
    padding: 15px 30px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    margin-top: 20px;
    transition: background 0.3s;
    box-shadow: 0 4px 6px rgba(0,86,179,0.2);
}

.btn-confirm:hover {
    background-color: #003d82;
}

.btn-retour {
    display: inline-block;
    color: #666;
    text-decoration: none;
    margin-top: 20px;
    font-size: 0.9rem;
}

.btn-retour:hover {
    text-decoration: underline;
}

/* Style spécifique pour la suppression */
.remove-link {
    text-decoration: none;
    font-size: 1.2rem;
    color: var(--danger);
    transition: transform 0.2s;
    display: inline-block;
}

.remove-link:hover {
    transform: scale(1.2);
}</style>
</head>
<body>

<h1>🛒 Mon panier</h1>

<?php if (!$produits): ?>
    <p>Votre panier est vide.</p>
    <a href="Catalogue.php">⬅ Retour au catalogue</a>
<?php else: ?>

<form method="post">
<div class="table-scroll">
<table>
    <tr>
        <th>Produit</th>
        <th>Quantité</th>
        <th>Supprimer</th>
    </tr>

    <?php foreach ($produits as $p): ?>
    <tr>
        <td><?= htmlspecialchars($p['nom']) ?></td>
        <td>
            <input type="number"
                   name="quantite[<?= $p['id'] ?>]"
                   value="<?= $_SESSION['panier'][$p['id']] ?>"
                   min="1">
        </td>
        <td>
            <a href="?remove=<?= $p['id'] ?>" class="remove-link">🗑️</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>

<div class="actions">
    <button type="submit" name="update_panier">
        🔄 confirmer les modification
    </button>
</div>
</form>

<div style="text-align: center; margin-top: 40px;">
    <a href="dmdevis.php" class="btn-confirm">
        ✅ Confirmer la commande (demande de devis)
    </a>
    <br>
    <a href="Catalogue.php" class="btn-retour">⬅ Retour au catalogue</a>
</div>
<?php endif; ?>

</body>
</html>
