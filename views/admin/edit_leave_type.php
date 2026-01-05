<?php include dirname(__DIR__) . '/layouts/header.php'; ?>

<div class="row mt-4">
    <div class="col-md-8 offset-md-2">
        <h2 class="mb-4">
            <i class="fas fa-edit"></i> Edit Leave Type
        </h2>

        <div class="card">
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> Please fix the following errors:
                        <ul class="mb-0">
                            <?php foreach ($errors as $field => $messages): ?>
                                <?php foreach ($messages as $message): ?>
                                    <li><?php echo $message; ?></li>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo APP_URL; ?>/admin/edit_leave_type/<?php echo $leave_type['id']; ?>">
                    <?php CSRF::outputToken(); ?>

                    <div class="mb-3">
                        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($leave_type['name']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="code" class="form-label">Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="code" name="code" maxlength="20" value="<?php echo htmlspecialchars($leave_type['code']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($leave_type['description']); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="days_per_year" class="form-label">Days Per Year <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="days_per_year" name="days_per_year" min="0" value="<?php echo $leave_type['days_per_year']; ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="color" class="form-label">Color</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" id="color" name="color" value="<?php echo $leave_type['color']; ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_paid" name="is_paid" <?php echo $leave_type['is_paid'] ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="is_paid">
                                Is Paid Leave
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="requires_approval" name="requires_approval" <?php echo $leave_type['requires_approval'] ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="requires_approval">
                                Requires Approval
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="can_carry_forward" name="can_carry_forward" <?php echo $leave_type['can_carry_forward'] ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="can_carry_forward">
                                Can Carry Forward
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="max_carry_forward" class="form-label">Max Carry Forward Days</label>
                        <input type="number" class="form-control" id="max_carry_forward" name="max_carry_forward" min="0" value="<?php echo $leave_type['max_carry_forward']; ?>">
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="active" <?php echo $leave_type['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $leave_type['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo APP_URL; ?>/admin/leave_types" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Leave Type
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/layouts/footer.php'; ?>
