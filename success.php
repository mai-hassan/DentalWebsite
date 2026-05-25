<?php require APPROOT . '/views/partials/header.php'; ?>

<div class="container py-5 text-center" style="margin-top: 100px;">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg" style="border-radius: 30px;">
                <div class="card-body p-5">
                    <div class="success-icon mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 80px;"></i>
                    </div>
                    <h2 class="fw-bold mb-3">Case Submitted Successfully!</h2>
                    <p class="text-muted mb-4">Your dental case has been posted. Students will be able to see it and contact you.</p>
                    <a href="<?php echo URLROOT; ?>/patient" class="btn btn-primary px-4 py-3 rounded-pill">
                        <i class="fas fa-plus me-2"></i> Add Another Case
                    </a>
                    <a href="<?php echo URLROOT; ?>/student" class="btn btn-outline-primary px-4 py-3 rounded-pill ms-2">
                        <i class="fas fa-home me-2"></i> Go to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .success-icon {
        animation: scaleUp 0.5s ease-out forwards;
    }
    @keyframes scaleUp {
        0% { transform: scale(0); opacity: 0; }
        70% { transform: scale(1.2); }
        100% { transform: scale(1); opacity: 1; }
    }
</style>

<?php require APPROOT . '/views/partials/footer.php'; ?>