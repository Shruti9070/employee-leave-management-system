<?php
/**
 * Base Model Class
 * 
 * Parent class for all models
 */

class Model {
    protected $db;
    protected $table;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Find all records
     */
    public function findAll($orderBy = null, $limit = null) {
        $sql = "SELECT * FROM {$this->table}";
        
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }

        if ($this->db->query($sql)) {
            return $this->db->resultSet();
        }

        return [];
    }

    /**
     * Find record by ID
     */
    public function findById($id) {
        $id = (int)$id;
        $sql = "SELECT * FROM {$this->table} WHERE id = ?";
        if ($this->db->query($sql)) {
            $this->db->bind('i', $id);
            return $this->db->single();
        }
        return null;
    }

    /**
     * Find record by column
     */
    public function findBy($column, $value) {
        $sql = "SELECT * FROM {$this->table} WHERE {$column} = ?";
        if ($this->db->query($sql)) {
            $this->db->bind('s', $value);
            return $this->db->single();
        }
        return null;
    }

    /**
     * Count records
     */
    public function count($column = '*', $where = null) {
        $sql = "SELECT COUNT({$column}) as count FROM {$this->table}";
        
        if ($where) {
            $sql .= " WHERE {$where}";
        }

        $this->db->query($sql);
        $result = $this->db->single();
        return $result['count'] ?? 0;
    }

    /**
     * Insert record
     */
    public function insert($data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        
        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        
        if ($this->db->query($sql)) {
            foreach ($data as $value) {
                $this->db->bind('s', $value);
            }
            
            if ($this->db->execute()) {
                return $this->db->lastInsertId();
            }
        }

        return false;
    }

    /**
     * Update record
     */
    public function update($id, $data) {
        $set = [];
        foreach ($data as $column => $value) {
            $set[] = "{$column} = ?";
        }
        
        $sql = "UPDATE {$this->table} SET " . implode(', ', $set) . " WHERE id = ?";
        
        if ($this->db->query($sql)) {
            foreach ($data as $value) {
                $this->db->bind('s', $value);
            }
            $this->db->bind('i', $id);
            
            return $this->db->execute();
        }

        return false;
    }

    /**
     * Delete record
     */
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        
        if ($this->db->query($sql)) {
            $this->db->bind('i', $id);
            return $this->db->execute();
        }

        return false;
    }

    /**
     * Execute custom query
     */
    public function query($sql, $params = []) {
        if ($this->db->query($sql)) {
            foreach ($params as $param) {
                $this->db->bind('s', $param);
            }
            return $this->db->resultSet();
        }

        return [];
    }
}
