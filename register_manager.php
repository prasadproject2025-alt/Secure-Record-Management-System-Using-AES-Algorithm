<?php
require 'db.php';
require 'cryptography.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the username and password from the form
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Encrypt the password using AES encryption
    $encrypted_password = encrypt($password);

    // Insert the manager's details into the database
    $stmt = $pdo->prepare("INSERT INTO managers (username, password) VALUES (:username, :password)");
    $stmt->execute([
        'username' => $username,
        'password' => $encrypted_password
    ]);

    echo "Manager registered successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Register Manager</title>
</head>
<body>
    <h1>Register Manager</h1>

    <form method="POST">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Register</button>
    </form>
    
    <p><a href="index.php">Back to Home</a></p>
</body>
</html>
