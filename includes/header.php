<?php
// Use absolute path for inclusion to avoid errors when included from subdirectories
include_once dirname(__DIR__) . '/php/auth_check.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ship Monitoring System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --dark-blue: #1e3c72;
            --bg-color: #f8f9fa;
            --text-color: #212529;
            --card-bg: #ffffff;
            --card-border: rgba(0,0,0,0.125);
            --table-header-bg: #f8f9fa;
            --navbar-bg: #212529;
        }

        [data-bs-theme="dark"] {
            --bg-color: #0b0e14;
            --text-color: #e9ecef;
            --card-bg: #1a1d23;
            --card-border: rgba(255,255,255,0.1);
            --table-header-bg: #2d3239;
            --navbar-bg: #000000;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            transition: background-color 0.3s, color 0.3s;
        }

        .card {
            background-color: var(--card-bg);
            border-color: var(--card-border);
            color: var(--text-color);
        }

        .table {
            color: var(--text-color);
        }

        .table-light {
            --bs-table-bg: var(--table-header-bg);
            --bs-table-color: var(--text-color);
        }

        .navbar {
            background-color: var(--navbar-bg) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        .main-content {
            padding: 40px 0;
            min-height: calc(100vh - 160px);
        }

        /* Theme Toggle Button */
        #themeToggle {
            cursor: pointer;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.1);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        #themeToggle:hover {
            background: rgba(255,255,255,0.2);
            transform: scale(1.1);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/ship/ship_monitoring_system/dashboard.php">
            <i class="bi bi-ship"></i> SHIP MONITORING
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/ship/ship_monitoring_system/dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Modules
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/ship/ship_monitoring_system/environmental_compliance.php">Environmental Compliance</a></li>
                        <li><a class="dropdown-item" href="/ship/ship_monitoring_system/waste_management.php">Waste Management</a></li>
                        <li><a class="dropdown-item" href="/ship/ship_monitoring_system/crew_training.php">Crew Training</a></li>
                        <li><a class="dropdown-item" href="/ship/ship_monitoring_system/emergency_preparedness.php">Emergency Preparedness</a></li>
                        <li><a class="dropdown-item" href="/ship/ship_monitoring_system/view_messages.php">Inbound Messages</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="/ship/ship_monitoring_system/php/ship_details/view_ship.php">Ship Management</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/ship/ship_monitoring_system/reports.php">Reports</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="/ship/ship_monitoring_system/php/logout.php">Logout</a>
                </li>
                <li class="nav-item ms-lg-3 d-flex align-items-center mt-2 mt-lg-0">
                    <button id="themeToggle" title="Toggle Theme">
                        <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
    // Theme Switcher Logic
    const themeToggle = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');
    const htmlElement = document.documentElement;

    // Check for saved theme
    const currentTheme = localStorage.getItem('theme') || 'light';
    htmlElement.setAttribute('data-bs-theme', currentTheme);
    updateIcon(currentTheme);

    themeToggle.addEventListener('click', () => {
        const theme = htmlElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        htmlElement.setAttribute('data-bs-theme', theme);
        localStorage.setItem('theme', theme);
        updateIcon(theme);
    });

    function updateIcon(theme) {
        if (theme === 'dark') {
            themeIcon.classList.replace('bi-moon-stars-fill', 'bi-sun-fill');
        } else {
            themeIcon.classList.replace('bi-sun-fill', 'bi-moon-stars-fill');
        }
    }
</script>

<div class="container main-content">
