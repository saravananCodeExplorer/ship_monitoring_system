<?php
include_once 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-12 text-center">
        <h1 class="display-5 fw-bold text-primary">Ship Environmental Monitoring</h1>
        <p class="lead">Real-time sensor data and management dashboard</p>
    </div>
</div>

<div class="row">
    <!-- Sensor Data Card -->
    <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0 text-primary"><i class="bi bi-cpu"></i> Live Sensor Data</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4">
                        <h2 class="fw-bold text-danger" id="temperature">--</h2>
                        <small class="text-muted text-uppercase">Temp (°C)</small>
                    </div>
                    <div class="col-4">
                        <h2 class="fw-bold text-primary" id="humidity">--</h2>
                        <small class="text-muted text-uppercase">Humidity (%)</small>
                    </div>
                    <div class="col-4">
                        <h2 class="fw-bold text-success" id="water_quality">--</h2>
                        <small class="text-muted text-uppercase">Water Qual.</small>
                    </div>
                </div>
                <div class="mt-4 text-center">
                    <button class="btn btn-outline-primary btn-sm" onclick="fetchData()">
                        <i class="bi bi-arrow-clockwise"></i> Refresh Data
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Links Card -->
    <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0 text-primary"><i class="bi bi-grid-3x3-gap"></i> Quick Management</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="php/ship_details/view_ship.php" class="btn btn-primary py-2">
                        <i class="bi bi-view-list"></i> View Ship Details
                    </a>
                    <a href="php/sensor_data/view.php" class="btn btn-outline-primary py-2">
                        <i class="bi bi-database"></i> Sensor Data History
                    </a>
                    <div class="row g-2 mt-2">
                        <div class="col-6">
                            <a href="environmental_compliance.php" class="btn btn-light w-100 py-3 border">
                                <i class="bi bi-shield-check d-block fs-4 mb-1"></i> Compliance
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="waste_management.php" class="btn btn-light w-100 py-3 border">
                                <i class="bi bi-trash3 d-block fs-4 mb-1"></i> Waste
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Training & Drills -->
    <div class="col-md-8 mb-4">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0 text-primary"><i class="bi bi-briefcase"></i> Operational Readiness</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <a href="crew_training.php" class="card card-body text-center text-decoration-none bg-light border-0 hover-lift h-100">
                            <i class="bi bi-people fs-1 text-primary mb-2"></i>
                            <h6 class="fw-bold mb-1">Crew Training</h6>
                            <small class="text-muted">Certifications & Modules</small>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="emergency_preparedness.php" class="card card-body text-center text-decoration-none bg-light border-0 hover-lift h-100">
                            <i class="bi bi-exclamation-triangle fs-1 text-warning mb-2"></i>
                            <h6 class="fw-bold mb-1">Emergency Drills</h6>
                            <small class="text-muted">Safety & Response Logs</small>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Messages Card -->
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm border-0 bg-primary text-white">
            <div class="card-body d-flex flex-column justify-content-center text-center">
                <i class="bi bi-envelope-paper fs-1 mb-3"></i>
                <h4 class="fw-bold">Inbound Messages</h4>
                <p class="small opacity-75">Check recent inquiries from the public contact form.</p>
                <a href="view_messages.php" class="btn btn-light rounded-pill mt-3 fw-bold text-primary">View Messages</a>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-lift:hover {
        transform: translateY(-5px);
        transition: transform 0.3s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1) !important;
    }
</style>

<div class="row">
    <!-- Chart Card -->
    <div class="col-12 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 text-primary"><i class="bi bi-graph-up"></i> Environmental Trends</h5>
                <span class="badge bg-primary">Last 5 Readings</span>
            </div>
            <div class="card-body">
                <div style="height: 300px; width: 100%;">
                    <canvas id="chart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="js/script.js"></script>

<?php
include_once 'includes/footer.php';
?>
