<?php
include_once 'db_connect.php';
include_once 'auth_check.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM contact_submissions WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: ../view_messages.php?deleted=1");
    } else {
        header("Location: ../view_messages.php?error=1");
    }
    $stmt->close();
}
?>
