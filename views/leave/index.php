<?php include dirname(__DIR__) . '/layouts/header.php'; ?>

<div class="row mt-4">
    <div class="col-md-12">
        <h2 class="mb-4">
            <i class="fas fa-hourglass-half"></i> Leave Requests
        </h2>

        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="mb-0">Pending & Recent Requests</h5>
                    </div>
                    <div class="col-md-6">
                        <?php if (Session::hasRole('admin')): ?>
                            <form method="GET" class="d-flex gap-2">
                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="">All Status</option>
                                    <option value="pending" <?php echo $status === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="approved" <?php echo $status === 'approved' ? 'selected' : ''; ?>>Approved</option>
                                    <option value="rejected" <?php echo $status === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                </select>
                                <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <?php foreach ($years ?? range(2023, date('Y') + 1) as $y): ?>
                                        <option value="<?php echo $y; ?>" <?php echo ($year ?? date('Y')) == $y ? 'selected' : ''; ?>>
                                            <?php echo $y; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <?php if (!empty($leaves)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Employee</th>
                                    <th>Leave Type</th>
                                    <th>Duration</th>
                                    <th>Days</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($leaves as $leave): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($leave['employee_name']); ?></strong>
                                            <br>
                                            <small class="text-muted"><?php echo $leave['department']; ?></small>
                                        </td>
                                        <td><?php echo $leave['leave_type_name']; ?></td>
                                        <td>
                                            <?php echo !empty($leave['start_date']) ? date('d-M-Y', strtotime($leave['start_date'])) : 'N/A'; ?> to 
                                            <?php echo !empty($leave['end_date']) ? date('d-M-Y', strtotime($leave['end_date'])) : 'N/A'; ?>
                                        </td>
                                        <td><?php echo $leave['number_of_days']; ?></td>
                                        <td>
                                            <?php 
                                            $statusClass = [
                                                'pending' => 'warning',
                                                'approved' => 'success',
                                                'rejected' => 'danger',
                                                'cancelled' => 'secondary'
                                            ][$leave['status']] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?php echo $statusClass; ?>">
                                                <?php echo ucfirst($leave['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="<?php echo APP_URL; ?>/leave/view/<?php echo $leave['id']; ?>" 
                                               class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if ($leave['status'] === 'pending'): ?>
                                                <div class="btn-group" role="group">
                                                    <form method="POST" action="<?php echo APP_URL; ?>/leave/approve/<?php echo $leave['id']; ?>" 
                                                          style="display: inline;">
                                                        <?php CSRF::outputToken(); ?>
                                                        <button type="submit" class="btn btn-sm btn-success" title="Approve">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                    </form>
                                                    <form method="POST" action="<?php echo APP_URL; ?>/leave/reject/<?php echo $leave['id']; ?>" 
                                                          style="display: inline;">
                                                        <?php CSRF::outputToken(); ?>
                                                        <button type="submit" class="btn btn-sm btn-danger" title="Reject">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> No leave requests found.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/layouts/footer.php'; ?>
