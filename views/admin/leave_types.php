<?php include dirname(__DIR__) . '/layouts/header.php'; ?>

<?php $csrfToken = CSRF::getToken(); ?>

<div class="row mt-4">
    <div class="col-md-12">
        <h2 class="mb-4">
            <i class="fas fa-list"></i> Leave Types
        </h2>

        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="mb-0">All Leave Types</h5>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?php echo APP_URL; ?>/admin/add_leave_type" class="btn btn-sm btn-success">
                            <i class="fas fa-plus"></i> Add Leave Type
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <?php if (!empty($leave_types)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Code</th>
                                    <th>Days/Year</th>
                                    <th>Type</th>
                                    <th>Requires Approval</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($leave_types as $type): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($type['name']); ?></strong>
                                            <div style="color: <?php echo $type['color']; ?>;">
                                                <i class="fas fa-square"></i> <?php echo $type['color']; ?>
                                            </div>
                                        </td>
                                        <td><?php echo $type['code']; ?></td>
                                        <td><?php echo $type['days_per_year']; ?></td>
                                        <td>
                                            <?php echo $type['is_paid'] ? '<span class="badge bg-success">Paid</span>' : '<span class="badge bg-danger">Unpaid</span>'; ?>
                                        </td>
                                        <td>
                                            <?php echo $type['requires_approval'] ? '<i class="fas fa-check text-success"></i>' : '<i class="fas fa-times text-danger"></i>'; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php echo $type['status'] === 'active' ? 'success' : 'danger'; ?>">
                                                <?php echo ucfirst($type['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="<?php echo APP_URL; ?>/admin/edit_leave_type/<?php echo $type['id']; ?>" 
                                               class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="<?php echo APP_URL; ?>/admin/delete_leave_type/<?php echo $type['id']; ?>" 
                                                  method="POST" class="d-inline"
                                                  onsubmit="return confirm('Delete this leave type? This will mark it inactive.');">
                                                <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> No leave types found.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/layouts/footer.php'; ?>
