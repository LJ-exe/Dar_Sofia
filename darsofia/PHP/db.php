<?php
/**
 * Connexion DB centralisée – lit les variables d'environnement Railway.
 * En local (XAMPP), utilise les valeurs par défaut localhost/root.
 *
 * Variables Railway MySQL :
 *   MYSQLHOST, MYSQLPORT, MYSQLUSER, MYSQLPASSWORD, MYSQLDATABASE
 */

function _db_params(): array {
    return [
        'host' => getenv('MYSQLHOST')     ?: getenv('MYSQL_HOST')     ?: 'localhost',
        'port' => (int)(getenv('MYSQLPORT')    ?: getenv('MYSQL_PORT')    ?: 3306),
        'user' => getenv('MYSQLUSER')     ?: getenv('MYSQL_USER')     ?: 'root',
        'pass' => getenv('MYSQLPASSWORD') ?: getenv('MYSQL_PASSWORD') ?: '',
        'db'   => getenv('MYSQLDATABASE') ?: getenv('MYSQL_DATABASE') ?: 'darsofia',
    ];
}

function db_mysqli(): mysqli {
    $p = _db_params();
    $conn = new mysqli($p['host'], $p['user'], $p['pass'], $p['db'], $p['port']);
    if ($conn->connect_error) {
        error_log('DB mysqli error: ' . $conn->connect_error);
        http_response_code(500);
        die('Database connection error.');
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}

function db_pdo(): PDO {
    $p = _db_params();
    try {
        $dsn = "mysql:host={$p['host']};port={$p['port']};dbname={$p['db']};charset=utf8mb4";
        return new PDO($dsn, $p['user'], $p['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } catch (PDOException $e) {
        error_log('DB PDO error: ' . $e->getMessage());
        http_response_code(500);
        die('Database connection error.');
    }
}
