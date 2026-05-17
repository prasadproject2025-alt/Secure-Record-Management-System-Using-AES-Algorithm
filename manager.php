<?php
// manager.php

session_start();
require 'db.php';
require 'cryptography.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Fetch the manager data from the database
    $stmt = $pdo->prepare("SELECT * FROM managers WHERE username = :username");
    $stmt->execute(['username' => $username]);
    $manager = $stmt->fetch();

    if ($manager) {
        // Decrypt the password stored in the database
        $decrypted_password = decrypt($manager['password']);

        // Compare the decrypted password with the entered password
        if ($decrypted_password === $password) {
            $_SESSION['manager_id'] = $manager['id'];
            header("Location: manager_dashboard.php");  // Redirect to manager dashboard
            exit();
        }
    }

    echo "Invalid login credentials.";
}
?>

<!-- Manager Login Form -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Manager Login</title>
</head>
<body>
    <h1>Manager Login</h1>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <p><a href="index.php">Back to Home</a></p>

</body>
</html>
