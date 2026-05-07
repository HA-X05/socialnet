<?php
// Configuration for database connection
$host = 'localhost';
$db   = 'socialnet';
$user = 'root';
$pass = ''; // Adjust as per your environment
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
     
     // Auto-migrate database: add missing columns if they don't exist
     try {
         $pdo->query("SELECT role, status FROM account LIMIT 1");
     } catch (\PDOException $e) {
         // Columns likely missing, let's add them
         if (strpos($e->getMessage(), 'Unknown column') !== false) {
             $pdo->exec("ALTER TABLE account ADD COLUMN role VARCHAR(20) DEFAULT 'user'");
             $pdo->exec("ALTER TABLE account ADD COLUMN status VARCHAR(20) DEFAULT 'pending'");
             // Setup default admin if it exists
             $pdo->exec("UPDATE account SET role = 'admin', status = 'active' WHERE username = 'admin'");
         }
     }
} catch (\PDOException $e) {
     // For production, log the error and show a generic message
     // die("Database connection failed.");
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper function to check if user is logged in
function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /socialnet/signin.php");
        exit();
    }
}

// Helper function to check if user is admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}
?>
