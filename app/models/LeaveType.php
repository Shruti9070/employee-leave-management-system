<?php
/**
 * Leave Type Model
 * 
 * Handles leave type database operations
 */

class LeaveType extends Model {
    protected $table = 'leave_types';

    /**
     * Ensure default leave types exist so dropdowns never break
     */
    private function seedDefaultsIfEmpty() {
        if ($this->count('*') > 0) {
            return;
        }

        $defaults = [
            ['Annual Leave', 'AL', 'Paid annual leave', 20, 1, 1, 0, 0, '#3498db'],
            ['Sick Leave', 'SL', 'Medical/sick leave', 10, 1, 0, 0, 0, '#e74c3c'],
            ['Casual Leave', 'CL', 'Short casual leave', 5, 1, 1, 0, 0, '#2ecc71'],
        ];

        $sql = "INSERT INTO {$this->table} (name, code, description, days_per_year, is_paid, requires_approval, can_carry_forward, max_carry_forward, color, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'active')";

        foreach ($defaults as $row) {
            if ($this->db->query($sql)) {
                $this->db->bind('s', $row[0]); // name
                $this->db->bind('s', $row[1]); // code
                $this->db->bind('s', $row[2]); // description
                $this->db->bind('i', $row[3]); // days_per_year
                $this->db->bind('i', $row[4]); // is_paid
                $this->db->bind('i', $row[5]); // requires_approval
                $this->db->bind('i', $row[6]); // can_carry_forward
                $this->db->bind('i', $row[7]); // max_carry_forward
                $this->db->bind('s', $row[8]); // color
                $this->db->execute();
            }
        }
    }

    /**
     * Get all active leave types
     */
    public function getActiveTypes() {
        // Auto-seed defaults if the table is empty to avoid "Leave type not found"
        $this->seedDefaultsIfEmpty();

        $sql = "SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY name ASC";
        
        if ($this->db->query($sql)) {
            return $this->db->resultSet();
        }
        return [];
    }

    /**
     * Get leave type with details
     */
    public function getTypeDetails($typeId) {
        $sql = "SELECT lt.*, 
                COUNT(l.id) as total_leaves,
                SUM(CASE WHEN l.status = 'approved' THEN l.number_of_days ELSE 0 END) as total_used
                FROM {$this->table} lt
                LEFT JOIN leaves l ON lt.id = l.leave_type_id AND YEAR(l.start_date) = YEAR(NOW())
                WHERE lt.id = ?
                GROUP BY lt.id";
        
        if ($this->db->query($sql)) {
            $this->db->bind('i', $typeId);
            return $this->db->single();
        }
        return null;
    }

    /**
     * Get leave type usage statistics
     */
    public function getStatistics($typeId) {
        $sql = "SELECT 
                COUNT(l.id) as total_requests,
                SUM(CASE WHEN l.status = 'approved' THEN 1 ELSE 0 END) as approved_count,
                SUM(CASE WHEN l.status = 'pending' THEN 1 ELSE 0 END) as pending_count,
                SUM(CASE WHEN l.status = 'rejected' THEN 1 ELSE 0 END) as rejected_count,
                ROUND(AVG(l.number_of_days), 2) as average_days
                FROM leaves l
                WHERE l.leave_type_id = ? AND YEAR(l.start_date) = YEAR(NOW())";
        
        if ($this->db->query($sql)) {
            $this->db->bind('i', $typeId);
            return $this->db->single();
        }
        return null;
    }

    /**
     * Create new leave type
     */
    public function createType($data) {
        $sql = "INSERT INTO {$this->table} 
                (name, code, description, days_per_year, is_paid, requires_approval, can_carry_forward, max_carry_forward, color, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'active')";
        
        if ($this->db->query($sql)) {
            $this->db->bind('s', $data['name']);
            $this->db->bind('s', $data['code']);
            $this->db->bind('s', $data['description']);
            $this->db->bind('i', $data['days_per_year']);
            $this->db->bind('i', $data['is_paid']);
            $this->db->bind('i', $data['requires_approval']);
            $this->db->bind('i', $data['can_carry_forward']);
            $this->db->bind('i', $data['max_carry_forward']);
            $this->db->bind('s', $data['color']);
            
            return $this->db->execute();
        }
        return false;
    }

    /**
     * Update leave type
     */
    public function updateType($typeId, $data) {
        $sql = "UPDATE {$this->table} SET 
                name = ?, code = ?, description = ?, days_per_year = ?, 
                is_paid = ?, requires_approval = ?, can_carry_forward = ?, 
                max_carry_forward = ?, color = ?, status = ?
                WHERE id = ?";
        
        if ($this->db->query($sql)) {
            $this->db->bind('s', $data['name']);
            $this->db->bind('s', $data['code']);
            $this->db->bind('s', $data['description']);
            $this->db->bind('i', $data['days_per_year']);
            $this->db->bind('i', $data['is_paid']);
            $this->db->bind('i', $data['requires_approval']);
            $this->db->bind('i', $data['can_carry_forward']);
            $this->db->bind('i', $data['max_carry_forward']);
            $this->db->bind('s', $data['color']);
            $this->db->bind('s', $data['status']);
            $this->db->bind('i', $typeId);
            
            return $this->db->execute();
        }
        return false;
    }

    /**
     * Soft delete a leave type by marking it inactive
     */
    public function deleteType($typeId) {
        $sql = "UPDATE {$this->table} SET status = 'inactive' WHERE id = ?";

        if ($this->db->query($sql)) {
            $this->db->bind('i', $typeId);
            return $this->db->execute();
        }

        return false;
    }
}
