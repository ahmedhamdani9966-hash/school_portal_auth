<?php
$host = "localhost";
$dbname = "school_db";
$user = "root";
$pass = "";


$dsn = "mysql:host=$host;dbname=$dbname;";

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}
