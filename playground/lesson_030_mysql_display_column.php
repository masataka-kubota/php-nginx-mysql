<?php

require_once __DIR__.'/lib/ConnectDB.php';
$connectDB = new ConnectDB;
$pdo = $connectDB->getDB();

class User
{
    public function __construct(
        public readonly int $id,
        public readonly string $username,
        public readonly string $email,
        public readonly string $password,
        public readonly string $createdAt,
        public readonly string $updatedAt
    ) {}
}

try {
    // SQL statement for data display
    $sql = <<<'SQL'
        SELECT id, username, email, password, created_at, updated_at
        FROM users
        SQL;

    $stmt = $pdo->query($sql);

    if ($stmt === false) {
        throw new Exception(('Failed to execute query.'));
    }

    $users = [];

    /** @var array<int, array{
     *   id: int,
     *   username: string,
     *   email: string,
     *   password: string,
     *   created_at: string,
     *   updated_at: string
     * }> $rows
     */
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $row) {
        $users[] = new User(
            $row['id'],
            $row['username'],
            $row['email'],
            $row['password'],
            $row['created_at'],
            $row['updated_at']
        );
    }

    foreach ($users as $user) {
        echo "ID: {$user->id}<br>";
        echo "Username: {$user->username}<br>";
        echo "Email: {$user->email}<br>";
        echo "Password: {$user->password}<br>";
        echo "Created at: {$user->createdAt}<br>";
        echo "Updated at: {$user->updatedAt}<br>";
        echo '------------------<br>';
    }
} catch (PDOException $e) {
    $errorMessage = $e->getMessage();
    echo "Database error occurred: {$errorMessage}";
}
