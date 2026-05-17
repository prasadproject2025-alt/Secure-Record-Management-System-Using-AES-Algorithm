<?php
// employee.php

session_start();
require 'db.php';
require 'cryptography.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Fetch the employee data from the database
    $stmt = $pdo->prepare("SELECT * FROM employees WHERE username = :username");
    $stmt->execute(['username' => $username]);
    $employee = $stmt->fetch();

    if ($employee) {
        // Decrypt the password stored in the database
        $decrypted_password = decrypt($employee['password']);

        // Compare the decrypted password with the entered password
        if ($decrypted_password === $password) {
            $_SESSION['employee_id'] = $employee['id'];
            header("Location: add_client.php");  // Redirect to add_client.php
            exit();
        }
    }

    echo "Invalid login credentials.";
}
?>

<!-- Employee Login Form -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Employee Login</title>
</head>
<body>
    <h1>Employee Login</h1>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <p><a href="index.php">Back to Home</a></p>

</body>
</html>
