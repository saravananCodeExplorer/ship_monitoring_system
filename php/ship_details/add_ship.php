<?php
$mysqli = new mysqli("localhost", "root", "", "ship_monitoring");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ship_name = $_POST['ship_name'];
    $product_stored = $_POST['product_stored'];
    $delivery_country = $_POST['delivery_country'];
    $active_status = $_POST['active_status'];
    $current_location = $_POST['current_location'];

    $stmt = $mysqli->prepare("INSERT INTO ship_details (ship_name, product_stored, delivery_country, active_status, current_location) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $ship_name, $product_stored, $delivery_country, $active_status, $current_location);
    $stmt->execute();

    header("Location: view_ship.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Ship</title>
    <style>
        /* General Page Styles */
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(120deg, #84fab0, #8fd3f4);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            text-align: center;
        }

        .container {
            width: 400px;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            color: #007bff;
            margin-bottom: 20px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
            transition: all 0.3s ease-in-out;
        }

        input:focus, select:focus {
            border-color: #007bff;
            box-shadow: 0px 0px 8px rgba(0, 123, 255, 0.2);
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            background: #28a745;
            color: white;
            font-size: 18px;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s ease-in-out, transform 0.2s ease-in-out;
        }

        button:hover {
            background: #218838;
            transform: scale(1.05);
        }

        button:active {
            transform: scale(0.98);
        }

        .back-link {
            display: inline-block;
            margin-top: 15px;
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s ease-in-out;
        }

        .back-link:hover {
            color: #0056b3;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>🚢 Add New Ship</h2>
        <form method="POST">
            <input type="text" name="ship_name" placeholder="Ship Name" required>
            <input type="text" name="product_stored" placeholder="Product Stored" required>
            <input type="text" name="delivery_country" placeholder="Delivery Country" required>

            <select name="active_status" required>
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
            </select>

            <input type="text" name="current_location" placeholder="Current Location" required>

            <button type="submit">🚀 Add Ship</button>
        </form>

        <a href="view_ship.php" class="back-link">⬅ Back to Ship List</a>
    </div>

</body>
</html>
