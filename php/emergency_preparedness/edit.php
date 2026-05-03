<?php
include_once '../../includes/header.php';
include_once '../db_connect.php';

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM emergency_preparedness WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    header("Location: ../../emergency_preparedness.php");
    exit();
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0 text-primary fw-bold"><i class="bi bi-pencil-square"></i> Edit Drill Record</h5>
            </div>
            <div class="card-body p-4">
                <form action="update.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Drill Type</label>
                        <select name="drill_type" class="form-select" required>
                            <?php 
                            $drills = ['Fire Drill', 'Oil Spill Response Drill', 'Abandon Ship Drill', 'Man Overboard Drill', 'Chemical Leak Response'];
                            foreach($drills as $drill): ?>
                                <option value="<?php echo $drill; ?>" <?php echo $row['drill_type'] == $drill ? 'selected' : ''; ?>><?php echo $drill; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Participants Count</label>
                        <input type="number" name="participants_count" class="form-control" value="<?php echo $row['participants_count']; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Status</label>
                        <select name="status" class="form-select">
                            <option value="Successful" <?php echo $row['status'] == 'Successful' ? 'selected' : ''; ?>>Successful</option>
                            <option value="Needs Improvement" <?php echo $row['status'] == 'Needs Improvement' ? 'selected' : ''; ?>>Needs Improvement</option>
                            <option value="Scheduled" <?php echo $row['status'] == 'Scheduled' ? 'selected' : ''; ?>>Scheduled</option>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Outcome / Remarks</label>
                        <textarea name="outcome" class="form-control" rows="3"><?php echo htmlspecialchars($row['outcome']); ?></textarea>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="../../emergency_preparedness.php" class="btn btn-light px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Update Drill</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once '../../includes/footer.php'; ?>
