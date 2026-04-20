<?php
require_once('passwordProtection.php');
// Connexion à la base de données
require_once __DIR__ . '/db.php';
$conn = db_mysqli();

// Sécurité : vérifier que le formulaire est envoyé
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nomClient       = $_POST['nomClient'];
    $typeClient      = $_POST['typeClient'];
    $emailClient     = $_POST['emailClient'];
    $telephoneClient = $_POST['telephoneClient'];
    $villeClient     = $_POST['villeClient'];
    $adresseClient   = $_POST['adresseClient'];

    $sql = "INSERT INTO client (nm_rs, type, email, phone, ville, adresse)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Erreur préparation : " . $conn->error);
    }

    $stmt->bind_param(
        "ssssss",
        $nomClient,
        $typeClient,
        $emailClient,
        $telephoneClient,
        $villeClient,
        $adresseClient
    );

    if ($stmt->execute()) {
        // Redirection vers la page client après insertion
        header("Location: Client.php?success=1");
        exit();
    } else {
        echo "Erreur insertion : " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
