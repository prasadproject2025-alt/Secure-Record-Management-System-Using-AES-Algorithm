<?php
// manager_dashboard.php

session_start();
require 'db.php';

if (!isset($_SESSION['manager_id'])) {
    header("Location: manager.php");  // Redirect to login if not logged in
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Manager Dashboard</title>
</head>
<body>
    <h1>Manager Dashboard</h1>

    <!-- Link to add a new employee -->
    <p><a href="add_employee.php">Add New Employee</a></p>

    <!-- Link to view employees -->
    <p><a href="display_employees.php">View All Employees</a></p>

    <!-- Link to view clients -->
    <p><a href="display_clients.php">View All Clients</a></p>

    <!-- Link to logout -->
    <p><a href="index.php">Logout</a></p>
</body>
</html>
