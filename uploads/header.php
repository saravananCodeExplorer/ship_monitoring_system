<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ship Monitoring</title>
    <style>
        /* General Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(120deg, #a1c4fd, #c2e9fb);
            color: #333;
        }

        /* Navbar Styles */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background: #007bff;
            color: white;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .navbar .logo {
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .navbar .nav-links {
            list-style: none;
            display: flex;
            gap: 20px;
        }

        .nav-links li {
            display: inline;
        }

        .nav-links a {
            text-decoration: none;
            color: white;
            font-weight: bold;
            transition: 0.3s;
            padding: 8px 12px;
        }

        .nav-links a:hover {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 6px;
        }

        /* Mobile Menu */
        .menu-toggle {
            display: none;
            font-size: 24px;
            cursor: pointer;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 60px;
                right: 20px;
                background: white;
                width: 200px;
                box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
                border-radius: 10px;
                overflow: hidden;
                opacity: 0;
                transform: translateY(-10px);
                transition: opacity 0.3s ease, transform 0.3s ease;
            }

            .nav-links li {
                display: block;
                text-align: center;
                padding: 12px;
                border-bottom: 1px solid #ddd;
            }

            .nav-links li:last-child {
                border-bottom: none;
            }

            .nav-links a {
                color: #007bff;
                display: block;
                width: 100%;
            }

            .menu-toggle {
                display: block;
            }

            /* Show menu when active */
            .nav-links.active {
                display: flex;
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <header class="navbar">
        <div class="logo">🚢 Ship Monitoring</div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="view_ship.php">View Ships</a></li>
            <li><a href="add_ship.php">Add Ship</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
        <div class="menu-toggle" onclick="toggleMenu()">☰</div>
    </header>

    <!-- JavaScript for Menu Toggle -->
    <script>
        function toggleMenu() {
            const nav = document.querySelector('.nav-links');
            if (nav.style.display === "flex") {
                nav.style.display = "none";
            } else {
                nav.style.display = "flex";
            }
            nav.classList.toggle('active');
        }
    </script>

</body>
</html>
