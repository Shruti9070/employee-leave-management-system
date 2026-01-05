<?php
/**
 * Admin Controller
 * 
 * Handles admin dashboard and management functions
 */

class AdminController extends Controller {
    
    public function __construct() {
        parent::__construct();
        $this->requireRole('admin');
    }

    /**
     * Admin dashboard
     */
    public function dashboard() {
        $userModel = new User();
        $leaveModel = new Leave();
        $balanceModel = new LeaveBalance();

        $totalUsers = $userModel->count('*', "role != 'admin' AND status = 'active'");
        $pendingRequests = $leaveModel->count('*', "status = 'pending'");
        $approvedLeaves = $leaveModel->count('*', "status = 'approved' AND YEAR(start_date) = YEAR(NOW())");
        $statistics = $leaveModel->getStatistics();

        $data = [
            'total_users' => $totalUsers,
            'pending_requests' => $pendingRequests,
            'approved_leaves' => $approvedLeaves,
            'statistics' => $statistics,
            'success' => Session::flash('success'),
            'error' => Session::flash('error')
        ];

        $this->view('admin.dashboard', $data);
    }

    /**
     * Manage users
     */
    public function users() {
        $userModel = new User();

        $search = $this->getInput('search');
        
        if ($search) {
            $users = $userModel->search($search);
        } else {
            $users = $userModel->getActiveUsers();
        }

        $data = [
            'users' => $users,
            'search' => $search,
            'success' => Session::flash('success')
        ];

        $this->view('admin.users', $data);
    }

    /**
     * Add new user
     */
    public function addUser() {
        $data = [];

        if ($this->isPost()) {
            $input = $this->getInput();

            // Validation
            Validator::reset();
            Validator::required($input['name'], 'Name');
            Validator::required($input['email'], 'Email');
            Validator::email($input['email'], 'Email');
            Validator::required($input['employee_id'], 'Employee ID');
            Validator::required($input['role'], 'Role');

            if (Validator::hasErrors()) {
                $data['errors'] = Validator::getErrors();
            } else {
                $userModel = new User();

                // Check if email exists
                if ($userModel->findBy('email', $input['email'])) {
                    Validator::addError('email', 'Email already exists');
                    $data['errors'] = Validator::getErrors();
                } else {
                    $password = bin2hex(random_bytes(4)); // Generate random password
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                    $userData = [
                        'name' => Validator::sanitize($input['name']),
                        'email' => Validator::sanitize($input['email']),
                        'password' => $hashedPassword,
                        'employee_id' => Validator::sanitize($input['employee_id']),
                        'department' => Validator::sanitize($input['department'] ?? ''),
                        'position' => Validator::sanitize($input['position'] ?? ''),
                        'role' => $input['role'],
                        'phone' => Validator::sanitize($input['phone'] ?? ''),
                        'status' => 'active'
                    ];

                    // Insert user
                    $sql = "INSERT INTO users (name, email, password, employee_id, department, position, role, phone, status) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

                    if ($this->db->query($sql)) {
                        $this->db->bind('s', $userData['name']);
                        $this->db->bind('s', $userData['email']);
                        $this->db->bind('s', $userData['password']);
                        $this->db->bind('s', $userData['employee_id']);
                        $this->db->bind('s', $userData['department']);
                        $this->db->bind('s', $userData['position']);
                        $this->db->bind('s', $userData['role']);
                        $this->db->bind('s', $userData['phone']);
                        $this->db->bind('s', $userData['status']);

                        if ($this->db->execute()) {
                            $userId = $this->db->lastInsertId();

                            // Initialize leave balance
                            $balanceModel = new LeaveBalance();
                            $balanceModel->initializeBalance($userId);

                            Session::flash('success', "User created successfully. Temporary password: {$password}");
                            $this->redirect('admin/users');
                        }
                    }

                    $data['errors'] = ['general' => ['Failed to create user']];
                }
            }
        }

        $data['roles'] = ['employee' => 'Employee', 'admin' => 'Admin'];
        $this->view('admin.add_user', $data);
    }

