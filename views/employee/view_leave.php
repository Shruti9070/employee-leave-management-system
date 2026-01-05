<?php include __DIR__ . '/../layouts/header.php'; ?>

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
                        <p><strong>Leave Type:</strong></p>
                        <h5><?php echo $leave['leave_type_name']; ?></h5>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Status:</strong></p>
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
                        <p class="text-muted">Start Date</p>
                        <h6><?php echo !empty($leave['start_date']) ? date('d-M-Y', strtotime($leave['start_date'])) : 'N/A'; ?></h6>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted">End Date</p>
                        <h6><?php echo !empty($leave['end_date']) ? date('d-M-Y', strtotime($leave['end_date'])) : 'N/A'; ?></h6>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted">Number of Days</p>
                        <h6><?php echo $leave['number_of_days']; ?></h6>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted">Application Date</p>
                        <h6><?php echo !empty($leave['created_at']) ? date('d-M-Y H:i', strtotime($leave['created_at'])) : 'N/A'; ?></h6>
                    </div>
                </div>

                <hr>

                <div class="mb-3">
                    <p class="text-muted">Reason</p>
                    <p><?php echo nl2br(htmlspecialchars($leave['reason'])); ?></p>
                </div>

                <?php if ($leave['status'] !== 'pending'): ?>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="text-muted">Approved/Rejected By</p>
                            <h6><?php echo $leave['approved_by_name'] ?? 'N/A'; ?></h6>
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

                <div class="d-flex justify-content-between mt-4">
                    <a href="<?php echo APP_URL; ?>/employee/leave_history" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                    <?php if ($leave['status'] === 'pending'): ?>
                        <form method="POST" action="<?php echo APP_URL; ?>/employee/cancel_leave/<?php echo $leave['id']; ?>" style="display: inline;" onsubmit="return confirm('Are you sure you want to cancel this leave request?');">
                            <?php CSRF::outputToken(); ?>
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Cancel Request
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
