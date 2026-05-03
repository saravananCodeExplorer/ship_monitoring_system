<?php
$mysqli = new mysqli("localhost", "root", "", "ship_monitoring");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $mysqli->query("SELECT * FROM sensor_data WHERE id=$id");
    $row = $result->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $temperature = $_POST['temperature'];
    $humidity = $_POST['humidity'];
    $water_quality = $_POST['water_quality'];

    $stmt = $mysqli->prepare("UPDATE sensor_data SET temperature=?, humidity=?, water_quality=? WHERE id=?");
    $stmt->bind_param("dddi", $temperature, $humidity, $water_quality, $id);
    $stmt->execute();

    header("Location: view.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Sensor Data</title>
    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f8ff;
            text-align: center;
            padding: 20px;
        }

        h2 {
            color: #007bff;
            margin-bottom: 20px;
        }

        /* Form Container */
        .form-container {
            background: white;
            padding: 20px;
            max-width: 400px;
            margin: auto;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        /* Input Fields */
        label {
            font-size: 16px;
            font-weight: bold;
            display: block;
            margin: 10px 0 5px;
            color: #333;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        /* Button */
        button {
            background-color: #007bff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            transition: background 0.3s ease, transform 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }

        /* Responsive */
        @media (max-width: 480px) {
            .form-container {
                width: 90%;
                padding: 15px;
            }

            input[type="text"], button {
                font-size: 14px;
                padding: 10px;
            }
        }
    </style>
</head>
<body>

    <h2>Edit Sensor Data</h2>
    <div class="form-container">
        <form method="POST">
            <label for="temperature">Temperature:</label>
            <input type="text" name="temperature" id="temperature" value="<?php echo $row['temperature']; ?>" required>

            <label for="humidity">Humidity:</label>
            <input type="text" name="humidity" id="humidity" value="<?php echo $row['humidity']; ?>" required>

            <label for="water_quality">Water Quality:</label>
            <input type="text" name="water_quality" id="water_quality" value="<?php echo $row['water_quality']; ?>" required>

            <button type="submit">Update</button>
        </form>
    </div>

</body>
</html>
