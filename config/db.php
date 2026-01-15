<?php
// Datenbankverbindung per PDO
$host = 'localhost';
$db   = 'Database';
$user = 'username';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("DB-Fehler: " . $e->getMessage());
}
?>
