<?php
include_once '../../includes/header.php';
include_once '../db_connect.php';

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM environmental_compliance WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    header("Location: ../../environmental_compliance.php");
    exit();
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0 text-primary fw-bold"><i class="bi bi-pencil-square"></i> Edit Regulation</h5>
            </div>
            <div class="card-body p-4">
                <form action="update.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Regulation Name</label>
                        <input type="text" name="regulation_name" class="form-control" value="<?php echo htmlspecialchars($row['regulation_name']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Compliance Status</label>
                        <select name="compliance_status" class="form-select">
                            <option value="Compliant" <?php echo $row['compliance_status'] == 'Compliant' ? 'selected' : ''; ?>>Compliant</option>
                            <option value="Non-Compliant" <?php echo $row['compliance_status'] == 'Non-Compliant' ? 'selected' : ''; ?>>Non-Compliant</option>
                            <option value="Pending" <?php echo $row['compliance_status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Last Inspection</label>
                                <input type="date" name="last_inspection" class="form-control" value="<?php echo $row['last_inspection']; ?>">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Next Due Date</label>
                                <input type="date" name="next_due_date" class="form-control" value="<?php echo $row['next_due_date']; ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Remarks</label>
                        <textarea name="remarks" class="form-control" rows="3"><?php echo htmlspecialchars($row['remarks']); ?></textarea>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="../../environmental_compliance.php" class="btn btn-light px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Update Regulation</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once '../../includes/footer.php'; ?>
