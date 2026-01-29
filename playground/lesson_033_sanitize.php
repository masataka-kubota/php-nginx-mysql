<?php

// Sanitize user input
// $userInput = "Hello, <script>alert('XSS')</script> world!";
// echo $userInput; // ❌ XSS attack possible
// $safeUserInput = htmlspecialchars($userInput);
// echo $safeUserInput; // ✅ XSS attack not possible

// Sanitize SQL query
// ❌ SQL injection possible when display
// $userInput = "Hello, <script>alert('XSS')</script> world!";
// require_once __DIR__ . "/lib/ConnectDB.php";
// $connectDB = new ConnectDB();
// $pdo = $connectDB->getDB();

// try {
//   $sql = <<<SQL
//   INSERT INTO users (username, email, password)
//   VALUES (:username, :email, :password)
//   SQL;

//   $stmt = $pdo->prepare($sql);

//   // $username = "John Doe";
//   $username = $userInput;
//   $email = "john@example.com";
//   $password = "password";

//   $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

//   $stmt->execute([
//     ':username' => $username,
//     ':email' => $email,
//     ':password' => $hashedPassword
//   ]);

//   echo "Data inserted successfully.";
// } catch (PDOException $e) {
//   $errorMessage = $e->getMessage();
//   echo "Database error occurred: {$errorMessage}";
// }

// class User {
//   public function __construct(
//     public readonly int $id,
//     public readonly string $username,
//     public readonly string $email,
//     public readonly string $password,
//     public readonly string $createdAt,
//     public readonly string $updatedAt
//   ) {}
// }

// ✅ SQL injection not possible when display
// $userInput = "<script>alert('XSS')</script>";
// $safeUserInput = htmlspecialchars($userInput);
// require_once __DIR__ . "/lib/ConnectDB.php";
// $connectDB = new ConnectDB();
// $pdo = $connectDB->getDB();

// try {
//   $sql = <<<SQL
//   INSERT INTO users (username, email, password)
//   VALUES (:username, :email, :password)
//   SQL;

//   $stmt = $pdo->prepare($sql);

//   $username = "John Doe";
//   $email = $safeUserInput;
//   $password = "password";

//   $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

//   $stmt->execute([
//     ':username' => $username,
//     ':email' => $email,
//     ':password' => $hashedPassword
//   ]);

//   echo "Data inserted successfully.";
// } catch (PDOException $e) {
//   $errorMessage = $e->getMessage();
//   echo "Database error occurred: {$errorMessage}";
// }

// URL Sanitization
$url = "https://www.example.com?param1=value1&param2=<script>alert('XSS')</script>";
// echo $url; // ❌ XSS attack possible
$safeUrl = filter_var($url, FILTER_SANITIZE_ENCODED); // ✅ XSS attack not possible
echo $safeUrl;
