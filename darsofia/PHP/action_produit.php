<?php
require_once __DIR__ . '/db.php';
$conn = db_mysqli();

$action = $_GET['action'] ?? null;
$id     = $_GET['id'] ?? null;

/* ===== CONSULTER ===== */
if ($action === 'consulter' && $id) {
    $stmt = $conn->prepare("SELECT * FROM carrelage WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    echo json_encode($stmt->get_result()->fetch_assoc());
    exit;
}

/* ===== CHARGER (MODIFIER) ===== */
if ($action === 'charger' && $id) {
    $stmt = $conn->prepare("SELECT * FROM carrelage WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    echo json_encode($stmt->get_result()->fetch_assoc());
    exit;
}

/* ===== MODIFIER ===== */
if ($action === 'modifier' && $id && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $conn->prepare("
        UPDATE carrelage SET
            nom = ?,
            marque = ?,
            reference = ?,
            longeur = ?,
            largeur = ?,
            prix = ?,
            statut = ?,
            description = ?
        WHERE id = ?
    ");

    $stmt->bind_param(
        "sssiidssi",
        $_POST['nom'],
        $_POST['marque'],
        $_POST['reference'],
        $_POST['longeur'],
        $_POST['largeur'],
        $_POST['prix'],
        $_POST['statut'],
        $_POST['description'],
        $id
    );

    $stmt->execute();
    header("Location: produit.php?updated=1");
    exit;
}

/* ===== SUPPRIMER ===== */
if ($action === 'supprimer' && $id) {
    $stmt = $conn->prepare("DELETE FROM carrelage WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: produit.php?deleted=1");
    exit;
}

/* ===== ACTION INVALIDE ===== */
http_response_code(400);
echo "Action invalide";
$conn->close();
