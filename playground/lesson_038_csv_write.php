<?php

declare(strict_types=1);

try {
    // import CSV file
    $path = __DIR__.'/csv/dummy_data.csv';

    //  "w": Overwrite existing data in CSV
    //  "a": Add new data to CSV
    if (($handle = fopen($path, 'a')) !== false) {
        fputcsv($handle, ['Max', 'max@email.com', 'maxPassword'], ',', '"', '\\');
        fclose($handle);
    }
} catch (PDOException $e) {
    $errorMessage = $e->getMessage();
    echo "Database error occurred: {$errorMessage}";
}
