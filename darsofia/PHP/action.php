<?php
require_once __DIR__ . '/db.php';
$conn = db_mysqli();

$action = $_GET['action'] ?? null;
$id = $_GET['id'] ?? null;

/* ===== CONSULTER ===== */
if ($action === 'consulter' && $id) {
    $q = $conn->prepare("SELECT * FROM client WHERE id=?");
    $q->bind_param("i", $id);
    $q->execute();
    echo json_encode($q->get_result()->fetch_assoc());
    exit;
}

/* ===== CHARGER ===== */
if ($action === 'charger' && $id) {
    $q = $conn->prepare("SELECT * FROM client WHERE id=?");
    $q->bind_param("i", $id);
    $q->execute();
    echo json_encode($q->get_result()->fetch_assoc());
    exit;
}

/* ===== MODIFIER ===== */
if ($action === 'modifier' && $id) {
    $q = $conn->prepare("
        UPDATE client SET
        type=?, nm_rs=?, email=?, phone=?, ville=?, adresse=?
        WHERE id=?
    ");
    $q->bind_param(
        "ssssssi",
        $_POST['typeClient'],
        $_POST['nm_rs'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['ville'],
        $_POST['adresse'],
        $id
    );
    $q->execute();
    header("Location: client.php");
    exit;
}

/* ===== SUPPRIMER ===== */
if ($action === 'supprimer' && $id) {
    $q = $conn->prepare("DELETE FROM client WHERE id=?");
    $q->bind_param("i", $id);
    $q->execute();
    header("Location: client.php");
    exit;
}
