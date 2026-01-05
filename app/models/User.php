<?php
/**
 * User Model
 * 
 * Handles user database operations
 */

class User extends Model {
    protected $table = 'users';

    /**
     * Get all active users
     */
    public function getActiveUsers() {
        $sql = "SELECT id, name, email, employee_id, department, position, role, status 
                FROM {$this->table} 
                WHERE status = 'active' 
                ORDER BY name ASC";
        
        if ($this->db->query($sql)) {
            return $this->db->resultSet();
        }
        return [];
    }

    /**
     * Get employees (non-admin users)
     */
    public function getEmployees() {
        $sql = "SELECT id, name, email, employee_id, department, position, role, status 
                FROM {$this->table} 
                WHERE role IN ('employee', 'manager') 
                ORDER BY name ASC";
        
        if ($this->db->query($sql)) {
            return $this->db->resultSet();
        }
        return [];
    }

    /**
     * Get user with full details
     */
    public function getUserDetails($userId) {
        $sql = "SELECT u.*, 
                (SELECT COUNT(*) FROM leaves WHERE user_id = u.id AND status = 'pending') as pending_leaves,
                (SELECT COUNT(*) FROM leaves WHERE user_id = u.id AND status = 'approved') as approved_leaves
                FROM {$this->table} u
                WHERE u.id = ?";
        
        if ($this->db->query($sql)) {
            $this->db->bind('i', $userId);
            return $this->db->single();
        }
        return null;
    }

    /**
     * Get manager of user
     */
    public function getManager($userId) {
        $sql = "SELECT id, name, email, department 
                FROM {$this->table} 
                WHERE id = (SELECT manager_id FROM {$this->table} WHERE id = ?)";
        
        if ($this->db->query($sql)) {
            $this->db->bind('i', $userId);
            return $this->db->single();
        }
        return null;
    }

    /**
     * Get subordinates
     */
    public function getSubordinates($managerId) {
        $sql = "SELECT id, name, email, employee_id, department, position 
                FROM {$this->table} 
                WHERE manager_id = ? AND role = 'employee'
                ORDER BY name ASC";
        
        if ($this->db->query($sql)) {
            $this->db->bind('i', $managerId);
            return $this->db->resultSet();
        }
        return [];
    }

    /**
     * Get user's leave requests
     */
    public function getUserLeaveRequests($userId, $status = null) {
        $sql = "SELECT l.*, lt.name as leave_type_name 
                FROM leaves l
                JOIN leave_types lt ON l.leave_type_id = lt.id
                WHERE l.user_id = ?";
        
        if ($status) {
            $sql .= " AND l.status = ?";
        }
        
        $sql .= " ORDER BY l.start_date DESC";
        
        if ($this->db->query($sql)) {
            $this->db->bind('i', $userId);
            if ($status) {
                $this->db->bind('s', $status);
            }
            return $this->db->resultSet();
        }
        return [];
    }

    /**
     * Update user profile
     */
    public function updateProfile($userId, $data) {
        $sql = "UPDATE {$this->table} SET 
                name = ?, email = ?, phone = ?, department = ?, position = ?
                WHERE id = ?";
        
        if ($this->db->query($sql)) {
            $this->db->bind('s', $data['name']);
            $this->db->bind('s', $data['email']);
            $this->db->bind('s', $data['phone']);
            $this->db->bind('s', $data['department']);
            $this->db->bind('s', $data['position']);
            $this->db->bind('i', $userId);
            
            return $this->db->execute();
        }
        return false;
    }

    /**
     * Search users
     */
    public function search($keyword) {
        $keyword = '%' . $keyword . '%';
        $sql = "SELECT id, name, email, employee_id, department, position, role 
                FROM {$this->table} 
                WHERE name LIKE ? OR email LIKE ? OR employee_id LIKE ? OR department LIKE ?
                ORDER BY name ASC";
        
        if ($this->db->query($sql)) {
            $this->db->bind('s', $keyword);
            $this->db->bind('s', $keyword);
            $this->db->bind('s', $keyword);
            $this->db->bind('s', $keyword);
            return $this->db->resultSet();
        }
        return [];
    }
}
