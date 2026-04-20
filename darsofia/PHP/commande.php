<?php require_once('passwordProtection.php');
 require_once __DIR__ . '/db.php';
$conn = db_mysqli();
$sql = "SELECT 
    co.id AS numero_commande,
    d.id AS devis_id,
    c.nm_rs AS client_nom,
    c.email AS client_email,
    co.statut AS statut_commende,
    co.date_commande AS dt,
    GROUP_CONCAT(
        CONCAT(ca.nom, ' (', dp.quantite, ')')
        SEPARATOR ' | '
    ) AS produits,   
SUM(dp.quantite * ca.prix)  * (1 - d.remise / 100) * (1 + d.tva / 100) AS sous_total_ttc
FROM commmande co
JOIN devis d ON co.devis_id = d.id
JOIN client c ON d.client_id = c.id join divis_produit dp ON d.id=dp.devis_id JOIN carrelage ca ON ca.id = dp.carrelage_id
GROUP BY d.id";
    
 $result = $conn->query($sql) or die($conn->error);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="logotitle.png" type="logotitle">
    <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
      <script src="action_commande.js" defer></script>

    <script src="AdminScript.js" defer></script>
    <link rel="stylesheet" href="AdminStyle.css">
    <title>Admin</title>
</head>
<body>
    
<header>
    <img src="logo.png" alt="logo">
    <nav>
        <ul><li><a href="home.php" class="active">Accueil</a></li></ul>
        <ul><li><a href="devis.php">Devis</a></li><li><a href="commande.php">Commandes</a></li><li><a href="facture.php">Facturation</a></li></ul>
        <ul><li><a href="<?php echo getenv("MAIL_UI_URL") ?: "#"; ?>">Boite de réception</a></li><li><a href="Client.php">Clients</a></li></ul>
        <ul><li><a href="produit.php">Catalogue</a></li></ul>
        <ul><li><a href="logout.php">Déconnexion</a></li></ul>
    </nav>
</header>

    <main>
        <h1>Commandes</h1>
        <div >
            <input type="search" placeholder="Rechercher..." class="search">
            <select name="" id="">
                <option value="" selected disabled hidden>Trier</option>
                <option value="">ID</option>
                <option value="">A-Z</option>
                <option value="">Z-A</option>
                <option value="">Plus Chere</option>
                <option value="">Mois Chere</option>
            </select>
        </div>
        <div>
            <table>
               <thead><tr>
        <td><strong>Numero Commande</strong></td>
        <td><strong>Nom ou Entreprise</strong></td>
        <td><strong>Email</strong></td>
      <td><strong>Produits</strong></td>
      <td><strong>Prix Total TTC</strong></td>
      <td><strong>Statut</strong></td>
      <td><strong>Date commande</strong></td>
      <td><strong>Action</strong></td>
    </tr></thead> 
    <tbody><?php while ($row = $result->fetch_assoc()):?>
<tr>
<td><?php echo $row['numero_commande']; ?></td>
<td><?php echo $row['client_nom']; ?></td>
<td><?php echo $row['client_email']; ?></td>
<td><?php echo $row['produits']; ?></td>
<td><?php echo $row['sous_total_ttc']; ?></td>
<td><?php echo $row['statut_commende']; ?></td>
<td><?php echo $row['dt']; ?></td>
<td class="actions">
    <button title="Modifier" onclick="modifierCommande(<?= $row['numero_commande'] ?>)">
        <i class="fa fa-pen"></i>
    </button>

    <button title="Consulter" onclick="consulterCommande(<?= $row['numero_commande'] ?>)">
        <i class="fa fa-eye"></i>
    </button>

    <button title="Supprimer"
            onclick="return confirmerSuppressionCommande(<?= $row['numero_commande'] ?>)">
        <i class="fa fa-trash"></i>
    </button>
</td>

</tr>
<?php endwhile;?></tbody>           
            </table>
        </div>
        <div class="overlay" id="overlayCommandeModif"></div>
<div class="modal" id="modalCommandeModif">
<h2>Modifier la commande</h2>

<form id="commande-modif" method="POST">

<label>Statut de la commande</label>
<select name="statut" id="commandeStatut">
    <option value="en cours">En cours</option>
    <option value="livré">Livrée</option>
    <option value="annulé">Annulée</option>
</select>

<button class="btn-submit">Enregistrer</button>
<button type="button" class="btn-close" onclick="fermerModifCommande()">Fermer</button>

</form>
</div>





<div class="overlay" id="overlayCommandeView"></div>
<div class="modal modal-view" id="modalCommandeView">
<h2>Détails de la commande</h2>

<p><strong>Client :</strong> <span id="vClientC"></span></p>
<p><strong>Email :</strong> <span id="vEmailC"></span></p>
<p><strong>Statut :</strong> <span id="vStatutC"></span></p>
<p><strong>Date :</strong> <span id="vDateC"></span></p>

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
<tbody id="vProduitsC"></tbody>
</table>

<p><strong>Total TTC :</strong> <span id="vTotalC"></span></p>

<button class="btn-close" onclick="fermerConsultCommande()">Fermer</button>
</div>

    </main>
</body>
</html>