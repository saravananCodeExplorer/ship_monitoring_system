<?php
include_once '../db_connect.php';
include_once '../auth_check.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $waste_type = $_POST['waste_type'];
    $quantity = $_POST['quantity'];
    $disposal_method = $_POST['disposal_method'];
    $location = $_POST['location'];

    $stmt = $conn->prepare("UPDATE waste_management SET waste_type = ?, quantity = ?, disposal_method = ?, location = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $waste_type, $quantity, $disposal_method, $location, $id);

    if ($stmt->execute()) {
        header("Location: ../../waste_management.php?updated=1");
    } else {
        header("Location: ../../waste_management.php?error=1");
    }
    $stmt->close();
}
?>
