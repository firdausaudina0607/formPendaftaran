<?php
$host = "localhost";
$port = "5432";
$dbname = "kuliah";   
$user = "postgres";
$password = "audina123";

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;";
    $pdo = new PDO($dsn, $user, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);  
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>