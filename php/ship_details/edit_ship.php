<?php
include_once '../../includes/header.php';
include_once '../db_connect.php';

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM ship_details WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    header("Location: view_ship.php");
    exit();
}
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0 text-primary fw-bold">
                    <i class="bi bi-pencil-square"></i> Edit Ship Details: <?php echo htmlspecialchars($row['ship_name']); ?>
                </h5>
            </div>
            <div class="card-body p-4">
                <form action="update_ship.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Ship Name</label>
                            <input type="text" name="ship_name" class="form-control" value="<?php echo htmlspecialchars($row['ship_name']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Product Stored</label>
                            <input type="text" name="product_stored" class="form-control" value="<?php echo htmlspecialchars($row['product_stored']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Delivery Country</label>
                            <input type="text" name="delivery_country" class="form-control" value="<?php echo htmlspecialchars($row['delivery_country']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Active Status</label>
                            <select name="active_status" class="form-select">
                                <option value="Active" <?php echo $row['active_status'] == 'Active' ? 'selected' : ''; ?>>Active</option>
                                <option value="Inactive" <?php echo $row['active_status'] == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Current Location</label>
                            <input type="text" name="current_location" class="form-control" value="<?php echo htmlspecialchars($row['current_location']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <a href="view_ship.php" class="btn btn-light px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Update Vessel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once '../../includes/footer.php'; ?>
