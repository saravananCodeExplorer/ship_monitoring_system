<?php include 'includes/public_header.php'; ?>

<style>
    .hero-section {
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('images/loginbg.jpg');
        background-size: cover;
        background-position: center;
        min-height: 100vh;
        display: flex;
        align-items: center;
        color: #fff;
    }
    .login-card {
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255,255,255,0.2);
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 25px 50px rgba(0,0,0,0.3);
    }
    .login-card h2 {
        font-weight: 700;
        margin-bottom: 30px;
        color: #fff;
    }
    .form-control {
        background: rgba(255,255,255,0.9);
        border: none;
        padding: 12px 20px;
        border-radius: 10px;
        margin-bottom: 20px;
    }
    .btn-submit {
        background: var(--accent-cyan);
        border: none;
        padding: 12px;
        font-weight: 700;
        color: #fff;
        border-radius: 10px;
        transition: all 0.3s;
    }
    .btn-submit:hover {
        background: #fff;
        color: var(--primary-blue);
        transform: scale(1.02);
    }
    .feature-icon {
        width: 60px;
        height: 60px;
        background: var(--accent-cyan);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        font-size: 24px;
        margin-bottom: 20px;
    }
</style>

<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 mb-5 mb-lg-0">
                <h1 class="display-3 fw-bold mb-4">Navigating the Future of <span class="text-info">Maritime Logistics</span></h1>
                <p class="lead mb-5 fs-4">Precision tracking, environmental stewardship, and real-time intelligence for the global shipping fleet.</p>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="feature-icon"><i class="bi bi-geo-alt"></i></div>
                        <h5>Real-time Tracking</h5>
                        <p class="text-white-50">Global satellite monitoring for every vessel in your fleet.</p>
                    </div>
                    <div class="col-md-6">
                        <div class="feature-icon"><i class="bi bi-shield-check"></i></div>
                        <h5>Compliance First</h5>
                        <p class="text-white-50">Ensuring MARPOL and local environmental standards are met.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-5" id="login">
                <div class="login-card">
                    <h2 class="text-center">Login</h2>
                    <form action="php/login.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label text-white-50 small">USERNAME</label>
                            <input type="text" name="username" class="form-control" placeholder="Enter username" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-white-50 small">PASSWORD</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="btn btn-submit w-100">SIGN IN <i class="bi bi-arrow-right"></i></button>
                    </form>
                    <p class="text-center mt-4 mb-0 small text-white-50">Authorized Personnel Only</p>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="py-5 bg-white">
    <div class="container py-5 text-center">
        <h2 class="fw-bold mb-5">Trusted by Global Maritime Leaders</h2>
        <div class="row g-4 justify-content-center">
            <div class="col-md-3">
                <div class="p-4 border rounded-3 h-100">
                    <h4 class="fw-bold text-primary">500+</h4>
                    <p class="text-muted mb-0">Vessels Tracked</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 border rounded-3 h-100">
                    <h4 class="fw-bold text-primary">99.9%</h4>
                    <p class="text-muted mb-0">System Uptime</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 border rounded-3 h-100">
                    <h4 class="fw-bold text-primary">24/7</h4>
                    <p class="text-muted mb-0">Support Center</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/public_footer.php'; ?>
