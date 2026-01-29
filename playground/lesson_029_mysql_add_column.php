<?php

require_once __DIR__.'/lib/ConnectDB.php';
$connectDB = new ConnectDB;
$pdo = $connectDB->getDB();

try {
    // SQL statement for data insertion
    // `(:username, :email, :password)` is a placeholder
    $sql = <<<'SQL'
        INSERT INTO users (username, email, password)
        VALUES (:username, :email, :password)
        SQL;

    // Prepare statement
    // SQL injection prevention
    $stmt = $pdo->prepare($sql);

    // Insert data
    $username = 'John Doe';
    $email = 'john@example.com';
    $password = 'password';

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Bind parameters
    // $stmt->bindParam(':username', $username);
    // $stmt->bindParam(':email', $email);
    // $stmt->bindParam(':password', $password);
    // $stmt->execute();

    // Execute statement
    $stmt->execute([
        ':username' => $username,
        ':email' => $email,
        ':password' => $hashedPassword,
    ]);

    echo 'Data inserted successfully!';
} catch (PDOException $e) {
    $errorMessage = $e->getMessage();
    echo "Database error occurred: {$errorMessage}";
}
