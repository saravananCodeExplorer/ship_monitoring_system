<?php
include_once '../../includes/header.php';
include_once '../db_connect.php';

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM waste_management WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    header("Location: ../../waste_management.php");
    exit();
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0 text-primary fw-bold"><i class="bi bi-pencil-square"></i> Edit Waste Log</h5>
            </div>
            <div class="card-body p-4">
                <form action="update.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Waste Type</label>
                        <select name="waste_type" class="form-select" required>
                            <?php 
                            $types = ['Plastics', 'Food Waste', 'Oily Waste (Sludge)', 'Domestic Waste', 'Cooking Oil', 'Incinerator Ashes'];
                            foreach($types as $type): ?>
                                <option value="<?php echo $type; ?>" <?php echo $row['waste_type'] == $type ? 'selected' : ''; ?>><?php echo $type; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Quantity</label>
                        <input type="text" name="quantity" class="form-control" value="<?php echo htmlspecialchars($row['quantity']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Disposal Method</label>
                        <select name="disposal_method" class="form-select" required>
                            <option value="Discharge to Sea" <?php echo $row['disposal_method'] == 'Discharge to Sea' ? 'selected' : ''; ?>>Discharge to Sea (Legal)</option>
                            <option value="Discharge to Shore Facility" <?php echo $row['disposal_method'] == 'Discharge to Shore Facility' ? 'selected' : ''; ?>>Discharge to Shore Facility</option>
                            <option value="Incinerated" <?php echo $row['disposal_method'] == 'Incinerated' ? 'selected' : ''; ?>>Incinerated</option>
                            <option value="Recycled" <?php echo $row['disposal_method'] == 'Recycled' ? 'selected' : ''; ?>>Recycled</option>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Location</label>
                        <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($row['location']); ?>" required>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="../../waste_management.php" class="btn btn-light px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Update Log</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once '../../includes/footer.php'; ?>
