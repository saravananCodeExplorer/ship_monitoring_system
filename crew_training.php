<?php
include_once 'includes/header.php';
include_once 'php/db_connect.php';

// Fetch training data
$query = "SELECT * FROM crew_training ORDER BY completion_date DESC";
$result = $conn->query($query);
?>

<div class="row mb-4 align-items-center">
    <div class="col">
        <h2 class="text-primary fw-bold"><i class="bi bi-people"></i> Crew Training</h2>
        <p class="text-muted">Manage crew certifications and environmental training sessions</p>
    </div>
    <div class="col-auto">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTrainingModal">
            <i class="bi bi-plus-lg"></i> Record Training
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
                        <th>Crew Name</th>
                        <th>Training Module</th>
                        <th>Completion Date</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td class="fw-bold"><?php echo htmlspecialchars($row['crew_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['training_module']); ?></td>
                                <td><?php echo $row['completion_date']; ?></td>
                                <td><?php echo $row['expiry_date'] ?: 'N/A'; ?></td>
                                <td>
                                    <?php 
                                    $status = $row['certificate_status'];
                                    $badgeClass = 'bg-secondary';
                                    if ($status == 'Active') $badgeClass = 'bg-success';
                                    elseif ($status == 'Expired') $badgeClass = 'bg-danger';
                                    elseif ($status == 'Pending') $badgeClass = 'bg-warning text-dark';
                                    ?>
                                    <span class="badge <?php echo $badgeClass; ?>"><?php echo $status; ?></span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="php/crew_training/edit.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="php/crew_training/delete.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-danger" onclick="return confirm('Are you sure?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No training records found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Training Modal -->
<div class="modal fade" id="addTrainingModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Record Crew Training</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="php/crew_training/add.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Crew Name</label>
                        <input type="text" name="crew_name" class="form-control" placeholder="e.g. John Doe" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Training Module</label>
                        <select name="training_module" class="form-select" required>
                            <option value="Environmental Awareness">Environmental Awareness</option>
                            <option value="MARPOL Compliance">MARPOL Compliance</option>
                            <option value="Oil Spill Response">Oil Spill Response</option>
                            <option value="Waste Segregation">Waste Segregation</option>
                            <option value="Ballast Water Management">Ballast Water Management</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label">Completion Date</label>
                                <input type="date" name="completion_date" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label">Expiry Date</label>
                                <input type="date" name="expiry_date" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Certificate Status</label>
                        <select name="certificate_status" class="form-select">
                            <option value="Active">Active</option>
                            <option value="Pending">Pending</option>
                            <option value="Expired">Expired</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Record</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>
