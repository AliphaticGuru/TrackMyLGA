<?php
/**
 * Database Handler
 * Provides unified interface for SQLite and MySQL
 */

class Database {
    private static $instance = null;
    private $pdo;
    private $db_type;

    private function __construct() {
        try {
            if (DB_TYPE === 'mysql') {
                $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME;
                $this->pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            } else {
                // SQLite
                $dsn = "sqlite:" . DB_PATH;
                $this->pdo = new PDO($dsn, null, null, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
                // Enable foreign keys for SQLite
                $this->pdo->exec('PRAGMA foreign_keys = ON');
            }
            $this->db_type = DB_TYPE;
        } catch (PDOException $e) {
            die('Database Connection Error: ' . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function prepare($sql) {
        return $this->pdo->prepare($sql);
    }

    public function execute($sql, $params = []) {
        $stmt = $this->prepare($sql);
        return $stmt->execute($params);
    }

    public function fetch($sql, $params = []) {
        $stmt = $this->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }

    public function fetchAll($sql, $params = []) {
        $stmt = $this->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function lastInsertId() {
        return $this->pdo->lastInsertId();
    }

    public function initializeDatabase() {
        try {
            $schema_file = __DIR__ . '/../database/schema.sql';
            if (file_exists($schema_file)) {
                $sql = file_get_contents($schema_file);
                // Split by semicolons for multiple statements
                $statements = array_filter(array_map('trim', explode(';', $sql)));
                foreach ($statements as $statement) {
                    if (!empty($statement)) {
                        $this->pdo->exec($statement);
                    }
                }
                return true;
            }
        } catch (PDOException $e) {
            if (APP_DEBUG) {
                error_log('Database initialization error: ' . $e->getMessage());
            }
            return false;
        }
    }

    private function __clone() {}
    public function __wakeup() {}
}
