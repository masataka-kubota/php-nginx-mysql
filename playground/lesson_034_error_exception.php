<?php

// 1. Syntax Error
// 2. Runtime Error
// 3. Logical Error

// try ... catch
// try {
//   // ...
// } catch (Exception $e) {
//   // ...
// }

// error reporting
// error_reporting();
// Error level
// E_ALL: 2047
// E_ERROR: 1
// E_WARNING: 2
// example_error_1:
// echo nl2br(file_get_contents(__DIR__ . "/error_exception.php"));
// error_reporting(E_ALL); // ✅ display error
// error_reporting(E_WARNING); // ✅ display error
// error_reporting(E_ERROR); // ❌ does not display error
// example_error_2:
// $result = 10 / 0;
// error_reporting(E_ALL); // ✅ display error
// error_reporting(E_WARNING); // ❌ does not display error
// error_reporting(E_ERROR); // ✅ display error

// error handling
// use `set_error_handler()`
function customErrorHandler(int $errNo, string $errstr, string $errFile, int $errLine): bool
{
    echo "An error occurred: [$errNo] $errstr in $errFile on line $errLine";

    return true;
}
set_error_handler('customErrorHandler');
// example_error_1:
// echo $undefinedVariable; // ❌ does not display error
