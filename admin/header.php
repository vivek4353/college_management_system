<?php
// Check if user is logged in and is admin
require_once '../config.php';
requireLogin();

if ($_SESSION['role'] != 'admin') {
    redirect('../login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>College Management System - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4a6bdf;
            --secondary-color: #6c757d;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --sidebar-width: 260px;
            --header-height: 70px;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #f5f7fb;
            color: #333;
        }
        /* Header Styles */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: var(--header-height);
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            z-index: 1000;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .logo img {
            height: 60px;
            width: 60px;
            border-radius: 50%;
            object-fit: cover;
        }
        .logo h1 {
            font-size: 22px;
            font-weight: 700;
            color: var(--dark-color);
        }
        .current-time {
            text-align: center;
            font-size: 17px;
            color: var(--secondary-color);
            font-weight: 500;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .user-profile {
            position: relative;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 5px;
            border-radius: 5px;
            transition: background-color 0.2s ease;
        }
        .user-profile:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }
        .user-profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        .user-profile span {
            font-weight: 500;
            font-size: 14px;
        }
        .user-profile i {
            font-size: 12px;
            color: var(--secondary-color);
            transition: transform 0.3s ease;
        }
        .user-profile.active i {
            transform: rotate(180deg);
        }
        .profile-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 220px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            z-index: 1001;
            display: none;
            overflow: hidden;
        }
        .profile-dropdown.active {
            display: block;
        }
        .profile-header {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
        }
        .profile-header h3 {
            font-size: 16px;
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 3px;
        }
        .profile-header p {
            font-size: 13px;
            color: var(--secondary-color);
        }
        .profile-menu {
            padding: 5px 0;
        }
        .profile-menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 20px;
            cursor: pointer;
            transition: background-color 0.2s ease;
            text-decoration: none;
            color: var(--dark-color);
        }
        .profile-menu-item:hover {
            background-color: rgba(74, 107, 223, 0.05);
            color: var(--primary-color);
        }
        .profile-menu-item i {
            font-size: 16px;
            width: 20px;
            text-align: center;
        }
        .profile-menu-item span {
            font-size: 14px;
        }
        .profile-divider {
            height: 1px;
            background-color: #eee;
            margin: 5px 0;
        }
        .logout-btn {
            background-color: var(--danger-color);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            margin-right: 15px;
            transition: background-color 0.2s ease;
        }
        .logout-btn:hover {
            background-color: #c82333;
        }
        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: var(--header-height);
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background-color: white;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
            overflow-y: auto;
            z-index: 999;
            transition: transform 0.3s ease;
        }
        .sidebar-menu {
            padding: 20px 0;
        }
        .menu-item {
            padding: 15px 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            color: var(--secondary-color);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        .menu-item:hover {
            background-color: rgba(74, 107, 223, 0.05);
            color: var(--primary-color);
        }
        .menu-item.active {
            background-color: rgba(74, 107, 223, 0.1);
            color: var(--primary-color);
            border-left: 3px solid var(--primary-color);
        }
        .menu-item i {
            font-size: 18px;
            width: 25px;
            text-align: center;
        }
        /* Main Content Styles */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--header-height);
            padding: 30px;
            min-height: calc(100vh - var(--header-height));
            transition: margin-left 0.3s ease;
        }
        .page-header {
            margin-bottom: 30px;
        }
        .page-header h2 {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 5px;
        }
        .page-header p {
            color: var(--secondary-color);
        }
        /* Mobile Menu Toggle */
        .menu-toggle {
            display: none;
            font-size: 24px;
            color: var(--dark-color);
            cursor: pointer;
        }
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.active {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .menu-toggle {
                display: block;
            }
            .header {
                padding: 0 15px;
            }
            .main-content {
                padding: 15px;
            }
            .user-profile span {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="menu-toggle">
            <i class="fas fa-bars"></i>
        </div>
        <div class="logo">
            <img src="../image/logo.jpeg" alt="College Logo">
            <h1>Rajshri Shahu Mahavidyalaya</h1>
        </div>
        <div class="current-time"><?php echo date('F j, Y | h:i A'); ?></div>
        <div class="user-info">
            <a href="../logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
            <div class="user-profile" id="userProfile">
                <img src="../image/user logo.jpeg" alt="Admin">
                <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
            </div>
        </div>
    </header>

    <script>
        function updateTime() {
            const now = new Date();
            const formatted = now.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }) + ' | ' + now.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', hour12: true });
            document.querySelector('.current-time').innerHTML = formatted;
        }
        updateTime();
        setInterval(updateTime, 1000);
    </script>
