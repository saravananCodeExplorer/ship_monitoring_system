<?php
include_once '../db_connect.php';
include_once '../auth_check.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM emergency_preparedness WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: ../../emergency_preparedness.php?deleted=1");
    } else {
        header("Location: ../../emergency_preparedness.php?error=1");
    }
    $stmt->close();
}
?>
