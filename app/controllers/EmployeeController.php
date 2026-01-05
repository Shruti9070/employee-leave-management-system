<?php
/**
 * Employee Controller
 * Handles employee leave requests and dashboard
 */

class EmployeeController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
    }

    /**
     * Employee dashboard
     */
    public function dashboard()
    {
        $userId = Session::getUserId();

        $userModel = new User();
        $leaveModel = new Leave();
        $balanceModel = new LeaveBalance();

        $data = [
            'user'            => $userModel->findById($userId),
            'pending_count'   => count($leaveModel->getUserLeaves($userId, 'pending')),
            'approved_count'  => count($leaveModel->getUserLeaves($userId, 'approved')),
            'total_requests'  => count($leaveModel->getUserLeaves($userId)),
            'leave_balances'  => $balanceModel->getUserBalances($userId),
            'statistics'      => $leaveModel->getStatistics(),
            'success'         => Session::flash('success'),
            'error'           => Session::flash('error')
        ];

        $this->view('employee.dashboard', $data);
    }

    /**
     * Apply for leave
     */
    public function applyLeave()
    {
        $userId = Session::getUserId();

        $leaveTypeModel = new LeaveType();
        $leaveModel     = new Leave();
        $balanceModel   = new LeaveBalance();

        // Ensure balances exist for all leave types
        $balanceModel->initializeBalance($userId);

        $data = [
            'leave_types' => $leaveTypeModel->getActiveTypes(),
            'balances'    => $balanceModel->getUserBalances($userId),
            'errors'      => [],
            'form'        => []
        ];

        if (!$this->isPost()) {
            return $this->view('employee.apply_leave', $data);
        }

        $input     = $this->getInput();
        $ltId      = (int)($input['leave_type_id'] ?? 0);
        $startDate = $input['start_date'] ?? '';
        $endDate   = $input['end_date'] ?? '';
        $reason    = trim($input['reason'] ?? '');

        Validator::reset();

        // Basic validation
        if ($ltId <= 0) {
            Validator::addError('leave_type_id', 'Please select a leave type');
        }

        if (!$startDate || !$endDate) {
            Validator::addError('date', 'Start and End dates are required');
        }

        if ($startDate && $endDate && strtotime($startDate) > strtotime($endDate)) {
            Validator::addError('date', 'Start date must be before end date');
        }

        if ($reason === '') {
            Validator::addError('reason', 'Reason is required');
        }

        if (Validator::hasErrors()) {
            $data['errors'] = Validator::getErrors();
            $data['form']   = $input;
            return $this->view('employee.apply_leave', $data);
        }

        // Calculate working days
        $days = $this->calculateLeaveDays($startDate, $endDate);

        // Validate leave balance - auto-create if missing
        $balance = $balanceModel->getBalance($userId, $ltId);

        if (!$balance) {
            // Balance missing - auto-create it
            error_log("Missing leave balance for user $userId, leave type $ltId - auto-creating");
            $balanceModel->initializeBalance($userId);
            
            // Try to get the balance again
            $balance = $balanceModel->getBalance($userId, $ltId);
            
            if (!$balance) {
                // Missing leave balance row in database; log once for diagnostics
                $logPath = __DIR__ . '/../../storage/logs/error.log';
                $logMsg  = sprintf(
                    "[%s] Missing balance even after init: user=%d, leave_type=%d\n",
                    date('c'),
                    $userId,
                    $ltId
                );
                error_log($logMsg, 3, $logPath);
                $data['errors']['leave_type_id'][] = 'No leave balance allocated for this leave type';
                $data['form'] = $input;
                return $this->view('employee.apply_leave', $data);
            }
        }

        $available =
            $balance['total_allocated']
            - $balance['used']
            - $balance['pending'];

        if ($days > $available) {
            $data['errors']['leave_type_id'][] =
                'Insufficient leave balance';
            return $this->view('employee.apply_leave', $data);
        }

        // Create leave request
        $leaveData = [
            'user_id'         => $userId,
            'leave_type_id'   => $ltId,
            'start_date'      => $startDate,
            'end_date'        => $endDate,
            'number_of_days'  => $days,
            'reason'          => Validator::sanitize($reason),
            'status'          => 'pending'
        ];

        if ($leaveModel->createLeave($leaveData)) {
            $balanceModel->updateAfterRequest($userId, $ltId, $days);
            Session::flash('success', 'Leave request submitted successfully');
            return $this->redirect('employee/dashboard');
        }

        $data['errors']['general'][] = 'Failed to submit leave request';
        return $this->view('employee.apply_leave', $data);
    }

    /**
     * Show the employee's leave history with optional filters
     */
    public function leaveHistory()
    {
        return $this->renderLeaveHistory();
    }

    /**
     * View a single leave request (employee-only)
     */
    public function viewLeave($id)
    {
        $userId = Session::getUserId();
        $leaveModel = new Leave();
        $leave = $leaveModel->getLeaveDetails($id);

        if (!$leave) {
            http_response_code(404);
            die('Leave request not found');
        }

        if ((int)$leave['user_id'] !== (int)$userId) {
            http_response_code(403);
            die('Access denied');
        }

        $this->view('employee.view_leave', ['leave' => $leave]);
    }

    /**
     * Cancel a pending leave request
     */
    public function cancelLeave($id)
    {
        if (!$this->isPost()) {
            http_response_code(405);
            die('Method not allowed');
        }

        if (!CSRF::validateToken($this->getInput('csrf_token'))) {
            Session::flash('error', 'Invalid request');
            return $this->redirect('employee/leave_history');
        }

        $userId = Session::getUserId();
        $leaveModel = new Leave();
        $leave = $leaveModel->findById($id);

        if (!$leave || (int)$leave['user_id'] !== (int)$userId) {
            http_response_code(404);
            die('Leave request not found');
        }

        if ($leave['status'] !== 'pending') {
            Session::flash('error', 'Only pending leave requests can be cancelled');
            return $this->redirect('employee/leave_history');
        }

        $updateData = [
            'status'           => 'cancelled',
            'approval_date'    => date('Y-m-d H:i:s'),
            'approval_remarks' => 'Cancelled by employee'
        ];

        $updated = $leaveModel->update($id, $updateData);

        if ($updated) {
            $balanceModel = new LeaveBalance();
            $balanceModel->updateAfterRejection(
                $leave['user_id'],
                $leave['leave_type_id'],
                $leave['number_of_days']
            );

            Session::flash('success', 'Leave request cancelled successfully');
        } else {
            Session::flash('error', 'Failed to cancel leave request');
        }

        $this->redirect('employee/leave_history');
    }

    /**
     * Calculate working days (excluding weekends)
     */
    private function calculateLeaveDays($startDate, $endDate)
    {
        $start = new DateTime($startDate);
        $end   = new DateTime($endDate);
        $end->modify('+1 day');

        $days = 0;
        while ($start < $end) {
            if (!in_array((int)$start->format('w'), WEEKEND_DAYS)) {
                $days++;
            }
            $start->modify('+1 day');
        }

        return $days;
    }

    /**
     * Aliases (URL compatibility)
     */
    public function apply_leave()        { $this->applyLeave(); }
    public function leave_history()      { $this->renderLeaveHistory(); }
    public function view_leave($id)      { $this->viewLeave($id); }
    public function cancel_leave($id)    { $this->cancelLeave($id); }

    /**
     * Shared implementation for leave history routes
     */
    private function renderLeaveHistory()
    {
        $userId = Session::getUserId();
        $status = $this->getInput('status', '');
        $year   = (int)$this->getInput('year', date('Y'));

        $leaveModel = new Leave();

        $leaves = $leaveModel->getUserLeaves(
            $userId,
            $status !== '' ? $status : null,
            $year ?: null
        );

        $data = [
            'leaves' => $leaves,
            'status' => $status,
            'year'   => $year,
            'years'  => range(2023, date('Y') + 1)
        ];

        return $this->view('employee.leave_history', $data);
    }
}
