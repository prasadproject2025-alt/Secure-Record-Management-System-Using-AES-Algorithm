<?php
// db.php - Database connection

// Database connection details
$host = 'localhost';
$dbname = 'employeemanagement';
$username = 'root';  // Or your database username
$password = '';      // Or your database password

// Create PDO instance
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
