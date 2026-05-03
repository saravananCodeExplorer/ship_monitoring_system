<?php
include_once 'includes/header.php';
include_once 'php/db_connect.php';

// Fetch messages
$query = "SELECT * FROM contact_submissions ORDER BY submitted_at DESC";
$result = $conn->query($query);
?>

<div class="row mb-4 align-items-center">
    <div class="col">
        <h2 class="text-primary fw-bold"><i class="bi bi-envelope-paper"></i> Contact Messages</h2>
        <p class="text-muted">Review inquiries and feedback from website visitors</p>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Sender Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td class="fw-bold"><?php echo htmlspecialchars($row['full_name']); ?></td>
                                <td><a href="mailto:<?php echo $row['email']; ?>" class="text-decoration-none"><?php echo htmlspecialchars($row['email']); ?></a></td>
                                <td><?php echo htmlspecialchars($row['subject']); ?></td>
                                <td style="max-width: 300px;">
                                    <div class="text-truncate" title="<?php echo htmlspecialchars($row['message']); ?>">
                                        <?php echo htmlspecialchars($row['message']); ?>
                                    </div>
                                </td>
                                <td class="small text-muted"><?php echo date('Y-m-d H:i', strtotime($row['submitted_at'])); ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewMsg<?php echo $row['id']; ?>">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <a href="php/delete_message.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this message?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>

                            <!-- Message Detail Modal -->
                            <div class="modal fade" id="viewMsg<?php echo $row['id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Message from <?php echo htmlspecialchars($row['full_name']); ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="mb-1 small text-muted">Subject:</p>
                                            <p class="fw-bold"><?php echo htmlspecialchars($row['subject']); ?></p>
                                            <hr>
                                            <p class="mb-1 small text-muted">Message:</p>
                                            <p class="bg-light p-3 rounded-3"><?php echo nl2br(htmlspecialchars($row['message'])); ?></p>
                                            <hr>
                                            <div class="d-flex justify-content-between small text-muted">
                                                <span>Email: <?php echo htmlspecialchars($row['email']); ?></span>
                                                <span>Sent: <?php echo $row['submitted_at']; ?></span>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <a href="mailto:<?php echo $row['email']; ?>" class="btn btn-primary">Reply <i class="bi bi-reply-fill"></i></a>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No messages found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>
