<?php require_once('passwordProtection.php');
 require_once __DIR__ . '/db.php';
$conn = db_mysqli();
$sql = "SELECT
    d.id AS devis_id,
    d.date_creation,
    d.statut AS statut_devis,
    d.remise,
    d.tva,
    c.nm_rs AS client_nom,
    c.email AS client_email,
    co.id AS numero_commande,
    f.id AS facture_id,
    f.statut AS statut_facture,
    SUM(dp.quantite * ca.prix) * (1 - d.remise / 100) * (1 + d.tva / 100) AS total_ttc
FROM devis d
JOIN client c ON c.id = d.client_id
JOIN divis_produit dp ON dp.devis_id = d.id
JOIN carrelage ca ON ca.id = dp.carrelage_id
LEFT JOIN commmande co ON co.devis_id = d.id
LEFT JOIN facture f ON f.commande_id = co.id
GROUP BY d.id
ORDER BY d.date_creation DESC";
    
 $result = $conn->query($sql) or die($conn->error);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="logotitle.png" type="logotitle">
    <script src="AdminScript.js" defer></script>
    <link rel="stylesheet" href="AdminStyle.css">
    <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
      <script src="action_facture.js" defer></script>

    <title>Admin</title>
</head>
<body>
    <header>
        <img src="logo.png" alt="logo">
        <div>
            <nav>
                <ul>
                       <li><a href="home.php">Accueil</a></li>
                </ul>
                <ul>
                    <li><a href="devis.php">Devis</a></li>
                    <li><a href="commande.php">Commandes</a></li>
                     <li><a href="facture.php">Facturation</a></li>
           
                </ul>
                <ul>
                       <li><a href="<?php echo getenv("MAIL_UI_URL") ?: "#"; ?>">Boite de réception</a></li>
                       <li><a href="Client.php">Clients</a></li>
                </ul>
                <ul>
                       <li><a href="produit.php">Catalogue</a></li>
                </ul>
                <ul>
                       <li><a href="logout.php">Deconnexion</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <h1>Facturation</h1>
        <div >
            <input type="search" placeholder="Rechercher..." class="search">
            <select name="" id="">
                <option value="" selected disabled hidden>Trier</option>
                <option value="">ID Facture</option>
                <option value="">A-Z</option>
                <option value="">Z-A</option>
                <option value="">Plus Chere</option>
                <option value="">Mois Chere</option>
            </select>
        </div>
        <div>
         
            <table>
               <thead><tr>
        <td><strong>Devis</strong></td>
        <td><strong>Date</strong></td>
        <td><strong>Client</strong></td>
        <td><strong>Email</strong></td>
        <td><strong>Total TTC</strong></td>
        <td><strong>Statut devis</strong></td>
        <td><strong>Facture</strong></td>
        <td><strong>Action</strong></td>
    </tr></thead>
    <tbody><?php while ($row = $result->fetch_assoc()):?>
<tr>
<td>#<?= $row['devis_id'] ?></td>
<td><?= date('d/m/Y', strtotime($row['date_creation'])) ?></td>
<td><?= htmlspecialchars($row['client_nom']) ?></td>
<td><?= htmlspecialchars($row['client_email']) ?></td>
<td><?= number_format($row['total_ttc'], 2) ?> DH</td>
<td><?= htmlspecialchars($row['statut_devis']) ?></td>
<td>
    <?php if ($row['facture_id']): ?>
        <span style="color:#16a34a;font-weight:600"><?= htmlspecialchars($row['statut_facture']) ?></span>
    <?php else: ?>
        <span style="color:#aaa;font-size:12px">—</span>
    <?php endif; ?>
</td>
<td class="actions">
    <button title="Voir le devis" onclick="window.open('devis-view.php?id=<?= $row['devis_id'] ?>', '_blank')">
        <i class="fa fa-eye"></i>
    </button>

    <?php if ($row['facture_id']): ?>
    <button title="Modifier la facture" onclick="modifierFacture(<?= $row['numero_commande'] ?>)">
        <i class="fa fa-pen"></i>
    </button>
    <button title="Supprimer la facture" onclick="return confirmerSuppressionFacture(<?= $row['numero_commande'] ?>)">
        <i class="fa fa-trash"></i>
    </button>
    <?php endif; ?>
</td>
</tr>
<?php endwhile;?></tbody>
            </table>
        </div>


<div class="overlay" id="overlayFactureModif"></div>
<div class="modal" id="modalFactureModif">
<h2>Modifier la facture</h2>

<form id="facture-modif" method="POST">

<label>Statut de la facture</label>
<select name="statut" id="factureStatut">
    <option value="impayé">Impayée</option>
    <option value="payé">Payée</option>
</select>

<button class="btn-submit">Enregistrer</button>
<button type="button" class="btn-close" onclick="fermerModifFacture()">Fermer</button>

</form>
</div>





<div class="overlay" id="overlayFactureView"></div>
<div class="modal modal-view" id="modalFactureView">
<h2>Détails de la facture</h2>

<p><strong>Client :</strong> <span id="vClientF"></span></p>
<p><strong>Email :</strong> <span id="vEmailF"></span></p>
<p><strong>Statut facture :</strong> <span id="vStatutF"></span></p>

<table style="width:100%; margin-top:10px">
<thead>
<tr>
<th>Produit</th>
<th>Référence</th>
<th>Format</th>
<th>Qté</th>
<th>Prix</th>
</tr>
</thead>
<tbody id="vProduitsF"></tbody>
</table>

<p><strong>Total TTC :</strong> <span id="vTotalF"></span></p>

<button class="btn-close" onclick="fermerConsultFacture()">Fermer</button>
</div>

    </main>
</body>
</html>