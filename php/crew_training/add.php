<?php
include_once '../db_connect.php';
include_once '../auth_check.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $crew_name = $_POST['crew_name'];
    $training_module = $_POST['training_module'];
    $completion_date = $_POST['completion_date'];
    $expiry_date = $_POST['expiry_date'] ?: NULL;
    $certificate_status = $_POST['certificate_status'];

    $stmt = $conn->prepare("INSERT INTO crew_training (crew_name, training_module, completion_date, expiry_date, certificate_status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $crew_name, $training_module, $completion_date, $expiry_date, $certificate_status);

    if ($stmt->execute()) {
        header("Location: ../../crew_training.php?success=1");
    } else {
        header("Location: ../../crew_training.php?error=1");
    }
    $stmt->close();
}
?>
