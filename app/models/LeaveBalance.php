<?php
/**
 * Leave Balance Model
 * 
 * Handles leave balance database operations
 */

class LeaveBalance extends Model {
    protected $table = 'leave_balances';

    /**
     * Create a balance record
     */
    public function createBalance($userId, $leaveTypeId, $year, $totalAllocated) {
        $sql = "INSERT IGNORE INTO {$this->table}
                (user_id, leave_type_id, balance_year, total_allocated, used, pending)
                VALUES (?, ?, ?, ?, 0, 0)";
        
        if ($this->db->query($sql)) {
            $this->db->bind('i', $userId);
            $this->db->bind('i', $leaveTypeId);
            $this->db->bind('i', $year);
            $this->db->bind('i', $totalAllocated);
            
            return $this->db->execute();
        }
        return false;
    }

    /**
     * Get user's leave balance for a type and year
     */
    public function getBalance($userId, $leaveTypeId, $year = null) {
        if (!$year) {
            $year = date('Y');
        }
        
        $sql = "SELECT * FROM {$this->table} 
                WHERE user_id = ? AND leave_type_id = ? AND balance_year = ?";
        
        if ($this->db->query($sql)) {
            $this->db->bind('i', $userId);
            $this->db->bind('i', $leaveTypeId);
            $this->db->bind('i', $year);
            
            return $this->db->single();
        }
        return null;
    }

    /**
     * Get all balances for user
     */
    public function getUserBalances($userId, $year = null) {
        if (!$year) {
            $year = date('Y');
        }
        
        $sql = "SELECT lb.*, lt.name as leave_type_name, lt.code as leave_type_code,
                (lb.total_allocated - lb.used - lb.pending) as available
                FROM {$this->table} lb
                JOIN leave_types lt ON lb.leave_type_id = lt.id
                WHERE lb.user_id = ? AND lb.balance_year = ?
                ORDER BY lt.name ASC";
        
        if ($this->db->query($sql)) {
            $this->db->bind('i', $userId);
            $this->db->bind('i', $year);
            
            return $this->db->resultSet();
        }
        return [];
    }

    /**
     * Initialize balance for new user
     */
    public function initializeBalance($userId) {
        $year = date('Y');
        
        // Get all active leave types
        $leaveTypeModel = new LeaveType();
        $leaveTypes = $leaveTypeModel->getActiveTypes();
        
        foreach ($leaveTypes as $type) {
            // Use INSERT IGNORE to avoid duplicates - more reliable
            $sql = "INSERT IGNORE INTO {$this->table}
                    (user_id, leave_type_id, balance_year, total_allocated, used, pending)
                    VALUES (?, ?, ?, ?, 0, 0)";
            
            if ($this->db->query($sql)) {
                $this->db->bind('i', $userId);
                $this->db->bind('i', $type['id']);
                $this->db->bind('i', $year);
                $this->db->bind('i', $type['days_per_year']);
                
                $result = $this->db->execute();
                error_log("Initialize balance for user $userId, type {$type['id']}: " . ($result ? 'success' : 'failed or duplicate'));
            }
        }
        
        return true;
    }

    /**
     * Update balance after leave approval
     */
    public function updateAfterApproval($userId, $leaveTypeId, $days) {
        $year = date('Y');
        
        $sql = "UPDATE {$this->table}
                SET used = used + ?, pending = pending - ?
                WHERE user_id = ? AND leave_type_id = ? AND balance_year = ?";
        
        if ($this->db->query($sql)) {
            $this->db->bind('d', $days);
            $this->db->bind('d', $days);
            $this->db->bind('i', $userId);
            $this->db->bind('i', $leaveTypeId);
            $this->db->bind('i', $year);
            
            return $this->db->execute();
        }
        return false;
    }

    /**
     * Update balance after leave request
     */
    public function updateAfterRequest($userId, $leaveTypeId, $days) {
        $year = date('Y');
        
        $sql = "UPDATE {$this->table}
                SET pending = pending + ?
                WHERE user_id = ? AND leave_type_id = ? AND balance_year = ?";
        
        if ($this->db->query($sql)) {
            $this->db->bind('d', $days);
            $this->db->bind('i', $userId);
            $this->db->bind('i', $leaveTypeId);
            $this->db->bind('i', $year);
            
            return $this->db->execute();
        }
        return false;
    }

    /**
     * Update balance after leave rejection
     */
    public function updateAfterRejection($userId, $leaveTypeId, $days) {
        $year = date('Y');
        
        $sql = "UPDATE {$this->table}
                SET pending = pending - ?
                WHERE user_id = ? AND leave_type_id = ? AND balance_year = ?";
        
        if ($this->db->query($sql)) {
            $this->db->bind('d', $days);
            $this->db->bind('i', $userId);
            $this->db->bind('i', $leaveTypeId);
            $this->db->bind('i', $year);
            
            return $this->db->execute();
        }
        return false;
    }

    /**
     * Get organization-wide balance report
     */
    public function getOrganizationReport($year = null) {
        if (!$year) {
            $year = date('Y');
        }
        
        $sql = "SELECT 
                u.id, u.name, u.employee_id, u.department,
                lt.id as leave_type_id, lt.name as leave_type_name, lt.code,
                lb.total_allocated, lb.used, lb.pending,
                (lb.total_allocated - lb.used - lb.pending) as available
                FROM {$this->table} lb
                JOIN users u ON lb.user_id = u.id
                JOIN leave_types lt ON lb.leave_type_id = lt.id
                WHERE lb.balance_year = ? AND u.status = 'active'
                ORDER BY u.name, lt.name";
        
        if ($this->db->query($sql)) {
            $this->db->bind('i', $year);
            return $this->db->resultSet();
        }
        return [];
    }
}
