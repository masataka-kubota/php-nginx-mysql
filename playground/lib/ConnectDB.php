<?php

// import
// require_once __DIR__ . "/lib/ConnectDB.php";
// $connectDB = new ConnectDB();
// $pdo = $connectDB->getDB();

class ConnectDB
{
    public function __construct(
        public string $host = 'mysql',
        public string $dbname = 'development',
        public string $user = 'm_user',
        public string $password = 'm_password'
    ) {}

    public function getDB(): PDO
    {
        try {
            $pdo = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname}",
                $this->user,
                $this->password
            );
            echo 'Connected to MySQL!'.'<br>';
            echo '-------------------'.'<br>';

            return $pdo;
        } catch (PDOException $e) {
            $errorMessage = $e->getMessage();
            exit("Error: {$errorMessage}");
        }
    }
}
