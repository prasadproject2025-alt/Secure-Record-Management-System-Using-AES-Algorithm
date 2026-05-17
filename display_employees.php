<?php
// view_employees.php

session_start();
require 'db.php';
require 'cryptography.php'; // Include cryptography functions for decryption

if (!isset($_SESSION['manager_id'])) {
    header("Location: manager.php");  // Redirect to login if not logged in
    exit();
}

// Fetch all employee records
$stmt = $pdo->prepare("SELECT * FROM employees");
$stmt->execute();
$employees = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>View Employees</title>
</head>
<body>
    <h1>All Employees</h1>

    <?php if (count($employees) > 0): ?>
        <table>
            <tr>
                <th>Employee ID</th>
                <th>Username</th>
                <th>Password</th> <!-- Decrypted Password -->
            </tr>
            <?php foreach ($employees as $employee): ?>
                <tr>
                    <td><?= htmlspecialchars($employee['id']) ?></td>
                    <td><?= htmlspecialchars($employee['username']) ?></td>
                    <td>
                        <?php
                        // Decrypt the password
                        $decrypted_password = decrypt($employee['password']);
                        
                        if ($decrypted_password === false) {
                            echo "<strong>Error: Unable to decrypt the password.</strong>";
                        } else {
                            echo htmlspecialchars($decrypted_password);  // Display decrypted password
                        }
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>No employees found.</p>
    <?php endif; ?>

    <!-- Link back to manager dashboard -->
    <p><a href="manager_dashboard.php">Back to Dashboard</a></p>
</body>
</html>
