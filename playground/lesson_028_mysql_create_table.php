<?php

require_once __DIR__.'/lib/ConnectDB.php';
$connectDB = new ConnectDB;
$pdo = $connectDB->getDB();

// SQL statement for create table
$sql = 'CREATE TABLE IF NOT EXISTS users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)';

try {
    // Run SQL statement and create table
    $pdo->exec($sql);
    echo 'users table was created successfully!';
} catch (PDOException $e) {
    $errorMessage = $e->getMessage();
    echo $errorMessage;
}
