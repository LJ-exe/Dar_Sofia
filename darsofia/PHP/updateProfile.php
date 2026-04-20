<?php
require 'secure.php';
require_once __DIR__ . '/db.php';
$conn = db_mysqli();

$id = $_SESSION['client_id'];

$sql = "UPDATE client 
        SET nm_rs=?, email=?, phone=?, ville=?, adresse=?
        WHERE id=?";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "sssssi",
    $_POST['nm_rs'],
    $_POST['email'],
    $_POST['phone'],
    $_POST['ville'],
    $_POST['adresse'],
    $id
);

$stmt->execute();

header("Location: Profil.php");
exit;
