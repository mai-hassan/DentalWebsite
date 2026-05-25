<?php require APPROOT . '/views/partials/header.php'; ?>

<style>
    .register-container {
        flex-grow: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        margin-top: 50px;
    }

    .register-card { 
        width: 100%; 
        max-width: 500px; 
        padding: 40px; 
        border-radius: 24px; 
        background: white; 
        box-shadow: 0 20px 40px rgba(0,0,0,0.05); 
    }

    .form-control, .form-select { 
        border-radius: 12px; 
        padding: 12px; 
        border: 1px solid #e0e6ed;
        background-color: #fcfdfe;
    }

    .btn-register { 
        background: var(--primary-color);
        border: none;
        border-radius: 12px; 
        padding: 14px; 
        font-weight: 700; 
        width: 100%; 
        transition: 0.3s;
    }

    .btn-register:hover {
        background: #0056b3;
        transform: translateY(-2px);
        color: white;
    }
    
    .error-text {
        color: red;
        font-size: 0.8rem;
        margin-top: 5px;
    }
</style>

<!-- Register Content -->
<div class="register-container">
    <div class="register-card">
        <h2 class="text-center fw-extrabold mb-2" style="color: var(--dark-blue);">Create Account</h2>
        <p class="text-center text-muted mb-4 small">Join Asnangi and start your journey today.</p>
        
        <?php flash('register_success'); ?>
        
        <form action="<?php echo URLROOT; ?>/auth/register" method="POST">
            <!-- User Type Selection -->
            <div class="mb-4">
                <label class="form-label fw-bold small text-uppercase">I am a:</label>
                <div class="d-flex gap-2">
                    <input type="radio" class="btn-check" name="user_type" value="student" id="student" checked onchange="toggleFields()">
                    <label class="btn btn-outline-primary flex-grow-1" for="student" style="border-radius: 10px; font-weight: 600;">Dental Student</label>
                    
                    <input type="radio" class="btn-check" name="user_type" value="patient" id="patient" onchange="toggleFields()">
                    <label class="btn btn-outline-primary flex-grow-1" for="patient" style="border-radius: 10px; font-weight: 600;">Patient</label>
                </div>
            </div>

            <!-- Basic Info -->
            <div class="mb-3">
                <input type="text" name="full_name" class="form-control <?php echo (!empty($data['full_name_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo isset($data['full_name']) ? $data['full_name'] : ''; ?>" placeholder="Full Name" required>
                <span class="invalid-feedback"><?php echo $data['full_name_err'] ?? ''; ?></span>
            </div>
            <div class="mb-3">
                <input type="email" name="email" class="form-control <?php echo (!empty($data['email_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo isset($data['email']) ? $data['email'] : ''; ?>" placeholder="Email Address" required>
                <span class="invalid-feedback"><?php echo $data['email_err'] ?? ''; ?></span>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control <?php echo (!empty($data['password_err'])) ? 'is-invalid' : ''; ?>" placeholder="Password (min 6 characters)" required>
                <span class="invalid-feedback"><?php echo $data['password_err'] ?? ''; ?></span>
            </div>

            <!-- Student Fields -->
            <div id="studentFields">
                <div class="row g-2 mb-4">
                    <div class="col-md-6">
                        <select name="university" class="form-select">
                            <option value="">Select University</option>
                            <option value="Cairo University">Cairo University</option>
                            <option value="Ain Shams University">Ain Shams University</option>
                            <option value="Mansoura University">Mansoura University</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <select name="academic_year" class="form-select">
                            <option value="">Select Academic Year</option>
                            <option value="3rd Year">3rd Year</option>
                            <option value="4th Year">4th Year</option>
                            <option value="5th Year / Intern">5th Year / Intern</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Patient Fields -->
            <div id="patientFields" style="display: none;">
                <div class="mb-4">
                    <input type="tel" name="phone_number" class="form-control" placeholder="Phone Number (WhatsApp)">
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-register">Get Started</button>
            <p class="text-center mt-3 text-muted small">Already have an account? <a href="<?php echo URLROOT; ?>/auth/login" class="fw-bold text-primary text-decoration-none">Login</a></p>
        </form>
    </div>
</div>

<script>
    function toggleFields() {
        const isStudent = document.getElementById('student').checked;
        const studentSection = document.getElementById('studentFields');
        const patientSection = document.getElementById('patientFields');

        if (isStudent) {
            studentSection.style.display = 'block';
            patientSection.style.display = 'none';
        } else {
            studentSection.style.display = 'none';
            patientSection.style.display = 'block';
        }
    }
</script>

<?php require APPROOT . '/views/partials/footer.php'; ?>