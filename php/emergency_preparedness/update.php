<?php
include_once '../db_connect.php';
include_once '../auth_check.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $drill_type = $_POST['drill_type'];
    $participants_count = $_POST['participants_count'];
    $status = $_POST['status'];
    $outcome = $_POST['outcome'];

    $stmt = $conn->prepare("UPDATE emergency_preparedness SET drill_type = ?, participants_count = ?, status = ?, outcome = ? WHERE id = ?");
    $stmt->bind_param("sissi", $drill_type, $participants_count, $status, $outcome, $id);

    if ($stmt->execute()) {
        header("Location: ../../emergency_preparedness.php?updated=1");
    } else {
        header("Location: ../../emergency_preparedness.php?error=1");
    }
    $stmt->close();
}
?>
