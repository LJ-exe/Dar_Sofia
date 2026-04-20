<?php
require_once('passwordProtection.php');
require_once __DIR__ . '/db.php';
$conn = db_mysqli();
$sql = 'SELECT * FROM carrelage';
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
    <script src="action_produit.js" defer></script>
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
        <h1>Articles</h1>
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
        <td><strong>Reference</strong></td>
        <td><strong>Nom</strong></td>
        <td><strong>Marque</strong></td>
        <td><strong>Mesures</strong></td>
        <td><strong>Prix UNitaire</strong></td>
        <td><strong>Statut</strong></td>
        <td><strong>Description</strong></td>
      <td><strong>Action</strong></td>
    </tr></thead> 
   <tbody><?php while ($row = $result->fetch_assoc()):?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['reference']; ?></td>
<td><?php echo $row['nom']; ?></td>
<td><?php echo $row['marque']; ?></td>
<td><?php echo $row['largeur'] . 'x' . $row['longeur']; ?></td>
<td><?php echo $row['prix'] . "dh"; ?></td>
<td><?php echo $row['statut']; ?></td>
<td><?php echo $row['description']; ?></td>
<td class="actions">
    <button title="Modifier" onclick="modifierProduit(<?= $row['id'] ?>)">
        <i class="fa fa-pen"></i>
    </button>

    <button title="Consulter" onclick="consulterProduit(<?= $row['id'] ?>)">
        <i class="fa fa-eye"></i>
    </button>

    <button title="Supprimer"
            onclick="return confirmerSuppressionProduit(<?= $row['id'] ?>)">
        <i class="fa fa-trash"></i>
    </button>
</td>

</tr>
<?php endwhile;?></tbody> 
                
            </table>
        </div>

<!-- ================= MODAL MODIFIER ================= -->
<div class="overlay" id="overlayProduitModif"></div>
<div class="modal" id="modalProduitModif">
<h2>Modifier produit</h2>

<form id="produit-modif" method="POST">
<input type="hidden" id="produitId">

<label>Nom</label>
<input type="text" id="prodNom" name="nom">

<label>Marque</label>
<input type="text" id="prodMarque" name="marque">

<label>Référence</label>
<input type="text" id="prodRef" name="reference">

<label>Longueur</label>
<input type="number" id="prodLong" name="longeur">

<label>Largeur</label>
<input type="number" id="prodLarg" name="largeur">

<label>Prix</label>
<input type="number" id="prodPrix" name="prix">

<label>Statut</label>
<select id="prodStatut" name="statut">
<option value="actif">Actif</option>
<option value="inactif">Inactif</option>
</select>

<label>Description</label>
<textarea id="prodDesc" name="description"></textarea>

<button class="btn-submit">Enregistrer</button>
<button type="button" class="btn-close" onclick="fermerModifProduit()">Fermer</button>
</form>
</div>

<!-- ================= MODAL CONSULTER ================= -->
<div class="overlay" id="overlayProduitView"></div>
<div class="modal modal-view" id="modalProduitView">
<h2>Détails produit</h2>

<p><strong>Nom :</strong> <span id="vNomP"></span></p>
<p><strong>Marque :</strong> <span id="vMarqueP"></span></p>
<p><strong>Référence :</strong> <span id="vRefP"></span></p>
<p><strong>Format :</strong> <span id="vFormatP"></span></p>
<p><strong>Prix :</strong> <span id="vPrixP"></span></p>
<p><strong>Statut :</strong> <span id="vStatutP"></span></p>
<p><strong>Description :</strong> <span id="vDescP"></span></p>

<button class="btn-close" onclick="fermerConsultProduit()">Fermer</button>
</div>

        <!-- Modal Ajouter Carlage -->
<div class="overlay" id="overlayAjout"></div>
<div class="modal" id="modalAjout">
    <h2>Ajouter un Carrelage</h2>

    <form id="formAjoutProduit"
      action="carrelage-insert.php"
      method="POST"
      enctype="multipart/form-data">

    <label>Photo du carrelage :</label>
    <input type="file" name="photoProduit" required>

    <label>Nom du carrelage :</label>
    <input type="text" name="nomProduit" required>

    <label>Marque :</label>
    <input type="text" name="marqueProduit" required>

    <label>Référence :</label>
    <input type="text" name="referenceProduit" required>

    <label>Format du carreau (cm) :</label>
    <div style="display:flex; gap:10px;">
        <input type="number" name="longueurCarreau" required>
        <input type="number" name="largeurCarreau" required>
    </div>

    <label>Prix HT</label>
    <input type="number" name="prixProduit" step="0.01" required>

    <label>Quantité de stock</label>
    <input type="number" name="stockProduit" required>

    <label>Description :</label>
    <textarea name="descriptionProduit"></textarea>

    <label>Statut :</label>
    <select name="statutProduit">
        <option value="actif">Actif</option>
        <option value="inactif">Inactif</option>
    </select>
        <button type="submit" class="btn-submit">Ajouter</button>
        <button type="button" class="btn-close" onclick="fermerModalAjout()">Fermer</button>
    </form>
</div>
    </main>
</body>
</html>