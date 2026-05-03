<?php
include_once '../db_connect.php';
include_once '../auth_check.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $regulation_name = $_POST['regulation_name'];
    $compliance_status = $_POST['compliance_status'];
    $last_inspection = $_POST['last_inspection'] ?: NULL;
    $next_due_date = $_POST['next_due_date'] ?: NULL;
    $remarks = $_POST['remarks'];

    $stmt = $conn->prepare("INSERT INTO environmental_compliance (regulation_name, compliance_status, last_inspection, next_due_date, remarks) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $regulation_name, $compliance_status, $last_inspection, $next_due_date, $remarks);

    if ($stmt->execute()) {
        header("Location: ../../environmental_compliance.php?success=1");
    } else {
        header("Location: ../../environmental_compliance.php?error=1");
    }
    $stmt->close();
}
?>
