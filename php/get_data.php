<?php
include 'db_connect.php';

$sql = "SELECT * FROM sensor_data ORDER BY recorded_at DESC LIMIT 5";
$result = $conn->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode($data);

$conn->close();
?>
