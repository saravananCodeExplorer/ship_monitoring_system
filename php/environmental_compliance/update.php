<?php
include_once '../db_connect.php';
include_once '../auth_check.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $regulation_name = $_POST['regulation_name'];
    $compliance_status = $_POST['compliance_status'];
    $last_inspection = $_POST['last_inspection'] ?: NULL;
    $next_due_date = $_POST['next_due_date'] ?: NULL;
    $remarks = $_POST['remarks'];

    $stmt = $conn->prepare("UPDATE environmental_compliance SET regulation_name = ?, compliance_status = ?, last_inspection = ?, next_due_date = ?, remarks = ? WHERE id = ?");
    $stmt->bind_param("sssssi", $regulation_name, $compliance_status, $last_inspection, $next_due_date, $remarks, $id);

    if ($stmt->execute()) {
        header("Location: ../../environmental_compliance.php?updated=1");
    } else {
        header("Location: ../../environmental_compliance.php?error=1");
    }
    $stmt->close();
}
?>
