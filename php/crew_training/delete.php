<?php
include_once '../db_connect.php';
include_once '../auth_check.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM crew_training WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: ../../crew_training.php?deleted=1");
    } else {
        header("Location: ../../crew_training.php?error=1");
    }
    $stmt->close();
}
?>
