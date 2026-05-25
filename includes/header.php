<?php
// includes/header.php
// Get current page without .php extension for active state mapping
$current_page = basename($_SERVER['PHP_SELF'], '.php');
if ($current_page == 'index') $current_page = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Joseph Renz Binondo | Portfolio</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/img/logo.png">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg fixed-top custom-navbar">
        <div class="container">
            <a class="navbar-brand" href="./">
                <img src="assets/img/logo.png" alt="JRB Logo" style="height: 40px; width: auto; border-radius: 4px;">
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fa-solid fa-bars text-white fs-4"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link <?= ($current_page == '') ? 'active' : '' ?>" href="./">HOME</a></li>
                    <li class="nav-item"><a class="nav-link <?= ($current_page == 'about') ? 'active' : '' ?>" href="about">ABOUT</a></li>
                    <li class="nav-item"><a class="nav-link <?= ($current_page == 'services') ? 'active' : '' ?>" href="services">SERVICES</a></li>
                    <li class="nav-item"><a class="nav-link <?= ($current_page == 'skills') ? 'active' : '' ?>" href="skills">SKILLS</a></li>
                    <li class="nav-item"><a class="nav-link <?= ($current_page == 'certificates') ? 'active' : '' ?>" href="certificates">CERTIFICATES</a></li>
                    <li class="nav-item"><a class="nav-link <?= ($current_page == 'portfolio') ? 'active' : '' ?>" href="portfolio">PORTFOLIO</a></li>
                </ul>
                <div class="d-none d-lg-block">
                    <a href="contact" class="btn-premium py-2 px-4" style="font-size: 0.8rem;">Contact</a>
                </div>
            </div>
        </div>
    </nav>
    <div class="navbar-spacer"></div>
    <main class="page-transition">
