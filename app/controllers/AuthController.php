<?php
/**
 * Authentication Controller
 * 
 * Handles user authentication and authorization
 */

class AuthController extends Controller {
    
    /**
     * Display login page
     */
    public function login() {
        // Redirect if already logged in
        if (Session::isLoggedIn()) {
            $this->redirect('employee/dashboard');
        }

        $data = [];
        if ($this->isPost()) {
            $email = $this->getInput('email');
            $password = $this->getInput('password');

            $auth = new Auth();
            $result = $auth->login($email, $password);

            if ($result['success']) {
                // Redirect based on role
                $role = Session::getUserRole();
                if ($role === 'admin') {
                    $this->redirect('admin/dashboard');
                } elseif ($role === 'manager') {
                    $this->redirect('employee/dashboard');
                } else {
                    $this->redirect('employee/dashboard');
                }
            } else {
                $data['errors'] = $result['errors'] ?? [];
            }
        }

        $this->view('auth.login', $data);
    }

    /**
     * Display registration page
     */
    public function register() {
        // Redirect if already logged in
        if (Session::isLoggedIn()) {
            $this->redirect('employee/dashboard');
        }

        $data = [];
        if ($this->isPost()) {
            $input = $this->getInput();
            
            $auth = new Auth();
            $result = $auth->register($input);

            if ($result['success']) {
                Session::flash('success', 'Registration successful! Please login.');
                $this->redirect('auth/login');
            } else {
                $data['errors'] = $result['errors'] ?? [];
                $data['form'] = $input;
            }
        }

        $this->view('auth.login', array_merge($data, ['show_register' => true]));
    }

    /**
     * Logout user
     */
    public function logout() {
        Auth::logout();
        Session::flash('success', 'Logged out successfully');
        $this->redirect('auth/login');
    }

    /**
     * Display change password page
     */
    public function changePassword() {
        $this->requireAuth();

        $data = [];
        if ($this->isPost()) {
            $oldPassword = $this->getInput('old_password');
            $newPassword = $this->getInput('new_password');
            $confirmPassword = $this->getInput('confirm_password');

            $auth = new Auth();
            $result = $auth->changePassword(
                Session::getUserId(),
                $oldPassword,
                $newPassword,
                $confirmPassword
            );

            if ($result['success']) {
                Session::flash('success', $result['message']);
                $this->redirect('employee/dashboard');
            } else {
                $data['errors'] = $result['errors'] ?? [];
            }
        }

        $this->view('employee.change_password', $data);
    }

    /**
     * Forgot password (basic implementation)
     */
    public function forgotPassword() {
        if (Session::isLoggedIn()) {
            $this->redirect('employee/dashboard');
        }

        $data = [];
        if ($this->isPost()) {
            $email = $this->getInput('email');

            // In production, send reset email
            // For now, just show success message
            Session::flash('success', 'Password reset instructions sent to your email');
            $this->redirect('auth/login');
        }

        $this->view('auth.forgot_password', $data);
    }
}
