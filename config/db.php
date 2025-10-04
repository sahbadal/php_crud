<?php

$db_user = "root";
$db_pass = "";


try {

    $dsn = "mysql:host=localhost;dbname=user_crud";
    $pdo = new PDO($dsn, $db_user, $db_pass);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
