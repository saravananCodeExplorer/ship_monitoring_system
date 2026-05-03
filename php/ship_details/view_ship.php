<?php
include_once '../../includes/header.php';
include_once '../db_connect.php';

$result = $conn->query("SELECT * FROM ship_details");
?>

<div class="row mb-4 align-items-center">
    <div class="col">
        <h2 class="text-primary fw-bold"><i class="bi bi-ship"></i> Ship Details Management</h2>
        <p class="text-muted">Manage your fleet and vessel information</p>
    </div>
    <div class="col-auto">
        <a href="add_ship.php" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add New Ship
        </a>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Ship Name</th>
                        <th>Product Stored</th>
                        <th>Delivery Country</th>
                        <th>Status</th>
                        <th>Current Location</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $rollNum = 1;
                    if ($result->num_rows > 0):
                        while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $rollNum++; ?></td>
                            <td class="fw-bold"><?php echo htmlspecialchars($row['ship_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['product_stored']); ?></td>
                            <td><?php echo htmlspecialchars($row['delivery_country']); ?></td>
                            <td>
                                <?php if($row['active_status'] === 'Active'): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td><i class="bi bi-geo-alt text-danger"></i> <?php echo htmlspecialchars($row['current_location']); ?></td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="edit_ship.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="delete_ship.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-danger" onclick="return confirm('Are you sure?')">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No ships found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once '../../includes/footer.php'; ?>
