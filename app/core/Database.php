<?php
/**
 * Database Connection Class
 * 
 * Manages MySQL database connections using MySQLi
 */

class Database {
    private static $instance = null;
    private $connection;
    private $statement;
    private $error;
    private $bindTypes = '';
    private $bindValues = [];

    private function __construct() {
        $this->connect();
    }

    /**
     * Get singleton instance of Database
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Connect to database
     */
    private function connect() {
        // Use configured port; fall back to mysqli default if not set
        $port = defined('DB_PORT') && DB_PORT !== '' ? (int)DB_PORT : (int)ini_get('mysqli.default_port');

        $this->connection = new mysqli(
            DB_HOST,
            DB_USER,
            DB_PASS,
            DB_NAME,
            $port
        );

        if ($this->connection->connect_error) {
            die('Connection Error: ' . $this->connection->connect_error);
        }

        $this->connection->set_charset('utf8mb4');
    }

    /**
     * Prepare query
     */
    public function query($sql) {
        $this->statement = $this->connection->prepare($sql);
        // reset bindings per statement
        $this->bindTypes = '';
        $this->bindValues = [];
        if ($this->statement === false) {
            $this->error = $this->connection->error;
            return false;
        }
        return true;
    }

    /**
     * Bind values to prepared statement
     */
    public function bind($typeChar, $value, $type = null) {
        // Accept model's usage: bind('s', $value) / bind('i', $value)
        $t = $typeChar;
        if ($typeChar === null) {
            // Fallback inference
            if (is_int($value)) $t = 'i';
            elseif (is_float($value)) $t = 'd';
            elseif (is_bool($value)) $t = 'i';
            else $t = 's';
        }
        $this->bindTypes .= $t;
        $this->bindValues[] = $value;
        return $this;
    }

    /**
     * Execute prepared statement
     */
    public function execute() {
        if (!empty($this->bindValues)) {
            // bind_param requires references
            $refs = [];
            foreach ($this->bindValues as $key => $val) {
                $refs[$key] = &$this->bindValues[$key];
            }
            $params = array_merge([$this->bindTypes], $refs);
            if (!call_user_func_array([$this->statement, 'bind_param'], $params)) {
                $this->error = $this->connection->error;
                return false;
            }
        }
        return $this->statement->execute();
    }

    /**
     * Get results from query
     */
    public function resultSet() {
        $this->execute();
        return $this->statement->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get single row
     */
    public function single() {
        $this->execute();
        $result = $this->statement->get_result();
        return $result->fetch_assoc();
    }

    /**
     * Get row count
     */
    public function rowCount() {
        return $this->statement->affected_rows;
    }

    /**
     * Get last inserted ID
     */
    public function lastInsertId() {
        return $this->connection->insert_id;
    }

    /**
     * Get error message
     */
    public function getError() {
        return $this->error ?: $this->connection->error;
    }

    /**
     * Begin transaction
     */
    public function beginTransaction() {
        $this->connection->begin_transaction();
    }

    /**
     * Commit transaction
     */
    public function commit() {
        $this->connection->commit();
    }

    /**
     * Rollback transaction
     */
    public function rollBack() {
        $this->connection->rollback();
    }

    /**
     * Close connection
     */
    public function closeConnection() {
        $this->connection->close();
    }
}
