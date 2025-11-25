<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

// Check if an admin already exists
$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'");
$adminCount = $stmt->fetchColumn();

if ($adminCount > 0) {
    die("An admin account already exists. Setup script locked.");
}

// Create default admin
$username = 'admin';
$password = 'admin123'; // Default password
$email = 'admin@example.com';
$role = 'admin';

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute([$username, $email, $hashed_password, $role]);
    echo "<h1>Admin Account Created!</h1>";
    echo "<p>Username: <strong>admin</strong></p>";
    echo "<p>Password: <strong>admin123</strong></p>";
    echo "<p><a href='admin/index.php'>Go to Admin Login</a></p>";
    echo "<p><strong>IMPORTANT: Please delete this file (setup_admin.php) after using it!</strong></p>";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