    /**
     * Edit user
     */
    public function editUser($id) {
        $userModel = new User();
        $user = $userModel->findById($id);

        if (!$user) {
            http_response_code(404);
            die('User not found');
        }

        $data = ['user' => $user, 'roles' => ['employee' => 'Employee', 'admin' => 'Admin']];

        if ($this->isPost()) {
            $input = $this->getInput();

            // Validation
            Validator::reset();
            Validator::required($input['name'], 'Name');
            Validator::required($input['email'], 'Email');
            Validator::email($input['email'], 'Email');

            if (Validator::hasErrors()) {
                $data['errors'] = Validator::getErrors();
            } else {
                $userData = [
                    'name' => Validator::sanitize($input['name']),
                    'email' => Validator::sanitize($input['email']),
                    'phone' => Validator::sanitize($input['phone'] ?? ''),
                    'department' => Validator::sanitize($input['department'] ?? ''),
                    'position' => Validator::sanitize($input['position'] ?? ''),
                    'role' => $input['role'],
                    'status' => $input['status']
                ];

                $sql = "UPDATE users SET name = ?, email = ?, phone = ?, department = ?, position = ?, role = ?, status = ? WHERE id = ?";

                if ($this->db->query($sql)) {
                    $this->db->bind('s', $userData['name']);
                    $this->db->bind('s', $userData['email']);
                    $this->db->bind('s', $userData['phone']);
                    $this->db->bind('s', $userData['department']);
                    $this->db->bind('s', $userData['position']);
                    $this->db->bind('s', $userData['role']);
                    $this->db->bind('s', $userData['status']);
                    $this->db->bind('i', $id);

                    if ($this->db->execute()) {
                        Session::flash('success', 'User updated successfully');
                        $this->redirect('admin/users');
                    }
                }

                $data['errors'] = ['general' => ['Failed to update user']];
            }
        }

        $this->view('admin.edit_user', $data);
    }

    /**
     * Manage leave types
     */
    public function leaveTypes() {
        $leaveTypeModel = new LeaveType();
        $leaveTypes = $leaveTypeModel->findAll();

        $data = [
            'leave_types' => $leaveTypes,
            'success' => Session::flash('success')
        ];

        $this->view('admin.leave_types', $data);
    }

    /**
     * Add leave type
     */
    public function addLeaveType() {
        $data = [];

        if ($this->isPost()) {
            $input = $this->getInput();

            // Validation
            Validator::reset();
            Validator::required($input['name'], 'Name');
            Validator::required($input['code'], 'Code');
            Validator::required($input['days_per_year'], 'Days Per Year');

            if (Validator::hasErrors()) {
                $data['errors'] = Validator::getErrors();
            } else {
                $leaveTypeModel = new LeaveType();
                $typeData = [
                    'name' => Validator::sanitize($input['name']),
                    'code' => Validator::sanitize($input['code']),
                    'description' => Validator::sanitize($input['description'] ?? ''),
                    'days_per_year' => (int)$input['days_per_year'],
                    'is_paid' => isset($input['is_paid']) ? 1 : 0,
                    'requires_approval' => isset($input['requires_approval']) ? 1 : 0,
                    'can_carry_forward' => isset($input['can_carry_forward']) ? 1 : 0,
                    'max_carry_forward' => (int)($input['max_carry_forward'] ?? 0),
                    'color' => $input['color'] ?? '#3498db'
                ];

                if ($leaveTypeModel->createType($typeData)) {
                    Session::flash('success', 'Leave type created successfully');
                    $this->redirect('admin/leave_types');
                } else {
                    $data['errors'] = ['general' => ['Failed to create leave type']];
                }
            }
        }

        $this->view('admin.add_leave_type', $data);
    }

