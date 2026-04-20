<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

// -----------------------------
// COOKIES (TON CODE EXISTANT)
// -----------------------------

$expiration = time() + (60 * 60 * 24 * 365 * 3);

$visites = isset($_COOKIE['visits']) ? (int)$_COOKIE['visits'] + 1 : 1;
setcookie('visits', $visites, $expiration, "/");

if (!isset($_COOKIE['entryDateTime'])) {
    setcookie('entryDateTime', date("d/m/Y H:i:s"), $expiration, "/");
}

if (!isset($_COOKIE['entryURL'])) {
    $protocol = (!empty($_SERVER['HTTPS']) ? "https" : "http");
    $url = $protocol . "://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    setcookie('entryURL', $url, $expiration, "/");
}

if (!isset($_COOKIE['cameFromURL'])) {
    setcookie(
        'cameFromURL',
        $_SERVER['HTTP_REFERER'] ?? 'Accès direct',
        $expiration,
        "/"
    );
}

// -----------------------------
// ENREGISTREMENT EN BASE (ADAPTÉ)
// -----------------------------

$pdo = db_pdo();

// Récupération IP visiteur
$ip = $_SERVER['REMOTE_ADDR'];

// Vérifier si l’IP existe
$stmt = $pdo->prepare("SELECT id FROM visiteurs WHERE ip = ?");
$stmt->execute([$ip]);
$visitor = $stmt->fetch();

if ($visitor) {
    // Visite existante → incrémenter
    $stmt = $pdo->prepare("
        UPDATE visiteurs
        SET visites = visites + 1,
            last_visit = NOW()
        WHERE ip = ?
    ");
    $stmt->execute([$ip]);
} else {
    // Première visite
    $stmt = $pdo->prepare("
        INSERT INTO visiteurs
        (ip, visites, entry_url, came_from_url, first_visit, last_visit)
        VALUES (?, 1, ?, ?, NOW(), NOW())
    ");
    $stmt->execute([
        $ip,
        $_COOKIE['entryURL'] ?? '',
        $_COOKIE['cameFromURL'] ?? ''
    ]);
}
