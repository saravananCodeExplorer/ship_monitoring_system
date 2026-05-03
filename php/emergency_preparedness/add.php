<?php
include_once '../db_connect.php';
include_once '../auth_check.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $drill_type = $_POST['drill_type'];
    $participants_count = $_POST['participants_count'];
    $status = $_POST['status'];
    $outcome = $_POST['outcome'];

    $stmt = $conn->prepare("INSERT INTO emergency_preparedness (drill_type, participants_count, status, outcome) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("siss", $drill_type, $participants_count, $status, $outcome);

    if ($stmt->execute()) {
        header("Location: ../../emergency_preparedness.php?success=1");
    } else {
        header("Location: ../../emergency_preparedness.php?error=1");
    }
    $stmt->close();
}
?>
