<?php
/**
 * Leave Controller
 * 
 * Handles leave operations for managers and admin
 */

class LeaveController extends Controller {
    
    public function __construct() {
        parent::__construct();
        $this->requireAuth();
    }

    /**
     * View all leave requests (manager/admin)
     */
    public function index() {
        $role = Session::getUserRole();
        $userId = Session::getUserId();
        $leaveModel = new Leave();

        if ($role === 'manager') {
            $leaves = $leaveModel->getManagerPendingRequests($userId);
        } elseif ($role === 'admin') {
            $status = $this->getInput('status', 'pending');
            $year = $this->getInput('year', date('Y'));

            $sql = "SELECT l.*, u.name as employee_name, u.employee_id, u.department,
                    lt.name as leave_type_name
                    FROM leaves l
                    JOIN users u ON l.user_id = u.id
                    JOIN leave_types lt ON l.leave_type_id = lt.id
                    WHERE 1=1";

            if ($status) {
                $sql .= " AND l.status = '{$status}'";
            }
            if ($year) {
                $sql .= " AND YEAR(l.start_date) = {$year}";
            }

            $sql .= " ORDER BY l.created_at DESC";

            if ($this->db->query($sql)) {
                $leaves = $this->db->resultSet();
            } else {
                $leaves = [];
            }

            $data = [
                'leaves' => $leaves,
                'status' => $status,
                'year' => $year,
                'years' => range(2023, date('Y') + 1)
            ];
        } else {
            http_response_code(403);
            die('Access denied');
        }

        if (!isset($data)) {
            $data = ['leaves' => $leaves];
        }

        $this->view('leave.index', $data);
    }

    /**
     * View leave request details
     */
    public function viewLeave($id) {
        $leaveModel = new Leave();
        $leave = $leaveModel->getLeaveDetails($id);

        if (!$leave) {
            http_response_code(404);
            die('Leave request not found');
        }

        // Check authorization
        $role = Session::getUserRole();
        $userId = Session::getUserId();

        if ($role === 'employee' && $leave['user_id'] != $userId) {
            http_response_code(403);
            die('Access denied');
        }

        if ($role === 'manager' && $leave['user_id'] != $userId) {
            // Manager can only view their subordinates' leaves
            $userModel = new User();
            $subordinates = $userModel->getSubordinates($userId);
            $subordinateIds = array_column($subordinates, 'id');

            if (!in_array($leave['user_id'], $subordinateIds)) {
                http_response_code(403);
                die('Access denied');
            }
        }

        $data = ['leave' => $leave];
        $this->view('leave.view', $data);
    }

    /**
     * Approve leave request
     */
    public function approve($id) {
        if (!$this->isPost()) {
            http_response_code(405);
            die('Method not allowed');
        }

        // CSRF validation
        $token = $this->getInput('csrf_token');
        if (!CSRF::validateToken($token)) {
            Session::flash('error', 'Invalid request');
            $this->redirect('leave/index');
        }

        $leaveModel = new Leave();
        $leave = $leaveModel->findById($id);

        if (!$leave) {
            http_response_code(404);
            die('Leave request not found');
        }

        if ($leave['status'] !== 'pending') {
            Session::flash('error', 'Only pending leave requests can be approved');
            $this->redirect('leave/index');
        }

        // Check authorization
        $role = Session::getUserRole();
        $userId = Session::getUserId();

        if ($role === 'manager') {
            $userModel = new User();
            $subordinates = $userModel->getSubordinates($userId);
            $subordinateIds = array_column($subordinates, 'id');

            if (!in_array($leave['user_id'], $subordinateIds)) {
                http_response_code(403);
                die('Access denied');
            }
        } elseif ($role !== 'admin') {
            http_response_code(403);
            die('Access denied');
        }

        $remarks = $this->getInput('remarks');

        if ($leaveModel->approveLeave($id, $userId, $remarks)) {
            // Update balance
            $balanceModel = new LeaveBalance();
            $success = $balanceModel->updateAfterApproval(
                $leave['user_id'],
                $leave['leave_type_id'],
                $leave['number_of_days']
            );
            
            error_log("Balance update after approval: " . ($success ? 'success' : 'failed'));
            Session::flash('success', 'Leave request approved successfully');
        } else {
            Session::flash('error', 'Failed to approve leave request. It may no longer be pending.');
        }

        $this->redirect('leave/index');
    }

    /**
     * Reject leave request
     */
    public function reject($id) {
        if (!$this->isPost()) {
            http_response_code(405);
            die('Method not allowed');
        }

        // CSRF validation
        $token = $this->getInput('csrf_token');
        if (!CSRF::validateToken($token)) {
            Session::flash('error', 'Invalid request');
            $this->redirect('leave/index');
        }

        $leaveModel = new Leave();
        $leave = $leaveModel->findById($id);

        if (!$leave) {
            http_response_code(404);
            die('Leave request not found');
        }

        if ($leave['status'] !== 'pending') {
            Session::flash('error', 'Only pending leave requests can be rejected');
            $this->redirect('leave/index');
        }

        // Check authorization
        $role = Session::getUserRole();
        $userId = Session::getUserId();

        if ($role === 'manager') {
            $userModel = new User();
            $subordinates = $userModel->getSubordinates($userId);
            $subordinateIds = array_column($subordinates, 'id');

            if (!in_array($leave['user_id'], $subordinateIds)) {
                http_response_code(403);
                die('Access denied');
            }
        } elseif ($role !== 'admin') {
            http_response_code(403);
            die('Access denied');
        }

        $remarks = $this->getInput('remarks');

        if ($leaveModel->rejectLeave($id, $userId, $remarks)) {
            // Update balance
            $balanceModel = new LeaveBalance();
            $success = $balanceModel->updateAfterRejection(
                $leave['user_id'],
                $leave['leave_type_id'],
                $leave['number_of_days']
            );
            
            error_log("Balance update after rejection: " . ($success ? 'success' : 'failed'));
            Session::flash('success', 'Leave request rejected successfully');
        } else {
            Session::flash('error', 'Failed to reject leave request. It may no longer be pending.');
        }

        $this->redirect('leave/index');
    }

    /**
     * Get leave statistics
     */
    public function statistics() {
        $this->requireRole('admin');

        $leaveModel = new Leave();
        $stats = $leaveModel->getStatistics();

        $data = ['statistics' => $stats];
        $this->view('leave.statistics', $data);
    }
}
