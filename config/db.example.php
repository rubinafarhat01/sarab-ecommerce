<?php
// Database settings. XAMPP default: user "root" with an empty password.
define('DB_HOST', 'localhost');
define('DB_NAME', 'web1_db');
define('DB_USER', 'root');
define('DB_PASS', '');

function pdo() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $ex) {
            http_response_code(500);
            die('<h3>Database connection failed</h3><p>XAMPP mein MySQL start karein aur <code>sql/web1_db.sql</code> phpMyAdmin se import karein.</p>');
        }
    }
    return $pdo;
}
