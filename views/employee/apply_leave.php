<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="row mt-4">
    <div class="col-md-8 offset-md-2">
        <h2 class="mb-4">
            <i class="fas fa-plus-circle"></i> Apply for Leave
        </h2>

        <div class="card">
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> Please fix the following errors:
                        <ul class="mb-0">
                            <?php foreach ($errors as $field => $messages): ?>
                                <?php foreach ($messages as $message): ?>
                                    <li><strong><?php echo htmlspecialchars($field); ?>:</strong> <?php echo htmlspecialchars($message); ?></li>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </ul>
                        <!-- DEBUG: Show POST data for troubleshooting -->
                        <hr style="margin: 10px 0; opacity: 0.3;">
                        <small style="display:block;color:#666;">
                            <strong>Debug Info:</strong><br>
                            Posted leave_type_id: <?php echo isset($_POST['leave_type_id']) ? htmlspecialchars($_POST['leave_type_id']) : 'NOT SET'; ?><br>
                            Leave Types Count: <?php echo count($leave_types ?? []); ?><br>
                            Available Types: <?php echo implode(', ', array_column($leave_types ?? [], 'name')); ?>
                        </small>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo APP_URL; ?>/employee/apply_leave">
                    <?php CSRF::outputToken(); ?>

                    <div class="mb-3">
                        <label for="leave_type_id" class="form-label">Leave Type <span class="text-danger">*</span></label>
                        <select class="form-select" id="leave_type_id" name="leave_type_id"
                                onchange="updateBalance(this.value)" required>
                            <option value="" disabled selected>-- Select Leave Type --</option>
                            <?php if (!empty($leave_types)): ?>
                                <?php foreach ($leave_types as $type): ?>
                                    <option value="<?php echo (int)$type['id']; ?>" 
                                            <?php echo (isset($form['leave_type_id']) && $form['leave_type_id'] == $type['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($type['name']); ?> (<?php echo $type['days_per_year']; ?> days/year)
                                    </option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="" disabled>No leave types available</option>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="start_date" name="start_date" 
                                       value="<?php echo $form['start_date'] ?? ''; ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="end_date" class="form-label">End Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="end_date" name="end_date" 
                                       value="<?php echo $form['end_date'] ?? ''; ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="reason" class="form-label">Reason <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="reason" name="reason" rows="4" placeholder="Please enter reason for leave" required><?php echo $form['reason'] ?? ''; ?></textarea>
                    </div>

                    <div class="mb-3 p-3 bg-light rounded">
                        <p class="mb-2"><strong>Leave Balance Summary:</strong></p>
                        <div id="balance-info">
                            <p class="text-muted">Select a leave type to see balance information</p>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?php echo APP_URL; ?>/employee/dashboard" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Submit Request
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function updateBalance(typeId) {
    if (!typeId) {
        document.getElementById('balance-info').innerHTML = '<p class="text-muted">Select a leave type to see balance information</p>';
        return;
    }
    
    const balances = <?php echo json_encode($balances ?? []); ?>;
    const balanceInfo = document.getElementById('balance-info');
    
    // Convert typeId to number for comparison
    const selectedTypeId = parseInt(typeId);
    
    // Find matching balance
    const balance = balances.find(b => parseInt(b.leave_type_id) === selectedTypeId);
    
    if (balance) {
        const available = balance.available || (balance.total_allocated - balance.used - balance.pending);
        balanceInfo.innerHTML = `
            <table class="table table-sm mb-0">
                <tr>
                    <td><strong>Total Allocated:</strong></td>
                    <td>${balance.total_allocated} days</td>
                </tr>
                <tr>
                    <td><strong>Used:</strong></td>
                    <td>${balance.used} days</td>
                </tr>
                <tr>
                    <td><strong>Pending:</strong></td>
                    <td>${balance.pending} days</td>
                </tr>
                <tr>
                    <td><strong>Available:</strong></td>
                    <td><strong>${available} days</strong></td>
                </tr>
            </table>
        `;
    } else {
        balanceInfo.innerHTML = '<p class="text-warning">Balance information not available</p>';
    }
}

// Set min date to today and update balance on load if a value is present
document.getElementById('start_date').min = new Date().toISOString().split('T')[0];
document.getElementById('end_date').min = new Date().toISOString().split('T')[0];

document.addEventListener('DOMContentLoaded', function() {
    var select = document.getElementById('leave_type_id');
    if (select && select.value) {
        // Trigger balance update for pre-selected values
        updateBalance(select.value);
    }
    
    // Also trigger on page load if there's a form submission error with a previously selected type
    setTimeout(function() {
        if (select && select.value) {
            updateBalance(select.value);
        }
    }, 100);
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
