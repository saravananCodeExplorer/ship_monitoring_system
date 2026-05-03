<?php
$mysqli = new mysqli("localhost", "root", "", "ship_monitoring");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $mysqli->query("DELETE FROM sensor_data WHERE id=$id");
}

header("Location: view.php");
?>
