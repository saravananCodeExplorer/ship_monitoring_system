<?php include 'includes/public_header.php'; ?>

<header class="py-5 bg-info text-white text-center" style="background: linear-gradient(rgba(0, 210, 255, 0.7), rgba(0, 210, 255, 0.7)), url('images/services-bg.jpg') center/cover;">
    <div class="container py-5">
        <h1 class="display-4 fw-bold">Maritime Services</h1>
        <p class="lead">Advanced solutions tailored for modern shipping fleet management.</p>
    </div>
</header>

<div class="container py-5">
    <div class="row g-4 justify-content-center">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                <img src="images/ser1.jpg" class="card-img-top" alt="Tracking" style="height: 200px; object-fit: cover;">
                <div class="card-body p-4">
                    <div class="fs-1 text-primary mb-3"><i class="bi bi-broadcast"></i></div>
                    <h4 class="fw-bold">Real-time Tracking</h4>
                    <p class="text-muted">Global vessel monitoring using AIS and satellite data. Know exactly where your assets are, 24/7.</p>
                    <ul class="list-unstyled text-muted small">
                        <li><i class="bi bi-check2 text-info"></i> Geofencing Alerts</li>
                        <li><i class="bi bi-check2 text-info"></i> ETA Predictions</li>
                        <li><i class="bi bi-check2 text-info"></i> Route Optimization</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                <img src="images/ser2.jpg" class="card-img-top" alt="Emergency" style="height: 200px; object-fit: cover;">
                <div class="card-body p-4">
                    <div class="fs-1 text-danger mb-3"><i class="bi bi-bell-fill"></i></div>
                    <h4 class="fw-bold">Emergency Response</h4>
                    <p class="text-muted">Instant alert system for spills, fires, or mechanical failures. Rapid coordination with rescue centers.</p>
                    <ul class="list-unstyled text-muted small">
                        <li><i class="bi bi-check2 text-info"></i> SOS Integration</li>
                        <li><i class="bi bi-check2 text-info"></i> Spill Containment Logs</li>
                        <li><i class="bi bi-check2 text-info"></i> Crisis Management Tools</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                <img src="images/ser3.jpg" class="card-img-top" alt="Analytics" style="height: 200px; object-fit: cover;">
                <div class="card-body p-4">
                    <div class="fs-1 text-success mb-3"><i class="bi bi-bar-chart-line-fill"></i></div>
                    <h4 class="fw-bold">Data Analytics</h4>
                    <p class="text-muted">Deep insights into fuel consumption, environmental impact, and operational performance.</p>
                    <ul class="list-unstyled text-muted small">
                        <li><i class="bi bi-check2 text-info"></i> Emission Reporting</li>
                        <li><i class="bi bi-check2 text-info"></i> Compliance Audits</li>
                        <li><i class="bi bi-check2 text-info"></i> Performance Benchmarking</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5 p-5 bg-light rounded-4 text-center">
        <h3 class="fw-bold">Need a Custom Solution?</h3>
        <p class="text-muted mb-4">Our engineers can build bespoke modules for specialized maritime operations.</p>
        <a href="contacts.php" class="btn btn-primary btn-lg px-5 rounded-pill">Contact Sales</a>
    </div>
</div>

<?php include 'includes/public_footer.php'; ?>
