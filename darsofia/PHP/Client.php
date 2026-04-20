<?php
require_once('passwordProtection.php');
 require_once __DIR__ . '/db.php';
$conn = db_mysqli();
 $sql = 'SELECT * FROM client';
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
    <script src="AdminScript.js" defer></script>
    <script src="action_client.js" defer></script>
    <link rel="stylesheet" href="AdminStyle.css">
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
        <h1>Gestion Client</h1>
        <div >
            <input type="search" placeholder="Rechercher..." class="search">
            <select name="" id="">
                <option value="" selected disabled hidden>Trier</option>
                <option value="">ID</option>
                <option value="">A-Z</option>
                <option value="">Z-A</option>
            </select>
            <button class="btn-add" onclick="ouvrirModalAjout()">+ Nouveau</button>
        </div>
        <div>
            <table>
               <thead><tr>
        <td><strong>ID</strong></td>
        <td><strong>Name</strong></td>
        <td><strong>Type</strong></td>
        <td><strong>Email</strong></td>
        <td><strong>Telephone</strong></td><td><strong>Ville</strong></td>
      <td><strong>Adresse</strong></td>
      <td><strong>Action</strong></td>
    </tr></thead> 
   <tbody><?php while ($row = $result->fetch_assoc()):?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['nm_rs']; ?></td>
<td><?php echo $row['type']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['ville']; ?></td>
<td><?php echo $row['adresse']; ?></td>
<td class="actions">
    <button onclick="modifierClient(<?= $row['id'] ?>)">
        <i class="fa-solid fa-pen"></i>
    </button>

    <button onclick="consulterClient(<?= $row['id'] ?>)">
        <i class="fa-solid fa-eye"></i>
    </button>

    <button onclick="supprimerClient(<?= $row['id'] ?>)">
        <i class="fa-solid fa-trash"></i>
    </button>
</td>

</tr>
<?php endwhile;?></tbody> 
                
            </table>
        </div>


<!-- ================= MODAL MODIFICATION ================= -->
<div class="overlay" id="overlayClientModif"></div>
<div class="modal" id="modalClientModif">
<h2>Modifier Client</h2>

<form id="client-modif" method="POST">
<input type="hidden" id="clientId">

<label>Type</label>
<select id="typeClient" name="typeClient">
<option value="particulier">Particulier</option>
<option value="entreprise">Entreprise</option>
</select>

<label>Nom / Raison sociale</label>
<input type="text" id="nomClient" name="nm_rs">

<label>Email</label>
<input type="email" id="emailClient" name="email">

<label>Téléphone</label>
<input type="text" id="telephoneClient" name="phone">

<label>Ville</label>
<input type="text" id="villeClient" name="ville">

<label>Adresse</label>
<textarea id="adresseClient" name="adresse"></textarea>

<button class="btn-submit">Enregistrer</button>
<button type="button" class="btn-close" onclick="fermerModif()">Fermer</button>
</form>
</div>

<!-- ================= MODAL CONSULTATION ================= -->
<div class="overlay" id="overlayView"></div>
<div class="modal modal-view" id="modalView">
<h2>Détails du client</h2>

<p><strong>Type :</strong> <span id="vType"></span></p>
<p><strong>Nom :</strong> <span id="vNom"></span></p>
<p><strong>Email :</strong> <span id="vEmail"></span></p>
<p><strong>Téléphone :</strong> <span id="vPhone"></span></p>
<p><strong>Ville :</strong> <span id="vVille"></span></p>
<p><strong>Adresse :</strong> <span id="vAdresse"></span></p>

<button class="btn-close" onclick="fermerConsultation()">Fermer</button>
</div>
    </main>
</body>
</html>