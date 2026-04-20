<?php
require 'secure.php';
require_once __DIR__ . '/db.php';
$conn = db_mysqli();

$id = $_SESSION['client_id'];

/* Suppression du client */
$stmt = $conn->prepare("DELETE FROM client WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

/* Détruire la session */
session_destroy();

/* Retour accueil */
header("Location: login-signup.php");
exit;
