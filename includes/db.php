<?php
// ── Database config ─────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'root');         // XAMPP default
define('DB_PASS', '');             // XAMPP default (blank)
define('DB_NAME', 'bright_electric');

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            die(json_encode(['success' => false, 'error' => 'Database connection failed.']));
        }
    }
    return $pdo;
}
