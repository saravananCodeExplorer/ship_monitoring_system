<?php
include_once '../../includes/header.php';
include_once '../db_connect.php';

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM crew_training WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    header("Location: ../../crew_training.php");
    exit();
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0 text-primary fw-bold"><i class="bi bi-pencil-square"></i> Edit Training Record</h5>
            </div>
            <div class="card-body p-4">
                <form action="update.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Crew Name</label>
                        <input type="text" name="crew_name" class="form-control" value="<?php echo htmlspecialchars($row['crew_name']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Training Module</label>
                        <select name="training_module" class="form-select" required>
                            <?php 
                            $modules = ['Environmental Awareness', 'MARPOL Compliance', 'Oil Spill Response', 'Waste Segregation', 'Ballast Water Management'];
                            foreach($modules as $mod): ?>
                                <option value="<?php echo $mod; ?>" <?php echo $row['training_module'] == $mod ? 'selected' : ''; ?>><?php echo $mod; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Completion Date</label>
                                <input type="date" name="completion_date" class="form-control" value="<?php echo $row['completion_date']; ?>" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Expiry Date</label>
                                <input type="date" name="expiry_date" class="form-control" value="<?php echo $row['expiry_date']; ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Certificate Status</label>
                        <select name="certificate_status" class="form-select">
                            <option value="Active" <?php echo $row['certificate_status'] == 'Active' ? 'selected' : ''; ?>>Active</option>
                            <option value="Pending" <?php echo $row['certificate_status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="Expired" <?php echo $row['certificate_status'] == 'Expired' ? 'selected' : ''; ?>>Expired</option>
                        </select>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="../../crew_training.php" class="btn btn-light px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Update Record</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once '../../includes/footer.php'; ?>
