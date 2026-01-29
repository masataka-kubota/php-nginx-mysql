<?php

require_once __DIR__.'/lib/ConnectDB.php';
$connectDB = new ConnectDB;
$pdo = $connectDB->getDB();

try {
    // SQL statement for data display
    $sql = <<<'SQL'
        UPDATE users
        SET username = :username, email = :email
        WHERE id = :id
        SQL;

    // Prepare statement
    $stmt = $pdo->prepare($sql);

    $username = 'John Doe';
    $email = 'john-changed@example.com';
    $id = 2;

    // Bind parameters
    // $stmt->bindParam(':username', $username);
    // $stmt->bindParam(':email', $email);
    // $stmt->bindParam(':id', $id);
    // $stmt->execute();

    // Execute statement
    $stmt->execute([
        ':username' => $username,
        ':email' => $email,
        ':id' => $id,
    ]);

    echo 'Data updated successfully.';
} catch (PDOException $e) {
    $errorMessage = $e->getMessage();
    echo "Database error occurred: {$errorMessage}";
}
