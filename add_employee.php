<?php
session_start();
require 'db.php';
require 'cryptography.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check if username already exists
    $stmt = $pdo->prepare("SELECT * FROM employees WHERE username = :username");
    $stmt->execute(['username' => $username]);
    $existingUser = $stmt->fetch();

    if ($existingUser) {
        echo "Username already exists. Please choose a different username.";
    } else {
        // If username does not exist, insert the new employee
        $encryptedPassword = encrypt($password); // Encrypt the password before inserting

        $stmt = $pdo->prepare("INSERT INTO employees (username, password) VALUES (:username, :password)");
        $stmt->execute(['username' => $username, 'password' => $encryptedPassword]);

        echo "Employee added successfully.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Add Employee</title>
</head>
<body>
    <h1>Add Employee</h1>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Add Employee</button>
    </form>
    <p><a href="index.php">Back to Home</a></p>

</body>
</html>
