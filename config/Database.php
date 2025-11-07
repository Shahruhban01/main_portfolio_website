<?php
/**
 * Database Configuration and Connection Class
 * Singleton pattern with connection pooling support
 */
class Database {
    private static $instance = null;
    private $connection;
    
    // Configuration - Move to separate config file in production
    private const CONFIG = [
        'host' => 'localhost',
        'dbname' => 'portfolio_db',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
        'options' => [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_PERSISTENT         => true,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
        ]
    ];
    
    private function __construct() {
        try {
            $dsn = sprintf(
                "mysql:host=%s;dbname=%s;charset=%s",
                self::CONFIG['host'],
                self::CONFIG['dbname'],
                self::CONFIG['charset']
            );
            
            $this->connection = new PDO(
                $dsn,
                self::CONFIG['username'],
                self::CONFIG['password'],
                self::CONFIG['options']
            );
            
        } catch (PDOException $e) {
            error_log("Database Connection Error: " . $e->getMessage());
            throw new Exception("Database connection failed. Please try again later.");
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    private function __clone() {}
    
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}
?>
