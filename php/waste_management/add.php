<?php
include_once '../db_connect.php';
include_once '../auth_check.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $waste_type = $_POST['waste_type'];
    $quantity = $_POST['quantity'];
    $disposal_method = $_POST['disposal_method'];
    $location = $_POST['location'];

    $stmt = $conn->prepare("INSERT INTO waste_management (waste_type, quantity, disposal_method, location) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $waste_type, $quantity, $disposal_method, $location);

    if ($stmt->execute()) {
        header("Location: ../../waste_management.php?success=1");
    } else {
        header("Location: ../../waste_management.php?error=1");
    }
    $stmt->close();
}
?>
