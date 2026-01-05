<?php
/**
 * Leave Model
 * 
 * Handles leave request database operations
 */

class Leave extends Model {
    protected $table = 'leaves';

    /**
     * Get leave request with full details
     */
    public function getLeaveDetails($leaveId) {
        $sql = "SELECT l.*, 
                u.name as employee_name, u.email as employee_email, u.department,
                lt.name as leave_type_name, lt.code as leave_type_code,
                ab.name as approved_by_name
                FROM {$this->table} l
                JOIN users u ON l.user_id = u.id
                JOIN leave_types lt ON l.leave_type_id = lt.id
                LEFT JOIN users ab ON l.approved_by = ab.id
                WHERE l.id = ?";
        
        if ($this->db->query($sql)) {
            $this->db->bind('i', $leaveId);
            return $this->db->single();
        }
        return null;
    }

    /**
     * Get all pending leave requests
     */
    public function getPendingRequests() {
        $sql = "SELECT l.*, 
                u.name as employee_name, u.email as employee_email, u.department, u.manager_id,
                lt.name as leave_type_name, lt.requires_approval
                FROM {$this->table} l
                JOIN users u ON l.user_id = u.id
                JOIN leave_types lt ON l.leave_type_id = lt.id
                WHERE l.status = 'pending'
                ORDER BY l.created_at DESC";
        
        if ($this->db->query($sql)) {
            return $this->db->resultSet();
        }
        return [];
    }

    /**
     * Get leave requests for manager approval
     */
    public function getManagerPendingRequests($managerId) {
        $sql = "SELECT l.*, 
                u.name as employee_name, u.email as employee_email, u.department,
                lt.name as leave_type_name
                FROM {$this->table} l
                JOIN users u ON l.user_id = u.id
                JOIN leave_types lt ON l.leave_type_id = lt.id
                WHERE l.status = 'pending' AND u.manager_id = ?
                ORDER BY l.created_at DESC";
        
        if ($this->db->query($sql)) {
            $this->db->bind('i', $managerId);
            return $this->db->resultSet();
        }
        return [];
    }

    /**
     * Get user's leave requests with filters
     */
    public function getUserLeaves($userId, $status = null, $year = null) {
        $sql = "SELECT l.*, lt.name as leave_type_name, lt.code as leave_type_code
                FROM {$this->table} l
                JOIN leave_types lt ON l.leave_type_id = lt.id
                WHERE l.user_id = ?";
        
        if ($status) {
            $sql .= " AND l.status = ?";
        }
        
        if ($year) {
            $sql .= " AND YEAR(l.start_date) = ?";
        }
        
        $sql .= " ORDER BY l.start_date DESC";
        
        if ($this->db->query($sql)) {
            $this->db->bind('i', $userId);
            if ($status) {
                $this->db->bind('s', $status);
            }
            if ($year) {
                $this->db->bind('i', $year);
            }
            return $this->db->resultSet();
        }
        return [];
    }

    /**
     * Check for leave conflicts
     */
    public function hasConflict($userId, $startDate, $endDate, $excludeId = null) {
        $sql = "SELECT COUNT(*) as conflict_count 
                FROM {$this->table}
                WHERE user_id = ? 
                AND status IN ('approved', 'pending')
                AND (
                    (start_date BETWEEN ? AND ?)
                    OR (end_date BETWEEN ? AND ?)
                    OR (start_date <= ? AND end_date >= ?)
                )";
        
        if ($excludeId) {
            $sql .= " AND id != ?";
        }
        
        if ($this->db->query($sql)) {
            $this->db->bind('i', $userId);
            $this->db->bind('s', $startDate);
            $this->db->bind('s', $endDate);
            $this->db->bind('s', $startDate);
            $this->db->bind('s', $endDate);
            $this->db->bind('s', $startDate);
            $this->db->bind('s', $endDate);
            
            if ($excludeId) {
                $this->db->bind('i', $excludeId);
            }
            
            $result = $this->db->single();
            return $result['conflict_count'] > 0;
        }
        return false;
    }

    /**
     * Create leave request
     */
    public function createLeave($data) {
        // Explicitly set status to pending if not provided
        if (!isset($data['status'])) {
            $data['status'] = 'pending';
        }
        
        $sql = "INSERT INTO {$this->table}
                (user_id, leave_type_id, start_date, end_date, number_of_days, reason, status)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        if ($this->db->query($sql)) {
            $this->db->bind('i', $data['user_id']);
            $this->db->bind('i', $data['leave_type_id']);
            $this->db->bind('s', $data['start_date']);
            $this->db->bind('s', $data['end_date']);
            $this->db->bind('d', $data['number_of_days']);
            $this->db->bind('s', $data['reason']);
            $this->db->bind('s', $data['status']);
            
            return $this->db->execute();
        }
        return false;
    }

    /**
     * Approve leave request
     */
    public function approveLeave($leaveId, $approverId, $remarks = null) {
        $sql = "UPDATE {$this->table} 
                SET status = 'approved', 
                    approved_by = ?, 
                    approval_date = NOW(), 
                    approval_remarks = ?
                WHERE id = ? AND status = 'pending'";
        
        if ($this->db->query($sql)) {
            $this->db->bind('i', $approverId);
            $this->db->bind('s', $remarks);
            $this->db->bind('i', $leaveId);
            
            $result = $this->db->execute();
            error_log("Approve leave ID: $leaveId, Approver: $approverId, Result: " . ($result ? 'success' : 'failed'));
            return $result;
        }
        return false;
    }

    /**
     * Reject leave request
     */
    public function rejectLeave($leaveId, $approverId, $remarks = null) {
        $sql = "UPDATE {$this->table} 
                SET status = 'rejected', 
                    approved_by = ?, 
                    approval_date = NOW(), 
                    approval_remarks = ?
                WHERE id = ? AND status = 'pending'";
        
        if ($this->db->query($sql)) {
            $this->db->bind('i', $approverId);
            $this->db->bind('s', $remarks);
            $this->db->bind('i', $leaveId);
            
            $result = $this->db->execute();
            
            // Log for debugging
            error_log("Rejected leave ID: $leaveId, Result: " . ($result ? 'success' : 'failed'));
            
            return $result;
        }
        return false;
    }

    /**
     * Get leave statistics
     */
    public function getStatistics($year = null) {
        if (!$year) {
            $year = date('Y');
        }
        
        $sql = "SELECT 
                COUNT(*) as total_requests,
                SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected,
                ROUND(SUM(number_of_days), 2) as total_days_used
                FROM {$this->table}
                WHERE YEAR(start_date) = ?";
        
        if ($this->db->query($sql)) {
            $this->db->bind('i', $year);
            return $this->db->single();
        }
        return null;
    }
}
