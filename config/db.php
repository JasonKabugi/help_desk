<?php
// config/db.php - Database connection using mysqli with prepared statements

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ict_helpdesk');

class Database {
    private static $instance = null;
    private $connection;

    private function __construct() {
        $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($this->connection->connect_error) {
            die("Connection failed: " . $this->connection->connect_error);
        }
        $this->connection->set_charset("utf8mb4");
    }

    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->connection;
    }

    // Helper method for prepared statements
    public function prepare($sql) {
        return $this->connection->prepare($sql);
    }

    // Helper to escape string (for extra safety)
    public function escapeString($str) {
        return $this->connection->real_escape_string($str);
    }

    // Get last inserted ID
    public function lastInsertId() {
        return $this->connection->insert_id;
    }
}
?>