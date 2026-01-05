<!-- Sidebar Navigation -->
<nav class="col-md-2 d-md-block bg-light sidebar">
    <div class="sidebar-sticky pt-3">
        <div class="mb-3">
            <small class="text-muted text-uppercase font-weight-bold">MAIN MENU</small>
        </div>
        <ul class="nav flex-column">
            <?php if (Session::hasRole('admin')): ?>
                <!-- Admin Menu -->
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo APP_URL; ?>/admin/dashboard">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo APP_URL; ?>/admin/users">
                        <i class="fas fa-users"></i> Users
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo APP_URL; ?>/admin/leave_types">
                        <i class="fas fa-list"></i> Leave Types
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo APP_URL; ?>/leave/index">
                        <i class="fas fa-hourglass-half"></i> Leave Requests
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo APP_URL; ?>/admin/balance_reports">
                        <i class="fas fa-chart-bar"></i> Balance Reports
                    </a>
                </li>
            <?php elseif (Session::hasRole('manager')): ?>
                <!-- Manager Menu -->
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo APP_URL; ?>/employee/dashboard">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo APP_URL; ?>/leave/index">
                        <i class="fas fa-hourglass-half"></i> Pending Approvals
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo APP_URL; ?>/employee/apply_leave">
                        <i class="fas fa-plus-circle"></i> Apply Leave
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo APP_URL; ?>/employee/leave_history">
                        <i class="fas fa-history"></i> Leave History
                    </a>
                </li>
            <?php else: ?>
                <!-- Employee Menu -->
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo APP_URL; ?>/employee/dashboard">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo APP_URL; ?>/employee/apply_leave">
                        <i class="fas fa-plus-circle"></i> Apply Leave
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo APP_URL; ?>/employee/leave_history">
                        <i class="fas fa-history"></i> Leave History
                    </a>
                </li>
            <?php endif; ?>
        </ul>

        <div class="mt-4">
            <small class="text-muted text-uppercase font-weight-bold">ACCOUNT</small>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="<?php echo APP_URL; ?>/employee/profile">
                    <i class="fas fa-user"></i> My Profile
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo APP_URL; ?>/auth/change_password">
                    <i class="fas fa-lock"></i> Change Password
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo APP_URL; ?>/auth/logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </div>
</nav>
