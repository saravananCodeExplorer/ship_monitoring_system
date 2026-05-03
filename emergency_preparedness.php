<?php
include_once 'includes/header.php';
include_once 'php/db_connect.php';

// Fetch drill data
$query = "SELECT * FROM emergency_preparedness ORDER BY drill_date DESC";
$result = $conn->query($query);
?>

<div class="row mb-4 align-items-center">
    <div class="col">
        <h2 class="text-primary fw-bold"><i class="bi bi-exclamation-triangle"></i> Emergency Preparedness</h2>
        <p class="text-muted">Log emergency drills and maintain preparedness standards</p>
    </div>
    <div class="col-auto">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDrillModal">
            <i class="bi bi-plus-lg"></i> Record Drill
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
                        <th>Drill Type</th>
                        <th>Date & Time</th>
                        <th>Participants</th>
                        <th>Status</th>
                        <th>Outcome</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td class="fw-bold"><?php echo htmlspecialchars($row['drill_type']); ?></td>
                                <td><?php echo date('Y-m-d H:i', strtotime($row['drill_date'])); ?></td>
                                <td><?php echo $row['participants_count']; ?></td>
                                <td>
                                    <?php 
                                    $status = $row['status'];
                                    $badgeClass = 'bg-secondary';
                                    if ($status == 'Successful') $badgeClass = 'bg-success';
                                    elseif ($status == 'Needs Improvement') $badgeClass = 'bg-warning text-dark';
                                    elseif ($status == 'Scheduled') $badgeClass = 'bg-info text-dark';
                                    ?>
                                    <span class="badge <?php echo $badgeClass; ?>"><?php echo $status; ?></span>
                                </td>
                                <td class="text-muted small"><?php echo htmlspecialchars($row['outcome']); ?></td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="php/emergency_preparedness/edit.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="php/emergency_preparedness/delete.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-danger" onclick="return confirm('Are you sure?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No drill records found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Drill Modal -->
<div class="modal fade" id="addDrillModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Record Emergency Drill</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="php/emergency_preparedness/add.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Drill Type</label>
                        <select name="drill_type" class="form-select" required>
                            <option value="Fire Drill">Fire Drill</option>
                            <option value="Oil Spill Response Drill">Oil Spill Response Drill</option>
                            <option value="Abandon Ship Drill">Abandon Ship Drill</option>
                            <option value="Man Overboard Drill">Man Overboard Drill</option>
                            <option value="Chemical Leak Response">Chemical Leak Response</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Participants Count</label>
                        <input type="number" name="participants_count" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="Successful">Successful</option>
                            <option value="Needs Improvement">Needs Improvement</option>
                            <option value="Scheduled">Scheduled</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Outcome / Remarks</label>
                        <textarea name="outcome" class="form-control" rows="3" placeholder="Summary of the drill results..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Drill</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>
