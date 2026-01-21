<?php
// /config/database.php
$host = 'localhost';
$db   = 'shicollections_db';
$user = 'root';
$pass = ''; // Sesuaikan password database lokal Anda

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi Database Gagal: " . $e->getMessage());
}
?>