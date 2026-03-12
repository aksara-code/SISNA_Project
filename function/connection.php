<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "database_sman1koba";
$charset = "utf8mb4";

$dsn = "mysql:host=$servername;dbname=$database;charset=$charset";
$option =[
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn,$username,$password,$option);
} catch (\PDOException $e) {
    die("Terjadi Kesalahan Koneksi Database, Hubungi Administrator SMAN 1 Koba");
}
?>