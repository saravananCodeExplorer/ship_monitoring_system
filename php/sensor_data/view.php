<?php
$mysqli = new mysqli("localhost", "root", "", "ship_monitoring");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$result = $mysqli->query("SELECT * FROM sensor_data");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sensor Data CRUD</title>
    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background-color: #f0f8ff;
            margin: 0;
            padding: 20px;
        }

        h2 {
            color: #007bff;
            margin-bottom: 20px;
        }

        /* Button */
        a.add-btn {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s ease;
            margin-bottom: 15px;
        }

        a.add-btn:hover {
            background-color: #0056b3;
        }

        /* Table */
        table {
            width: 90%;
            max-width: 800px;
            margin: auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #ddd;
        }

        /* Action Links */
        a {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            color: #cc0000;
        }

        /* Responsive */
        @media (max-width: 600px) {
            table {
                width: 100%;
            }

            th, td {
                padding: 8px;
                font-size: 14px;
            }

            a.add-btn {
                padding: 8px 12px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <h2>Sensor Data</h2>
    <a href="add.php">Add Sensor Data</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Temperature</th>
            <th>Humidity</th>
            <th>Water Quality</th>
            <th>Recorded At</th>
            <th>Actions</th>
        </tr>
        
        <?php 
        $num=1;
        while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $num++; ?></td>
            <td><?php echo $row['temperature']; ?> °C</td>
            <td><?php echo $row['humidity']; ?> %</td>
            <td><?php echo $row['water_quality']; ?></td>
            <td><?php echo $row['recorded_at']; ?></td>
            <td>
                <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> | 
                <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
            </td>
            
        </tr>
       
        <?php
        
     } ?>
    </table>
</body>
</html>
