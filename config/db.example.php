<?php
// Environment-aware Database Configuration
$is_production = ($_SERVER['HTTP_HOST'] !== 'localhost' && $_SERVER['HTTP_HOST'] !== '127.0.0.1');

if ($is_production) {
    // Production / InfinityFree Credentials
    $host = 'sqlXXX.infinityfree.com';
    $dbname = 'if0_XXXXXXXX_joseph_portfolio';
    $username = 'if0_XXXXXXXX';
    $password = 'YOUR_DB_PASSWORD';
} else {
    // Local Development (XAMPP)
    $host = 'localhost';
    $dbname = 'joseph_portfolio';
    $username = 'root';
    $password = '';
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("ERROR: Could not connect to the database. Error: " . $e->getMessage());
}
?>
