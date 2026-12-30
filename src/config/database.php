<?php

$dsn = 'mysql:host=mysql;dbname=skillnestV2;charset=utf8mb4';

$username = 'root';
$password = 'root';

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    echo 'Erreur de connexion : ' . $e->getMessage();
}