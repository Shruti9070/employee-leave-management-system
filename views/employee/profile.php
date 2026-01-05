<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="row mt-4">
    <div class="col-md-8 offset-md-2">
        <h2 class="mb-4">
            <i class="fas fa-user"></i> My Profile
        </h2>

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <div class="mb-3">
                            <i class="fas fa-user-circle" style="font-size: 80px; color: #667eea;"></i>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <form method="POST" action="<?php echo APP_URL; ?>/employee/update_profile">
                            <?php CSRF::outputToken(); ?>

                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="department" class="form-label">Department</label>
                                        <input type="text" class="form-control" id="department" name="department" value="<?php echo htmlspecialchars($user['department'] ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="position" class="form-label">Position</label>
                                        <input type="text" class="form-control" id="position" name="position" value="<?php echo htmlspecialchars($user['position'] ?? ''); ?>">
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="mb-3">
                                <label class="form-label text-muted">Employee Information</label>
                                <p>
                                    <strong>Employee ID:</strong> <?php echo $user['employee_id']; ?><br>
                                    <strong>Role:</strong> <?php echo ucfirst($user['role']); ?><br>
                                    <strong>Status:</strong> <span class="badge bg-success"><?php echo ucfirst($user['status']); ?></span><br>
                                    <strong>Joining Date:</strong> <?php echo !empty($user['joining_date']) ? date('d-M-Y', strtotime($user['joining_date'])) : 'Not set'; ?>
                                </p>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="<?php echo APP_URL; ?>/employee/dashboard" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Back
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Profile
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">
                    <i class="fas fa-lock"></i> Security
                </h5>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    Want to change your password? <a href="<?php echo APP_URL; ?>/auth/change_password">Click here</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
