<?php require APPROOT . '/views/partials/header.php'; ?>

<style>
    .login-container {
        flex-grow: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        margin-top: 50px;
    }

    .login-card { 
        width: 100%; 
        max-width: 450px; 
        padding: 40px; 
        border-radius: 24px; 
        background: white; 
        box-shadow: 0 20px 40px rgba(0,0,0,0.05); 
    }

    .form-control { 
        border-radius: 12px; 
        padding: 12px; 
        border: 1px solid #e0e6ed;
        background-color: #fcfdfe;
    }

    .btn-login-submit { 
        background: var(--primary-color);
        border: none;
        border-radius: 12px; 
        padding: 14px; 
        font-weight: 700; 
        width: 100%; 
        transition: 0.3s;
        color: white;
    }

    .btn-login-submit:hover {
        background: #0056b3;
        transform: translateY(-2px);
        color: white;
    }
</style>

<!-- Login Content -->
<div class="login-container">
    <div class="login-card">
        <h2 class="text-center fw-extrabold mb-2" style="color: var(--dark-blue);">Welcome Back</h2>
        <p class="text-center text-muted mb-4 small">Log in to your Asnangi account.</p>
        
        <?php flash('register_success'); ?>
        <?php flash('login_error'); ?>
        
        <form action="<?php echo URLROOT; ?>/auth/login" method="POST">
            <div class="mb-3">
                <input type="email" name="email" class="form-control <?php echo (!empty($data['email_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo isset($data['email']) ? $data['email'] : ''; ?>" placeholder="Email Address">
                <span class="invalid-feedback"><?php echo $data['email_err'] ?? ''; ?></span>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control <?php echo (!empty($data['password_err'])) ? 'is-invalid' : ''; ?>" placeholder="Password">
                <span class="invalid-feedback"><?php echo $data['password_err'] ?? ''; ?></span>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="rememberMe">
                    <label class="form-check-label small text-muted fw-bold" for="rememberMe">Remember me</label>
                </div>
                <a href="#" class="small text-primary fw-bold text-decoration-none">Forgot Password?</a>
            </div>

            <button type="submit" class="btn btn-login-submit">Login</button>
            <p class="text-center mt-3 text-muted small">Don't have an account? <a href="<?php echo URLROOT; ?>/auth/register" class="fw-bold text-primary text-decoration-none">Sign Up</a></p>
        </form>
    </div>
</div>

<?php require APPROOT . '/views/partials/footer.php'; ?>