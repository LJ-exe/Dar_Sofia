<?php
require_once('passwordProtection.php');
// Connexion à la base de données
require_once __DIR__ . '/db.php';
$conn = db_mysqli();

// Sécurité : vérifier que le formulaire est envoyé
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $reference   = $_POST['referenceProduit'];
    $nom         = $_POST['nomProduit'];
    $marque      = $_POST['marqueProduit'];
    $longueur    = $_POST['longueurCarreau'];
    $largeur     = $_POST['largeurCarreau'];
    $prix        = $_POST['prixProduit'];
    $stock       = $_POST['stockProduit'];
    $statut      = $_POST['statutProduit'];
    $description = $_POST['descriptionProduit'];

    // Fichier
    $photo = $_FILES['photoProduit']['name'];

    $sql = "INSERT INTO carrelage
    (reference, nom, marque, longeur, largeur, prix, photo, stock, statut, description)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssssdssss",
        $reference,
        $nom,
        $marque,
        $longueur,
        $largeur,
        $prix,
        $photo,
        $stock,
        $statut,
        $description
    );
    if ($stmt->execute()) {
        // Redirection vers la page client après insertion
        header("Location: produit.php?success=1");
        exit();
    } else {
        echo "Erreur insertion : " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
