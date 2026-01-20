<?php
/**
 * Database Configuration
 * PHP Native MVC - Dwi Hardiansyah Profile
 */

class Database {
    private $host = "localhost";
    private $db_name = "dwi_profile";
    private $username = "root";
    private $password = "";
    private $charset = "utf8mb4";
    public $conn;

    /**
     * Get database connection
     * @return PDO
     */
    public function getConnection() {
        $this->conn = null;

        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }

        return $this->conn;
    }

    /**
     * Execute query with prepared statement
     * @param string $query
     * @param array $params
     * @return PDOStatement
     */
    public function query($query, $params = []) {
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Fetch all results
     * @param PDOStatement $stmt
     * @return array
     */
    public function fetchAll($stmt) {
        return $stmt->fetchAll();
    }

    /**
     * Fetch single result
     * @param PDOStatement $stmt
     * @return array|false
     */
    public function fetch($stmt) {
        return $stmt->fetch();
    }

    /**
     * Get last insert ID
     * @return string
     */
    public function lastInsertId() {
        return $this->conn->lastInsertId();
    }
}
