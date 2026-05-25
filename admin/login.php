<?php
session_start();
require_once '../config/db.php';

// Setup default admin if not exists
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS admin_users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL
    )");
    
    $stmt = $pdo->query("SELECT COUNT(*) FROM admin_users");
    if ($stmt->fetchColumn() == 0) {
        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->exec("INSERT INTO admin_users (username, password) VALUES ('admin', '$hash')");
    }
} catch(PDOException $e) {}

// Handle Logout
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: login?logged_out=1");
    exit;
}

// Redirect to dashboard if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: index");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    
    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $admin['username'];
        $login_success = true;
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Joseph Renz Binondo</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="../assets/img/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --color-dark: #0a0a0a;
            --color-mid: #1a1a1a;
            --color-light: #d4d4d4;
            --color-white: #ffffff;
        }
        body {
            background-color: var(--color-dark);
            color: var(--color-light);
            font-family: 'Inter', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: linear-gradient(145deg, rgba(30,30,30,0.8) 0%, rgba(15,15,15,0.95) 100%);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.5);
            backdrop-filter: blur(10px);
        }
        .form-control {
            background-color: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: var(--color-white);
            padding: 12px 15px;
        }
        .form-control:focus {
            background-color: rgba(255,255,255,0.08);
            border-color: var(--color-light);
            color: var(--color-white);
            box-shadow: none;
        }
        .btn-login {
            background-color: var(--color-white);
            color: var(--color-dark);
            font-weight: 600;
            padding: 12px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background-color: var(--color-light);
            transform: translateY(-2px);
        }
        .logo-container {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo-container img {
            height: 60px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="login-card animate-fade-up">
    <div class="logo-container">
        <img src="../assets/img/logo.png" alt="Logo">
        <h4 class="text-white mt-3 fw-bold">Admin Portal</h4>
        <p class="text-light small mb-0 opacity-75">Sign in to manage your portfolio</p>
    </div>
    
    <?php if(isset($login_success)): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Welcome Back!',
                    text: 'Access granted. Redirecting to dashboard...',
                    background: '#1E1E1E',
                    color: '#fff',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href='';
                });
            });
        </script>
    <?php endif; ?>
    
    <?php if(isset($_GET['logged_out'])): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Logged Out',
                    text: 'You have been successfully logged out.',
                    background: '#1E1E1E',
                    color: '#fff',
                    confirmButtonColor: '#D4D4D4'
                }).then(() => {
                    window.history.replaceState({}, document.title, "login");
                });
            });
        </script>
    <?php endif; ?>
    
    <?php if($error): ?>
        <div class="alert alert-danger border-0 bg-danger bg-opacity-25 text-danger py-2 small text-center rounded">
            <i class="fa-solid fa-triangle-exclamation me-2"></i><?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label text-light small fw-semibold">Username</label>
            <div class="input-group">
                <span class="input-group-text bg-transparent border-end-0 border-secondary"><i class="fa-solid fa-user text-light opacity-50"></i></span>
                <input type="text" name="username" class="form-control border-start-0" required autofocus placeholder="Enter username">
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label text-light small fw-semibold">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-transparent border-end-0 border-secondary"><i class="fa-solid fa-lock text-light opacity-50"></i></span>
                <input type="password" name="password" class="form-control border-start-0" required placeholder="Enter password">
            </div>
        </div>
        <button type="submit" name="login" class="btn btn-login w-100">Sign In</button>
    </form>
</div>

</body>
</html>
