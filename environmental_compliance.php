<?php
include_once 'includes/header.php';
include_once 'php/db_connect.php';

// Fetch compliance data
$query = "SELECT * FROM environmental_compliance ORDER BY last_inspection DESC";
$result = $conn->query($query);
?>

<div class="row mb-4 align-items-center">
    <div class="col">
        <h2 class="text-primary fw-bold"><i class="bi bi-shield-check"></i> Environmental Compliance</h2>
        <p class="text-muted">Monitor regulatory compliance and inspection schedules</p>
    </div>
    <div class="col-auto">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addComplianceModal">
            <i class="bi bi-plus-lg"></i> Add Regulation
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
                        <th>Regulation Name</th>
                        <th>Status</th>
                        <th>Last Inspection</th>
                        <th>Next Due</th>
                        <th>Remarks</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td class="fw-bold"><?php echo htmlspecialchars($row['regulation_name']); ?></td>
                                <td>
                                    <?php 
                                    $status = $row['compliance_status'];
                                    $badgeClass = 'bg-secondary';
                                    if ($status == 'Compliant') $badgeClass = 'bg-success';
                                    elseif ($status == 'Non-Compliant') $badgeClass = 'bg-danger';
                                    elseif ($status == 'Pending') $badgeClass = 'bg-warning text-dark';
                                    ?>
                                    <span class="badge <?php echo $badgeClass; ?>"><?php echo $status; ?></span>
                                </td>
                                <td><?php echo $row['last_inspection'] ?: 'N/A'; ?></td>
                                <td><?php echo $row['next_due_date'] ?: 'N/A'; ?></td>
                                <td class="text-muted small"><?php echo htmlspecialchars($row['remarks']); ?></td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="php/environmental_compliance/edit.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="php/environmental_compliance/delete.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-danger" onclick="return confirm('Are you sure you want to delete this record?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No compliance records found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Compliance Modal -->
<div class="modal fade" id="addComplianceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Environmental Regulation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="php/environmental_compliance/add.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Regulation Name</label>
                        <input type="text" name="regulation_name" class="form-control" placeholder="e.g. MARPOL Annex I" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Compliance Status</label>
                        <select name="compliance_status" class="form-select">
                            <option value="Compliant">Compliant</option>
                            <option value="Non-Compliant">Non-Compliant</option>
                            <option value="Pending">Pending</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label">Last Inspection</label>
                                <input type="date" name="last_inspection" class="form-control">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label">Next Due Date</label>
                                <input type="date" name="next_due_date" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Remarks</label>
                        <textarea name="remarks" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Regulation</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>
