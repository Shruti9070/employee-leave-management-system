<?php include dirname(__DIR__) . '/layouts/header.php'; ?>

<div class="row mt-4">
    <div class="col-md-12">
        <h1 class="mb-4">
            <i class="fas fa-tachometer-alt"></i> Admin Dashboard
        </h1>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Employees</h5>
                <h2 class="card-text"><?php echo $total_users; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Pending Requests</h5>
                <h2 class="card-text"><?php echo $pending_requests; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Approved (This Year)</h5>
                <h2 class="card-text"><?php echo $approved_leaves; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <h5 class="card-title">Total Days Used</h5>
                <h2 class="card-text"><?php echo $statistics['total_days_used'] ?? 0; ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Request Status Distribution</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td>Total Requests</td>
                        <td><strong><?php echo $statistics['total_requests'] ?? 0; ?></strong></td>
                    </tr>
                    <tr>
                        <td><span class="badge bg-success">Approved</span></td>
                        <td><strong><?php echo $statistics['approved'] ?? 0; ?></strong></td>
                    </tr>
                    <tr>
                        <td><span class="badge bg-warning">Pending</span></td>
                        <td><strong><?php echo $statistics['pending'] ?? 0; ?></strong></td>
                    </tr>
                    <tr>
                        <td><span class="badge bg-danger">Rejected</span></td>
                        <td><strong><?php echo $statistics['rejected'] ?? 0; ?></strong></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-tools"></i> Admin Functions</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    <a href="<?php echo APP_URL; ?>/admin/users" class="list-group-item list-group-item-action">
                        <i class="fas fa-users"></i> Manage Users
                    </a>
                    <a href="<?php echo APP_URL; ?>/admin/add_user" class="list-group-item list-group-item-action">
                        <i class="fas fa-user-plus"></i> Add New User
                    </a>
                    <a href="<?php echo APP_URL; ?>/leave/index" class="list-group-item list-group-item-action">
                        <i class="fas fa-hourglass-half"></i> Leave Requests
                    </a>
                    <a href="<?php echo APP_URL; ?>/admin/leave_types" class="list-group-item list-group-item-action">
                        <i class="fas fa-list"></i> Leave Types
                    </a>
                    <a href="<?php echo APP_URL; ?>/admin/balance_reports" class="list-group-item list-group-item-action">
                        <i class="fas fa-chart-bar"></i> Balance Reports
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/layouts/footer.php'; ?>
