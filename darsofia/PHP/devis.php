<?php require_once('passwordProtection.php');
 require_once __DIR__ . '/db.php';
$conn = db_mysqli();
 
$sql ="SELECT 
    d.id AS devis_id,
    d.date_creation,
    d.date_echeance,
    d.statut AS devis_statut,
    d.remise,
    d.tva,
    d.mode_paiment,
    c.id AS client_id,
    c.nm_rs AS client_nom,
    c.email AS client_email,
    c.phone AS client_tel,

    GROUP_CONCAT(
        CONCAT(ca.nom, ' x', dp.quantite)
        SEPARATOR ' | '
    ) AS produits,

    SUM(dp.quantite * ca.prix) * (1 - d.remise / 100) AS sous_total_ht,
    SUM(dp.quantite * ca.prix)  * (1 - d.remise / 100) * (1 + d.tva / 100) AS sous_total_ttc

FROM devis d
JOIN client c ON c.id = d.client_id
JOIN divis_produit dp ON dp.devis_id = d.id
JOIN carrelage ca ON ca.id = dp.carrelage_id
GROUP BY d.id
";
 $result = $conn->query($sql) or die($conn->error);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" href="logotitle.png" type="logotitle">
    <script src="action_devis.js" defer></script>
    <script src="AdminScript.js" defer></script>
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
        <h1>Devis</h1>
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
        <td><strong>Devis</strong></td>
        <td><strong>nom ou entreprise</strong></td>
        <td><strong>Email</strong></td>
      <td><strong>Prix Total HT</strong></td>
      <td><strong>Prix Total TTC</strong></td>
      <td><strong>Statut</strong></td>
      <td><strong>Action</strong></td>
    </tr></thead> 
    <tbody><?php while ($row = $result->fetch_assoc()):?>
<tr>
<td><?php echo $row['devis_id']; ?></td>
<td><?php echo $row['client_nom']; ?></td>
<td><?php echo $row['client_email']; ?></td>
<td><?php echo $row['sous_total_ht']; ?></td>
<td><?php echo $row['sous_total_ttc']; ?></td>
<td><?php echo $row['devis_statut']; ?></td>
<td class="actions">
    <button title="Modifier" onclick="modifierDevis(<?= $row['devis_id'] ?>)">
        <i class="fa fa-pen"></i>
    </button>

    <button title="Consulter" onclick="consulterDevis(<?= $row['devis_id'] ?>)">
        <i class="fa fa-eye"></i>
    </button>

    <button title="Supprimer"
            onclick="return confirmerSuppressionDevis(<?= $row['devis_id'] ?>)">
        <i class="fa fa-trash"></i>
    </button>
</td>

</tr>
<?php endwhile;?></tbody>           
            </table>
            <!-- Modal modifier -->
           <div class="overlay" id="overlayDevisModif"></div>
<div class="modal" id="modalDevisModif">
<h2>Modifier le devis</h2>

<form id="devis-modif" method="POST">

<label>Statut</label>
<select name="statut" id="devisStatut">
    <option value="brouillon">Brouillon</option>
    <option value="envoyé">Envoyé</option>
    <option value="validé">Validé</option>
    <option value="refusé">Refusé</option>
</select>

<label>TVA (%)</label>
<input type="number" id="devisTva" name="tva">

<label>Remise (%)</label>
<input type="number" id="devisRemise" name="remise">

<hr>
<h3>Produits</h3>

<div id="lignesDevisModif"></div>

<button type="button" onclick="ajouterProduitModif()">+ Ajouter produit</button>

<br><br>
<button class="btn-submit">Enregistrer</button>
<button type="button" class="btn-close" onclick="fermerModifDevis()">Fermer</button>

</form>
</div>

        <!-- Modal consultert -->
        <div class="overlay" id="overlayDevisView"></div>
<div class="modal modal-view" id="modalDevisView">
<h2>Détails du devis</h2>

<p><strong>Client :</strong> <span id="vClient"></span></p>
<p><strong>Email :</strong> <span id="vEmail"></span></p>
<p><strong>Statut :</strong> <span id="vStatut"></span></p>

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
<tbody id="vProduits"></tbody>
</table>

<p><strong>Total HT :</strong> <span id="vHT"></span></p>
<p><strong>Total TTC :</strong> <span id="vTTC"></span></p>

<button class="btn-close" onclick="fermerConsultDevis()">Fermer</button>
</div>


        <!-- Modal Ajouter  -->
  <div class="overlay" id="overlayAjout"></div>
<div class="modal" id="modalAjout">
    <h2>Créer un Devis</h2>

    <form id="formAjoutDevis"
          action="devis-insert.php"
          method="POST">

        <!-- ================= CLIENT ================= -->
        <h3>Client</h3>

        <label>Client :</label>
        <select name="client_id" required>
            <option value="" disabled selected>Choisir un client</option>
            <?php
            $clients = $conn->query("SELECT id, nm_rs FROM client ORDER BY nm_rs");
            while ($c = $clients->fetch_assoc()):
            ?>
                <option value="<?= $c['id'] ?>">
                    <?= htmlspecialchars($c['nm_rs']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <!-- ================= PRODUITS ================= -->
        <h3>Produits du devis</h3>

        <div id="lignesDevis">

            <div class="ligne-devis">
                <select name="carrelage_id[]" required>
                    <option value="" disabled selected>Produit</option>
                    <?php
                    $produits = $conn->query("SELECT id, nom, prix FROM carrelage ORDER BY nom");
                    while ($p = $produits->fetch_assoc()):
                    ?>
                        <option value="<?= $p['id'] ?>" data-prix="<?= $p['prix'] ?>">
                            <?= htmlspecialchars($p['nom']) ?> (<?= $p['prix'] ?> €)
                        </option>
                    <?php endwhile; ?>
                </select>

                <input type="number" name="quantite[]" placeholder="Quantité" min="1" required>

                <!-- prix figé envoyé au serveur -->
                <input type="hidden" name="prix[]" value="">

                <button type="button" onclick="ajouterLigneDevis()">+</button>
            </div>

        </div>

        <!-- ================= TOTAUX ================= -->
        <label>TVA (%) :</label>
        <input type="number" name="tva" value="20" >

        <label>Remise (%) :</label>
        <input type="number" name="remise" value="0">

        <!-- ================= AUTRES ================= -->
        <label>Mode de paiement :</label>
        <select name="modePaiement" required>
            <option value="virement">Virement</option>
            <option value="especes">Espèces</option>
            <option value="cheque">Chèque</option>
        </select>

        <label>Date de création :</label>
        <input type="date" name="dateCreation" required>

        <label>Date d’échéance :</label>
        <input type="date" name="dateEcheance" required>

        <label>Statut du devis :</label>
        <select name="statutDevis" required>
            <option value="brouillon">Brouillon</option>
            <option value="envoyé">Envoyé</option>
            <option value="validé">Validé</option>
            <option value="refusé">Refusé</option>
        </select>

        <label>Note :</label>
        <textarea name="noteDevis"></textarea>

        <button type="submit" class="btn-submit">Enregistrer le devis</button>
        <button type="button" class="btn-close" onclick="fermerModalAjout()">Fermer</button>

    </form>
</div>



    </main>
</body>
</html>