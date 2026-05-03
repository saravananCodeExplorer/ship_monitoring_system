<?php
include 'db_connect.php';

$temperature = rand(20, 35);
$humidity = rand(50, 100);
$water_quality = rand(1, 10);

$sql = "INSERT INTO sensor_data (temperature, humidity, water_quality) VALUES ('$temperature', '$humidity', '$water_quality')";

if ($conn->query($sql) === TRUE) {
    echo "Data inserted!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
