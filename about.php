<?php require APPROOT . '/views/partials/header.php'; ?>

<style>
    .about-hero {
        background: linear-gradient(135deg, #0a2540 0%, #007bff 100%);
        color: white;
        padding: 80px 0;
        text-align: center;
        border-radius: 0 0 50px 50px;
        margin-bottom: 60px;
    }
    .about-hero h1 {
        font-size: 3rem;
        font-weight: 800;
    }
    .mission-card {
        background: white;
        border-radius: 24px;
        padding: 40px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        height: 100%;
        transition: transform 0.3s;
    }
    .mission-card:hover {
        transform: translateY(-10px);
    }
    .mission-icon {
        width: 70px;
        height: 70px;
        background: #e7f1ff;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: #007bff;
        font-size: 2rem;
    }
    .team-member {
        text-align: center;
        margin-bottom: 30px;
    }
    .team-avatar {
        width: 150px;
        height: 150px;
        background: #e7f1ff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 3rem;
        color: #007bff;
    }
    .value-card {
        background: #f8f9fa;
        border-radius: 16px;
        padding: 20px;
        text-align: center;
        height: 100%;
    }
</style>

<!-- Hero Section -->
<div class="about-hero">
    <div class="container">
        <h1>About Asnangi</h1>
        <p class="lead mt-3">Bridging the gap between dental students and patients</p>
    </div>
</div>

<div class="container mb-5">
    <!-- Our Mission -->
    <div class="row mb-5">
        <div class="col-lg-8 mx-auto text-center">
            <h2 class="fw-bold mb-4">Our Mission</h2>
            <p class="lead text-muted">
                Asnangi is a specialized digital ecosystem that connects dental students with clinical cases 
                and facilitates the exchange of dental tools, making dental education more practical and 
                accessible healthcare for all.
            </p>
        </div>
    </div>

    <!-- What We Do -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="mission-card">
                <div class="mission-icon">
                    <i class="fas fa-user-md"></i>
                </div>
                <h4 class="fw-bold mb-3">Patient Matching</h4>
                <p class="text-muted">Connect dental students with patients seeking affordable dental care based on specific clinical requirements.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mission-card">
                <div class="mission-icon">
                    <i class="fas fa-tools"></i>
                </div>
                <h4 class="fw-bold mb-3">Tools Marketplace</h4>
                <p class="text-muted">Buy, sell, or exchange dental instruments among students at affordable prices.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mission-card">
                <div class="mission-icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <h4 class="fw-bold mb-3">Clinical Training</h4>
                <p class="text-muted">Enhance practical experience for dental students through real patient cases.</p>
            </div>
        </div>
    </div>

    <!-- Our Values -->
    <div class="row mb-5">
        <div class="col-12 text-center mb-4">
            <h2 class="fw-bold">Our Values</h2>
        </div>
        <div class="col-md-3 col-6">
            <div class="value-card">
                <i class="fas fa-heart fa-2x text-primary mb-3"></i>
                <h6 class="fw-bold">Compassion</h6>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="value-card">
                <i class="fas fa-handshake fa-2x text-primary mb-3"></i>
                <h6 class="fw-bold">Collaboration</h6>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="value-card">
                <i class="fas fa-star fa-2x text-primary mb-3"></i>
                <h6 class="fw-bold">Excellence</h6>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="value-card">
                <i class="fas fa-shield-alt fa-2x text-primary mb-3"></i>
                <h6 class="fw-bold">Integrity</h6>
            </div>
        </div>
    </div>

    <!-- Team Section -->
    <div class="row mb-5">
        <div class="col-12 text-center mb-4">
            <h2 class="fw-bold">Meet the Team</h2>
            <p class="text-muted">The dedicated team behind Asnangi</p>
        </div>
        <div class="col-md-2 col-6">
            <div class="team-member">
                <div class="team-avatar">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h6 class="fw-bold mb-0">Manar Abdelaty</h6>
                <small class="text-muted">Developer</small>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="team-member">
                <div class="team-avatar">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h6 class="fw-bold mb-0">Yasmin El Zanaty</h6>
                <small class="text-muted">Developer</small>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="team-member">
                <div class="team-avatar">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h6 class="fw-bold mb-0">Mai Hassan</h6>
                <small class="text-muted">Developer</small>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="team-member">
                <div class="team-avatar">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h6 class="fw-bold mb-0">Amira Mohamed</h6>
                <small class="text-muted">Developer</small>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="team-member">
                <div class="team-avatar">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h6 class="fw-bold mb-0">Zainap Shaapan</h6>
                <small class="text-muted">Developer</small>
            </div>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="row bg-primary text-white rounded-4 p-5 text-center">
        <div class="col-md-3 col-6 mb-3">
            <h2 class="fw-bold">500+</h2>
            <p>Students</p>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <h2 class="fw-bold">200+</h2>
            <p>Cases Daily</p>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <h2 class="fw-bold">1k+</h2>
            <p>Tools Exchanged</p>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <h2 class="fw-bold">100%</h2>
            <p>Free Service</p>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/partials/footer.php'; ?>