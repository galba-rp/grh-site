<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=ttxqjeengr_grh56;charset=utf8mb4',
        'ttxqjeengr_admin',
        'InvaliD2001#'
    );
    echo "<p>✅ Connected successfully</p>";

    $stmt = $pdo->query('SHOW TABLES;');
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo "<pre>";
    print_r($tables);
    echo "</pre>";

} catch (PDOException $e) {
    echo "<p>❌ Database connection failed: " . $e->getMessage() . "</p>";
}