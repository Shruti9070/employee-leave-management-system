<?php include dirname(__DIR__) . '/layouts/header.php'; ?>

<div class="row mt-4">
    <div class="col-md-12">
        <h2 class="mb-4">
            <i class="fas fa-chart-bar"></i> Leave Balance Reports
        </h2>

        <div class="card mb-4">
            <div class="card-header">
                <form method="GET" class="d-flex gap-2">
                    <select name="year" class="form-select" style="max-width: 150px;" onchange="this.form.submit()">
                        <?php foreach ($years as $y): ?>
                            <option value="<?php echo $y; ?>" <?php echo $year == $y ? 'selected' : ''; ?>>
                                <?php echo $y; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
        </div>

        <?php if (!empty($report)): ?>
            <?php foreach ($report as $employeeId => $employeeData): ?>
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <?php echo htmlspecialchars($employeeData['employee_name']); ?>
                            <small class="text-white-50">
                                (ID: <?php echo $employeeData['employee_id']; ?>) - <?php echo $employeeData['department']; ?>
                            </small>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-striped">
                                <thead class="table-light">
                                    <tr>
                                        <th>Leave Type</th>
                                        <th>Allocated</th>
                                        <th>Used</th>
                                        <th>Pending</th>
                                        <th>Available</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($employeeData['leaves'] as $leave): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($leave['leave_type_name']); ?></strong></td>
                                            <td><?php echo $leave['total_allocated']; ?></td>
                                            <td>
                                                <span class="badge bg-danger"><?php echo $leave['used']; ?></span>
                                            </td>
                                            <td>
                                                <span class="badge bg-warning"><?php echo $leave['pending']; ?></span>
                                            </td>
                                            <td>
                                                <span class="badge bg-success"><?php echo $leave['available']; ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> No balance data available.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include dirname(__DIR__) . '/layouts/footer.php'; ?>
