<?php
include_once 'includes/header.php';
include_once 'php/db_connect.php';

// Fetch waste logs
$query = "SELECT * FROM waste_management ORDER BY disposal_date DESC";
$result = $conn->query($query);
?>

<div class="row mb-4 align-items-center">
    <div class="col">
        <h2 class="text-primary fw-bold"><i class="bi bi-trash3"></i> Waste Management</h2>
        <p class="text-muted">Log and track ship waste disposal records</p>
    </div>
    <div class="col-auto">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addWasteModal">
            <i class="bi bi-plus-lg"></i> Log Disposal
        </button>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Waste Type</th>
                        <th>Quantity</th>
                        <th>Disposal Method</th>
                        <th>Date</th>
                        <th>Location</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td class="fw-bold"><?php echo htmlspecialchars($row['waste_type']); ?></td>
                                <td><?php echo htmlspecialchars($row['quantity']); ?></td>
                                <td><?php echo htmlspecialchars($row['disposal_method']); ?></td>
                                <td><?php echo date('Y-m-d H:i', strtotime($row['disposal_date'])); ?></td>
                                <td><?php echo htmlspecialchars($row['location']); ?></td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="php/waste_management/edit.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="php/waste_management/delete.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-danger" onclick="return confirm('Are you sure?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No waste disposal logs found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Waste Modal -->
<div class="modal fade" id="addWasteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Log Waste Disposal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="php/waste_management/add.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Waste Type</label>
                        <select name="waste_type" class="form-select" required>
                            <option value="Plastics">Plastics</option>
                            <option value="Food Waste">Food Waste</option>
                            <option value="Oily Waste">Oily Waste (Sludge)</option>
                            <option value="Domestic Waste">Domestic Waste</option>
                            <option value="Cooking Oil">Cooking Oil</option>
                            <option value="Incinerator Ashes">Incinerator Ashes</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="text" name="quantity" class="form-control" placeholder="e.g. 50 kg or 2 m³" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Disposal Method</label>
                        <select name="disposal_method" class="form-select" required>
                            <option value="Discharge to Sea">Discharge to Sea (Legal)</option>
                            <option value="Discharge to Shore Facility">Discharge to Shore Facility</option>
                            <option value="Incinerated">Incinerated</option>
                            <option value="Recycled">Recycled</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Location (Lat/Long or Port Name)</label>
                        <input type="text" name="location" class="form-control" placeholder="e.g. 24°N, 54°E or Jebel Ali Port" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Log Disposal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>
