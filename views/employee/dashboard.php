<?php include dirname(__DIR__) . '/layouts/header.php'; ?>

<div class="row mt-4">
    <div class="col-md-12">
        <h1 class="mb-4">
            <i class="fas fa-tachometer-alt"></i> Employee Dashboard
        </h1>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Pending Requests</h5>
                <h2 class="card-text"><?php echo $pending_count; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Approved Leaves</h5>
                <h2 class="card-text"><?php echo $approved_count; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Total Requests</h5>
                <h2 class="card-text"><?php echo $total_requests; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Days Used</h5>
                <h2 class="card-text"><?php echo $statistics['total_days_used'] ?? 0; ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-calendar-alt"></i> Leave Balance</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($leave_balances)): ?>
                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th>Leave Type</th>
                                <th>Allocated</th>
                                <th>Used</th>
                                <th>Available</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($leave_balances as $balance): ?>
                                <tr>
                                    <td><strong><?php echo $balance['leave_type_name']; ?></strong></td>
                                    <td><?php echo $balance['total_allocated']; ?></td>
                                    <td><span class="badge bg-danger"><?php echo $balance['used']; ?></span></td>
                                    <td>
                                        <span class="badge bg-success">
                                            <?php echo $balance['available']; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-muted">No leave balance information available.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Statistics</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4">
                        <h4><?php echo $statistics['total_requests'] ?? 0; ?></h4>
                        <p class="text-muted">Total Requests</p>
                    </div>
                    <div class="col-md-4">
                        <h4><?php echo $statistics['approved'] ?? 0; ?></h4>
                        <p class="text-muted">Approved</p>
                    </div>
                    <div class="col-md-4">
                        <h4><?php echo $statistics['pending'] ?? 0; ?></h4>
                        <p class="text-muted">Pending</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-plus-circle"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <a href="<?php echo APP_URL; ?>/employee/apply_leave" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Apply for Leave
                </a>
                <a href="<?php echo APP_URL; ?>/employee/leave_history" class="btn btn-info">
                    <i class="fas fa-history"></i> View History
                </a>
                <a href="<?php echo APP_URL; ?>/employee/profile" class="btn btn-secondary">
                    <i class="fas fa-user"></i> My Profile
                </a>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/layouts/footer.php'; ?>
