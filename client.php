<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_id = $_POST['client_id'];

    $stmt = $pdo->prepare("SELECT * FROM clients WHERE client_id = :client_id");
    $stmt->execute(['client_id' => $client_id]);
    $client = $stmt->fetch();

    if ($client) {
        $_SESSION['client_id'] = $client['id'];
        $_SESSION['client_details'] = $client;
        header("Location: display_clients.php");
        exit();
    } else {
        echo "Invalid client ID.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Client Login</title>
</head>
<body>
    <h1>Client Login</h1>
    <form method="POST">
        <input type="text" name="client_id" placeholder="Client ID" required>
        <button type="submit">Login</button>
    </form>
    <p><a href="index.php">Back to Home</a></p>

</body>
</html>
