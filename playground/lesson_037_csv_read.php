<?php

// import CSV file
$path = __DIR__.'/csv/dummy_data.csv';
if (($handle = fopen($path, 'r')) !== false) {
    while (($data = fgetcsv($handle, null, ',', '"', '\\')) !== false) {
        echo nl2br(("username: {$data[0]}".'<br>'));
        echo nl2br(("email: {$data[1]}".'<br>'));
        echo nl2br(("password: {$data[2]}".'<br>'));
        echo nl2br(('--------------'.'<br>'));
    }
    fclose($handle);
}
