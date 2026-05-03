<?php
include_once '../db_connect.php';
include_once '../auth_check.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $ship_name = $_POST['ship_name'];
    $product_stored = $_POST['product_stored'];
    $delivery_country = $_POST['delivery_country'];
    $active_status = $_POST['active_status'];
    $current_location = $_POST['current_location'];

    $stmt = $conn->prepare("UPDATE ship_details SET ship_name = ?, product_stored = ?, delivery_country = ?, active_status = ?, current_location = ? WHERE id = ?");
    $stmt->bind_param("sssssi", $ship_name, $product_stored, $delivery_country, $active_status, $current_location, $id);

    if ($stmt->execute()) {
        header("Location: view_ship.php?updated=1");
    } else {
        header("Location: view_ship.php?error=1");
    }
    $stmt->close();
}
?>
