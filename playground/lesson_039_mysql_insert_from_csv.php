<?php

declare(strict_types=1);

require_once __DIR__.'/lib/ConnectDB.php';

/**
 * Generator that yields only valid rows from CSV file
 *
 * @return Generator<int, string[]>
 */
function getCsvRows(string $path): Generator
{
    if (! file_exists($path) || ($handle = fopen($path, 'r')) === false) {
        throw new Exception("File not found: {$path}");
    }

    try {
        while (($data = fgetcsv($handle, null, ',', '"', '\\')) !== false) {
            if (count($data) >= 3) {
                $cleanData = array_map(fn ($item) => (string) $item, $data);
                yield $cleanData;
            }
        }
    } finally {
        fclose($handle);
    }
}

// Prepare DB connection
$connectDB = new ConnectDB;
$pdo = $connectDB->getDB();

// CSV file path
$path = __DIR__.'/csv/dummy_data.csv';

// SQL preparation (as a rule, perform outside the loop)
$sql = <<<'SQL'
    INSERT INTO users (username, email, password)
    VALUES (:username, :email, :password)
    SQL;
$stmt = $pdo->prepare($sql);

try {
    // Begin transaction (for improved speed and data integrity)
    $pdo->beginTransaction();

    foreach (getCsvRows($path) as $row) {
        $stmt->execute([
            ':username' => $row[0],
            ':email' => $row[1],
            ':password' => password_hash((string) $row[2], PASSWORD_DEFAULT),
        ]);
    }

    $pdo->commit();
    echo 'Data inserted successfully!';
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo 'Database error occurred: '.$e->getMessage();
}
