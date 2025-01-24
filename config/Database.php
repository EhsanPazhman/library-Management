<?php
namespace Config;
use PDO;
use PDOException;
class Database{
    private static $instance = null;
    private $connection;

    private function __construct(){
        try {
            $host = 'localhost';
            $dbname = 'librarymanagement';
            $username = 'root';
            $password = '';
            $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
            $this->connection = new PDO($dsn, $username, $password);
            // echo "connected";
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    public function getConnection(): PDO {
        return $this->connection;
    }
}