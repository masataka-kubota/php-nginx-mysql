<?php

require_once __DIR__.'/lib/ConnectDB.php';
$connectDB = new ConnectDB;
$pdo = $connectDB->getDB();

try {
    // SQL statement for data display
    $sql = <<<'SQL'
        DELETE FROM users
        WHERE id = :id
        SQL;

    // Prepare statement
    $stmt = $pdo->prepare($sql);

    $id = 2;

    // Bind parameters
    // $stmt->bindParam(':id', $id);
    // $stmt->execute();

    // Execute statement
    $stmt->execute([
        ':id' => $id,
    ]);

    echo 'Data deleted successfully.';
} catch (PDOException $e) {
    $errorMessage = $e->getMessage();
    echo "Database error occurred: {$errorMessage}";
}
