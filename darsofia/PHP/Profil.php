<?php
require 'secure.php';
require_once __DIR__ . '/db.php';
$conn = db_mysqli();

$id = (int)$_SESSION['client_id'];

/* ===== CLIENT ===== */
$stmtC = $conn->prepare("SELECT * FROM client WHERE id = ?");
$stmtC->bind_param("i", $id);
$stmtC->execute();
$client = $stmtC->get_result()->fetch_assoc();

/* ===== DEVIS ===== */
$stmtD = $conn->prepare("SELECT * FROM devis WHERE client_id = ? ORDER BY date_creation DESC");
$stmtD->bind_param("i", $id);
$stmtD->execute();
$devis = $stmtD->get_result();

/* ===== COMMANDES (table = commmande) ===== */
$stmtCo = $conn->prepare("
    SELECT c.*, d.id AS devis_num
    FROM commmande c
    INNER JOIN devis d ON c.devis_id = d.id
    WHERE d.client_id = ?
    ORDER BY c.date_commande DESC
");
$stmtCo->bind_param("i", $id);
$stmtCo->execute();
$commandes = $stmtCo->get_result();

/* ===== FACTURES ===== */
$stmtF = $conn->prepare("
    SELECT f.*, c.id AS commande_num, d.total_ttc
    FROM facture f
    INNER JOIN commmande c ON f.commande_id = c.id
    INNER JOIN devis d ON c.devis_id = d.id
    WHERE d.client_id = ?
    ORDER BY f.date_facture DESC
");
$stmtF->bind_param("i", $id);
$stmtF->execute();
$factures = $stmtF->get_result();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>DARSOFIA – Mon Profil</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="profil.css">
<link rel="stylesheet" href="style.css">
<script src="script.js" defer></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
    <div class="profil-page">
<div class="profil-wrapper">

    <!-- ================= HEADER ================= -->
    <div class="profil-header">

        <h2><?= htmlspecialchars($client['nm_rs']) ?></h2>
        <p><?= htmlspecialchars($client['email']) ?></p>
    </div>

    <!-- ================= CONTENT ================= -->
    <div class="profil-content">

        <!-- ===== INFOS CLIENT ===== -->
        <div class="info-row">
            <span>Type</span>
            <strong><?= $client['type'] ?></strong>
        </div>
        <div class="info-row">
            <span>Ville</span>
            <strong><?= $client['ville'] ?></strong>
        </div>
        <div class="info-row">
            <span>Téléphone</span>
            <strong><?= $client['phone'] ?></strong>
        </div>

        <!-- ===== ACTIONS ===== -->
        <div class="profil-actions">
            <button class="btn-edit" onclick="openEditModal()">
    <i class="fa-solid fa-pen"></i> Modifier
</button>

            <form method="POST" action="logoutclient.php">
                <button type="submit" class="btn-logout">
                    <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
                </button>
            </form>

            <form method="POST" action="deleteAccount.php"
                  onsubmit="return confirm('Supprimer définitivement votre compte ?');">
                <button type="submit" class="btn-delete">
                    <i class="fa-solid fa-trash"></i> Supprimer
                </button>
            </form>
        </div>

        <!-- ===== DEVIS ===== -->
        <div class="section">
            <h3>Mes devis</h3>

            <?php if($devis && $devis->num_rows > 0): ?>
                <?php while($d = $devis->fetch_assoc()): ?>
                    <div class="sheet">
                        <strong>Devis #<?= $d['id'] ?></strong><br>
                        Création : <?= $d['date_creation'] ?><br>
                        Échéance : <?= $d['date_echeance'] ?><br>
                        Total TTC : <strong><?= $d['total_ttc'] ?> DH</strong><br>
                        Statut : <?= $d['statut'] ?><br><br>
                        <a href="devis-client-view.php?id=<?= $d['id'] ?>" target="_blank"
                           style="display:inline-block;padding:6px 14px;background:#0056b3;color:#fff;border-radius:5px;text-decoration:none;font-size:12px;font-weight:600;">
                            🧾 Voir le devis
                        </a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="empty">Aucun devis</p>
            <?php endif; ?>
        </div>

        <!-- ===== COMMANDES ===== -->
        <div class="section">
            <h3>Mes commandes</h3>

            <?php if($commandes && $commandes->num_rows > 0): ?>
                <?php while($c = $commandes->fetch_assoc()): ?>
                    <div class="commande-row">
                        <span>#<?= $c['id'] ?> (Devis #<?= $c['devis_num'] ?>)</span>
                        <span><?= $c['statut'] ?></span>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="empty">Aucune commande</p>
            <?php endif; ?>
        </div>

        <!-- ===== FACTURES ===== -->
        <div class="section">
            <h3>Mes factures</h3>

            <?php if($factures && $factures->num_rows > 0): ?>
                <?php while($f = $factures->fetch_assoc()): ?>
                    <div class="sheet">
                        <strong>Facture #<?= $f['id'] ?></strong><br>
                        Commande : #<?= $f['commande_num'] ?><br>
                        Date : <?= $f['date_facture'] ?><br>
                        Montant : <?= $f['total_ttc'] ?> DH<br>
                        Statut : <?= $f['statut'] ?>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="empty">Aucune facture</p>
            <?php endif; ?>
        </div>

    </div>
</div>
            </div>
<footer>
        <p>
            &copy;DARSOFIA, Tout droits réserver.
        </p>
    </footer>
    <!-- ===== MODAL MODIFIER PROFIL ===== -->
<div id="editModal" class="modal-overlay">
    <div class="modal-box">
        <h3>Modifier mon profil</h3>

        <form method="POST" action="updateProfile.php">
            <label>Nom / Raison sociale</label>
            <input type="text" name="nm_rs" value="<?= $client['nm_rs'] ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?= $client['email'] ?>" required>

            <label>Téléphone</label>
            <input type="text" name="phone" value="<?= $client['phone'] ?>" required>

            <label>Ville</label>
            <input type="text" name="ville" value="<?= $client['ville'] ?>" required>

            <label>Adresse</label>
            <input type="text" name="adresse" value="<?= $client['adresse'] ?>" required>

            <div class="modal-actions">
    <button type="submit" class="btn-save">Enregistrer</button>
    <button type="button" class="btn-cancel" onclick="closeEditModal()">Annuler</button>
</div>
        </form>
    </div>
</div>
<script>
function openEditModal() {
    document.getElementById("editModal").style.display = "flex";
}
function closeEditModal() {
    document.getElementById("editModal").style.display = "none";
}
</script>
</body>
</html>
