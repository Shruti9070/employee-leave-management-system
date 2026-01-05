<?php include dirname(__DIR__) . '/layouts/header.php'; ?>

<div class="row mt-4">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-eye"></i> Leave Request Details
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted">Employee</p>
                        <h5><?php echo htmlspecialchars($leave['employee_name']); ?></h5>
                        <small class="text-muted"><?php echo htmlspecialchars($leave['email']); ?></small>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted">Status</p>
                        <?php 
                        $statusClass = [
                            'pending' => 'warning',
                            'approved' => 'success',
                            'rejected' => 'danger',
                            'cancelled' => 'secondary'
                        ][$leave['status']] ?? 'secondary';
                        ?>
                        <h5><span class="badge bg-<?php echo $statusClass; ?>"><?php echo ucfirst($leave['status']); ?></span></h5>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted">Leave Type</p>
                        <h6><?php echo htmlspecialchars($leave['leave_type_name']); ?></h6>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted">Number of Days</p>
                        <h6><?php echo $leave['number_of_days']; ?> days</h6>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted">Start Date</p>
                        <h6><?php echo !empty($leave['start_date']) ? date('d-M-Y', strtotime($leave['start_date'])) : 'N/A'; ?></h6>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted">End Date</p>
                        <h6><?php echo !empty($leave['end_date']) ? date('d-M-Y', strtotime($leave['end_date'])) : 'N/A'; ?></h6>
                    </div>
                </div>

                <hr>

                <div class="mb-3">
                    <p class="text-muted">Reason for Leave</p>
                    <p><?php echo nl2br(htmlspecialchars($leave['reason'])); ?></p>
                </div>

                <?php if ($leave['status'] !== 'pending'): ?>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="text-muted">Approved/Rejected By</p>
                            <h6><?php echo htmlspecialchars($leave['approved_by_name'] ?? 'System'); ?></h6>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted">Decision Date</p>
                            <h6><?php echo !empty($leave['approval_date']) ? date('d-M-Y H:i', strtotime($leave['approval_date'])) : 'N/A'; ?></h6>
                        </div>
                    </div>

                    <?php if (!empty($leave['approval_remarks'])): ?>
                        <div class="mb-3">
                            <p class="text-muted">Remarks</p>
                            <p><?php echo nl2br(htmlspecialchars($leave['approval_remarks'])); ?></p>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if ($leave['status'] === 'pending'): ?>
                    <hr>
                    <div class="card bg-light">
                        <div class="card-body">
                            <h6 class="card-title mb-3">Take Action</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <form method="POST" action="<?php echo APP_URL; ?>/leave/approve/<?php echo $leave['id']; ?>">
                                        <?php CSRF::outputToken(); ?>
                                        <div class="mb-3">
                                            <label for="remarks" class="form-label">Remarks (Optional)</label>
                                            <textarea class="form-control" id="remarks" name="remarks" rows="3"></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-success w-100">
                                            <i class="fas fa-check-circle"></i> Approve
                                        </button>
                                    </form>
                                </div>
                                <div class="col-md-6">
                                    <form method="POST" action="<?php echo APP_URL; ?>/leave/reject/<?php echo $leave['id']; ?>">
                                        <?php CSRF::outputToken(); ?>
                                        <div class="mb-3">
                                            <label for="remarks" class="form-label">Reason (Optional)</label>
                                            <textarea class="form-control" id="remarks" name="remarks" rows="3"></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-danger w-100">
                                            <i class="fas fa-times-circle"></i> Reject
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="mt-4">
                    <a href="<?php echo APP_URL; ?>/leave/index" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/layouts/footer.php'; ?>
