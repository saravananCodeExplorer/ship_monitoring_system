<?php
include_once '../db_connect.php';
include_once '../auth_check.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM environmental_compliance WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: ../../environmental_compliance.php?deleted=1");
    } else {
        header("Location: ../../environmental_compliance.php?error=1");
    }
    $stmt->close();
}
?>
