<?php require APPROOT . '/views/partials/header.php'; ?>

<style>
    .profile-container {
        max-width: 800px;
        margin: 40px auto;
    }
    .profile-card {
        background: white;
        border-radius: 24px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }
    .profile-header {
        text-align: center;
        margin-bottom: 30px;
    }
    .profile-avatar {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #007bff, #00d2ff);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 3rem;
        color: white;
    }
    .form-label {
        font-weight: 600;
        margin-bottom: 8px;
    }
    .form-control, .form-select {
        border-radius: 12px;
        padding: 12px 15px;
        border: 1px solid #e0e6ed;
        margin-bottom: 20px;
    }
    .form-control:focus, .form-select:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
    }
    .btn-save {
        background: #007bff;
        color: white;
        border: none;
        border-radius: 12px;
        padding: 14px;
        font-weight: 600;
        width: 100%;
        transition: 0.3s;
    }
    .btn-save:hover {
        background: #0056b3;
        transform: translateY(-2px);
    }
    .btn-danger {
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 12px;
        padding: 14px;
        font-weight: 600;
        width: 100%;
    }
    .alert-success {
        background: #d4edda;
        color: #155724;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 20px;
    }
    .alert-danger {
        background: #f8d7da;
        color: #721c24;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 20px;
    }
    hr {
        margin: 30px 0;
    }
</style>

<div class="container profile-container">
    <div class="profile-card">
        <div class="profile-header">
            <div class="profile-avatar">
                <i class="fas fa-user-circle"></i>
            </div>
            <h2 class="fw-bold mb-1">Profile Settings</h2>
            <p class="text-muted">Update your personal information</p>
        </div>

        <?php flash('profile_success'); ?>
        <?php flash('profile_error'); ?>

        <form action="<?php echo URLROOT; ?>/student/updateProfile" method="POST">
            <div class="row">
                <div class="col-md-12">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control" value="<?php echo $data['full_name'] ?? ''; ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $data['email'] ?? ''; ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" name="phone_number" class="form-control" value="<?php echo $data['phone_number'] ?? ''; ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Academic Year</label>
                    <select name="academic_year" class="form-select">
                        <option value="3rd Year" <?php echo ($data['academic_year'] ?? '') == '3rd Year' ? 'selected' : ''; ?>>3rd Year</option>
                        <option value="4th Year" <?php echo ($data['academic_year'] ?? '') == '4th Year' ? 'selected' : ''; ?>>4th Year</option>
                        <option value="5th Year" <?php echo ($data['academic_year'] ?? '') == '5th Year' ? 'selected' : ''; ?>>5th Year</option>
                        <option value="Intern" <?php echo ($data['academic_year'] ?? '') == 'Intern' ? 'selected' : ''; ?>>Intern</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <label class="form-label">University</label>
                    <select name="university" class="form-select">
                        <option value="Cairo University" <?php echo ($data['university'] ?? '') == 'Cairo University' ? 'selected' : ''; ?>>Cairo University</option>
                        <option value="Ain Shams University" <?php echo ($data['university'] ?? '') == 'Ain Shams University' ? 'selected' : ''; ?>>Ain Shams University</option>
                        <option value="Mansoura University" <?php echo ($data['university'] ?? '') == 'Mansoura University' ? 'selected' : ''; ?>>Mansoura University</option>
                        <option value="Alexandria University" <?php echo ($data['university'] ?? '') == 'Alexandria University' ? 'selected' : ''; ?>>Alexandria University</option>
                    </select>
                </div>
            </div>

            <hr>

            <h5 class="fw-bold mb-3">Change Password</h5>
            <div class="row">
                <div class="col-md-12">
                    <label class="form-label">Current Password</label>
                    <input type="password" name="current_password" class="form-control" placeholder="Leave blank to keep current password">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">New Password</label>
                    <input type="password" name="new_password" class="form-control" placeholder="Min 6 characters">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Confirm new password">
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-6">
                    <button type="submit" class="btn-save">
                        <i class="fas fa-save me-2"></i> Save Changes
                    </button>
                </div>
                <div class="col-md-6">
                    <a href="<?php echo URLROOT; ?>/student" class="btn btn-outline-secondary w-100 py-3 rounded-3 text-decoration-none text-center d-block">
                        <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<?php require APPROOT . '/views/partials/footer.php'; ?>