    /**
     * Edit leave type
     */
    public function editLeaveType($id) {
        $leaveTypeModel = new LeaveType();
        $leaveType = $leaveTypeModel->findById($id);

        if (!$leaveType) {
            http_response_code(404);
            die('Leave type not found');
        }

        $data = ['leave_type' => $leaveType];

        if ($this->isPost()) {
            $input = $this->getInput();

            Validator::reset();
            Validator::required($input['name'], 'Name');
            Validator::required($input['code'], 'Code');
            Validator::required($input['days_per_year'], 'Days Per Year');

            if (Validator::hasErrors()) {
                $data['errors'] = Validator::getErrors();
            } else {
                $typeData = [
                    'name' => Validator::sanitize($input['name']),
                    'code' => Validator::sanitize($input['code']),
                    'description' => Validator::sanitize($input['description'] ?? ''),
                    'days_per_year' => (int)$input['days_per_year'],
                    'is_paid' => isset($input['is_paid']) ? 1 : 0,
                    'requires_approval' => isset($input['requires_approval']) ? 1 : 0,
                    'can_carry_forward' => isset($input['can_carry_forward']) ? 1 : 0,
                    'max_carry_forward' => (int)($input['max_carry_forward'] ?? 0),
                    'color' => $input['color'] ?? '#3498db',
                    'status' => $input['status'] ?? 'active'
                ];

                if ($leaveTypeModel->updateType($id, $typeData)) {
                    Session::flash('success', 'Leave type updated successfully');
                    $this->redirect('admin/leave_types');
                } else {
                    $data['errors'] = ['general' => ['Failed to update leave type']];
                }
            }
        }

        $this->view('admin.edit_leave_type', $data);
    }

    /**
     * Leave balance reports
     */
    public function balanceReports() {
        $balanceModel = new LeaveBalance();
        $year = $this->getInput('year', date('Y'));

        $balances = $balanceModel->getOrganizationReport($year);

        // Group by employee
        $report = [];
        foreach ($balances as $balance) {
            $empId = $balance['id'];
            if (!isset($report[$empId])) {
                $report[$empId] = [
                    'employee_name' => $balance['employee_name'],
                    'employee_id' => $balance['employee_id'],
                    'department' => $balance['department'],
                    'leaves' => []
                ];
            }
            $report[$empId]['leaves'][] = $balance;
        }

        $data = [
            'report' => $report,
            'year' => $year,
            'years' => range(2023, date('Y') + 1)
        ];

        $this->view('admin.balance_reports', $data);
    }

    /**
     * URL Aliases for snake_case compatibility
     */
    public function add_user() {
        $this->addUser();
    }

    public function edit_user($id) {
        $this->editUser($id);
    }

    public function leave_types() {
        $this->leaveTypes();
    }

    public function add_leave_type() {
        $this->addLeaveType();
    }

    public function edit_leave_type($id) {
        $this->editLeaveType($id);
    }

    /**
     * Delete leave type
     */
    public function deleteLeaveType($id) {
        if (!$this->isPost()) {
            http_response_code(405);
            die('Method not allowed');
        }

        $token = $this->getInput('csrf_token');
        if (!CSRF::validateToken($token)) {
            Session::flash('error', 'Invalid request');
            $this->redirect('admin/leave_types');
        }

        $leaveTypeModel = new LeaveType();
        $leaveType = $leaveTypeModel->findById($id);

        if (!$leaveType) {
            Session::flash('error', 'Leave type not found');
            $this->redirect('admin/leave_types');
        }

        if ($leaveTypeModel->deleteType($id)) {
            Session::flash('success', 'Leave type deleted (marked inactive)');
        } else {
            Session::flash('error', 'Failed to delete leave type');
        }

        $this->redirect('admin/leave_types');
    }

    public function delete_leave_type($id) {
        $this->deleteLeaveType($id);
    }

    public function balance_reports() {
        $this->balanceReports();
    }
}
