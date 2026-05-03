<?php
include_once 'includes/header.php';
include_once 'php/db_connect.php';

// Fetch summary counts
$compliance_count = $conn->query("SELECT COUNT(*) as count FROM environmental_compliance WHERE compliance_status = 'Compliant'")->fetch_assoc()['count'];
$non_compliance_count = $conn->query("SELECT COUNT(*) as count FROM environmental_compliance WHERE compliance_status = 'Non-Compliant'")->fetch_assoc()['count'];
$waste_total = $conn->query("SELECT COUNT(*) as count FROM waste_management")->fetch_assoc()['count'];
$training_active = $conn->query("SELECT COUNT(*) as count FROM crew_training WHERE certificate_status = 'Active'")->fetch_assoc()['count'];
$drills_count = $conn->query("SELECT COUNT(*) as count FROM emergency_preparedness WHERE status = 'Successful'")->fetch_assoc()['count'];
$ships_count = $conn->query("SELECT COUNT(*) as count FROM ship_details WHERE active_status = 'Active'")->fetch_assoc()['count'];
?>

<div class="row mb-4">
    <div class="col">
        <h2 class="text-primary fw-bold"><i class="bi bi-file-earmark-bar-graph"></i> System Reports</h2>
        <p class="text-muted">High-level summary of environmental management and operational status</p>
    </div>
</div>

<div class="row g-4">
    <!-- Compliance Summary -->
    <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0 border-start border-success border-4">
            <div class="card-body">
                <h6 class="text-muted text-uppercase small fw-bold">Compliance Status</h6>
                <h3 class="fw-bold text-success"><?php echo $compliance_count; ?> <small class="fs-6 text-muted">Compliant</small></h3>
                <p class="mb-0 text-danger small"><i class="bi bi-exclamation-circle"></i> <?php echo $non_compliance_count; ?> Non-Compliant</p>
            </div>
        </div>
    </div>

    <!-- Waste Logs -->
    <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0 border-start border-primary border-4">
            <div class="card-body">
                <h6 class="text-muted text-uppercase small fw-bold">Total Waste Logs</h6>
                <h3 class="fw-bold text-primary"><?php echo $waste_total; ?> <small class="fs-6 text-muted">Entries</small></h3>
                <p class="mb-0 text-muted small"><i class="bi bi-calendar-check"></i> Across all categories</p>
            </div>
        </div>
    </div>

    <!-- Crew Training -->
    <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0 border-start border-info border-4">
            <div class="card-body">
                <h6 class="text-muted text-uppercase small fw-bold">Active Certifications</h6>
                <h3 class="fw-bold text-info"><?php echo $training_active; ?> <small class="fs-6 text-muted">Valid</small></h3>
                <p class="mb-0 text-muted small"><i class="bi bi-person-check"></i> Trained Personnel</p>
            </div>
        </div>
    </div>

    <!-- Emergency Drills -->
    <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0 border-start border-warning border-4">
            <div class="card-body">
                <h6 class="text-muted text-uppercase small fw-bold">Successful Drills</h6>
                <h3 class="fw-bold text-warning"><?php echo $drills_count; ?> <small class="fs-6 text-muted">Completed</small></h3>
                <p class="mb-0 text-muted small"><i class="bi bi-lightning-charge"></i> Preparedness Index</p>
            </div>
        </div>
    </div>

    <!-- Active Ships -->
    <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0 border-start border-dark border-4">
            <div class="card-body">
                <h6 class="text-muted text-uppercase small fw-bold">Active Fleet</h6>
                <h3 class="fw-bold text-dark"><?php echo $ships_count; ?> <small class="fs-6 text-muted">Ships</small></h3>
                <p class="mb-0 text-muted small"><i class="bi bi-ship"></i> Under Monitoring</p>
            </div>
        </div>
    </div>
</div>

<div class="mt-5 text-center">
    <button class="btn btn-outline-dark" onclick="window.print()">
        <i class="bi bi-printer"></i> Print Summary Report
    </button>
</div>

<?php include_once 'includes/footer.php'; ?>
