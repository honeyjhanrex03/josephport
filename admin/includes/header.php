<?php
// admin/includes/header.php
session_start();
require_once '../config/db.php';

// Authentication Check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login");
    exit;
}

// Get current page for active menu state
$current_page = basename($_SERVER['PHP_SELF'], '.php');
if ($current_page == 'index') $current_page = 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Joseph Renz Binondo</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="../assets/img/logo.png">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Orbitron:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Custom Admin CSS -->
    <link rel="stylesheet" href="assets/css/admin.css?v=<?= time() ?>">
</head>
<body>

    <!-- Mobile Header -->
    <div class="mobile-header">
        <h5 class="mb-0 text-white fw-bold" style="font-family: 'Orbitron', sans-serif; letter-spacing: 1px;">JRB ADMIN</h5>
        <button id="sidebarToggle" class="btn btn-outline-light border-0 px-2 py-1">
            <i class="fa-solid fa-bars fs-4"></i>
        </button>
    </div>

    <!-- Sidebar Overlay -->
    <div id="sidebarOverlay" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0,0,0,0.6); z-index: 1045; backdrop-filter: blur(2px);"></div>

    <!-- Sidebar -->
    <div class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-header">
            JRB ADMIN
        </div>
        <ul class="sidebar-menu">
            <li>
                <a href="index" class="<?= ($current_page == 'dashboard') ? 'active' : '' ?>">
                    <i class="fa-solid fa-chart-pie"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="profile" class="<?= ($current_page == 'profile') ? 'active' : '' ?>">
                    <i class="fa-solid fa-user-gear"></i> Profile & Settings
                </a>
            </li>
            <li>
                <a href="about" class="<?= ($current_page == 'about') ? 'active' : '' ?>">
                    <i class="fa-solid fa-address-card"></i> About
                </a>
            </li>
            <li>
                <a href="services" class="<?= ($current_page == 'services') ? 'active' : '' ?>">
                    <i class="fa-solid fa-layer-group"></i> Services
                </a>
            </li>
            <li>
                <a href="skills" class="<?= ($current_page == 'skills') ? 'active' : '' ?>">
                    <i class="fa-solid fa-star"></i> Skills
                </a>
            </li>
            <li>
                <a href="certificates" class="<?= ($current_page == 'certificates') ? 'active' : '' ?>">
                    <i class="fa-solid fa-certificate"></i> Certificates
                </a>
            </li>
            <li>
                <a href="portfolio" class="<?= ($current_page == 'portfolio') ? 'active' : '' ?>">
                    <i class="fa-solid fa-briefcase"></i> Portfolio
                </a>
            </li>
            <li>
                <a href="messages" class="<?= ($current_page == 'messages') ? 'active' : '' ?>">
                    <i class="fa-solid fa-envelope"></i> Messages
                </a>
            </li>
        </ul>
        <div class="sidebar-footer">
            <a href="login?action=logout" class="btn-logout">
                <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
            </a>
        </div>
    </div>

    <!-- Main Content Wrapper -->
    <div class="admin-main">
