<?php
session_start();

require_once __DIR__ . '/db.php';
$pdo = db_pdo();

$produits = $pdo->query("SELECT * FROM carrelage")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Catalogue.css">
    <script src="Catalogue.js" defer></script>
    <script src="script.js" defer></script>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="icon" href="logotitle.png" type="image/png">
    <title>DARSOFIA - Catalogue</title>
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
    <main>
    <h1>Catalogue produits</h1>

    <div class="produit-container">
        <?php foreach ($produits as $p): ?>
            <div class="produit-card">
                <img src="image_catalogue/<?= $p['photo'] ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
                <h3><?= htmlspecialchars($p['nom']) ?></h3>

                <p><strong>Référence :</strong> <?= $p['reference'] ?></p>
                <p><strong>Dimensions :</strong> <?= $p['largeur'] ?> x <?= $p['longeur'] ?> cm</p>
                <p><strong>Prix :</strong> <?= $p['prix'] ?> DH</p>

                <form method="post" action="panier.php">
                    <input type="hidden" name="carrelage_id" value="<?= $p['id'] ?>">
                    <input type="number" name="quantite" value="1" min="1" required>
                    <button type="submit" name="add_panier">
                        <i class="fas fa-shopping-cart"></i> Ajouter au panier
                    </button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>

    <div style="text-align: center; margin-top: 30px;">
        <a href="dmdevis.php" class="btn-panier">🛒 Voir mon panier</a>
    </div>
</main>

    <footer>
        <p>&copy; DARSOFIA, Tous droits réservés.</p>
    </footer>
</body>
</html>