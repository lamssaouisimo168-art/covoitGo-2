<?php

$host = "127.0.0.1";
$username = "root";
$password = "root";
$database = "users_data";
$port = 3307;

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4",
        $username,
        $password
    );

    echo "Connected successfully";

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

?>