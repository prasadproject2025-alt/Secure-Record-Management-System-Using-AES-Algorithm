<?php
// display_clients.php

session_start();
require 'db.php';
require 'cryptography.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['manager_id']) && !isset($_SESSION['employee_id'])) {
    header("Location: manager.php");
    exit();
}

// Fetch client records
$stmt = $pdo->prepare("SELECT * FROM clients");
$stmt->execute();
$clients = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Client Details</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .error {
            color: red;
            font-style: italic;
        }
    </style>
</head>
<body>
    <h1>Client Details</h1>

    <?php if (count($clients) > 0): ?>
        <div style="overflow-x: auto;">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Employee ID</th>
                    <th>Client ID</th>
                    <th>Name</th>
                    <th>Blood Type</th>
                    <th>Gender</th>
                    <th>Age</th>
                    <th>Date of Birth</th>
                    <th>Height</th>
                    <th>Weight</th>
                    <th>Company</th>
                    <th>Contract Start</th>
                    <th>Contract End</th>
                    <th>Contract Value</th>
                    <th>Phone No.</th>
                    <th>Emergency No.</th>
                    <th>Remarks</th>
                </tr>
                <?php foreach ($clients as $client): ?>
                    <tr>
                        <td><?= htmlspecialchars($client['id']) ?></td>
                        <td><?= htmlspecialchars($client['employee_id']) ?></td>
                        <td><?= htmlspecialchars($client['client_id']) ?></td>
                        <td><?php 
                            $decrypted = decrypt($client['name']);
                            echo $decrypted !== null ? htmlspecialchars($decrypted) : '<span class="error">Error decrypting</span>';
                        ?></td>
                        <td><?php 
                            $decrypted = decrypt($client['blood_type']);
                            echo $decrypted !== null ? htmlspecialchars($decrypted) : '<span class="error">Error decrypting</span>';
                        ?></td>
                        <td><?php 
                            $decrypted = decrypt($client['gender']);
                            echo $decrypted !== null ? htmlspecialchars($decrypted) : '<span class="error">Error decrypting</span>';
                        ?></td>
                        <td><?php 
                            echo $client['age'] !== null ? htmlspecialchars($client['age']) : '<span class="error">Error decrypting</span>';
                        ?></td>
                        <td><?php 
                            $decrypted = decrypt($client['dob']);
                            echo $decrypted !== null ? htmlspecialchars($decrypted) : '<span class="error">Error decrypting</span>';
                        ?></td>
                        <td><?php 
                            echo $client['height'] !== null ? htmlspecialchars($client['height']) : '<span class="error">Error decrypting</span>';
                        ?></td>
                        <td><?php
                            echo $client['weight']!== null ? htmlspecialchars($client['weight']) : '<span class="error">Error decrypting</span>';
                        ?></td>
                        <td><?php 
                            $decrypted = decrypt($client['company']);
                            echo $decrypted !== null ? htmlspecialchars($decrypted) : '<span class="error">Error decrypting</span>';
                        ?></td>
                        <td><?php 
                            echo $client['contract_start']!== null ? htmlspecialchars($client['contract_start']) : '<span class="error">Error decrypting</span>';
                        ?></td>
                        <td><?php 
                            echo $client['contract_end'] !== null ? htmlspecialchars($client['contract_end']) : '<span class="error">Error decrypting</span>';
                        ?></td>
                        <td><?php 
                            echo $client['contract_value'] !== null ? htmlspecialchars($client['contract_value']) : '<span class="error">Error decrypting</span>';
                        ?></td>
                        <td><?php 
                            $decrypted = decrypt($client['phone']);
                            echo $decrypted !== null ? htmlspecialchars($decrypted) : '<span class="error">Error decrypting</span>';
                        ?></td>
                        <td><?php 
                            $decrypted = decrypt($client['emergency_phone']);
                            echo $decrypted !== null ? htmlspecialchars($decrypted) : '<span class="error">Error decrypting</span>';
                        ?></td>
                        <td><?php 
                            $decrypted = decrypt($client['remarks']);
                            echo $decrypted !== null ? htmlspecialchars($decrypted) : '<span class="error">Error decrypting</span>';
                        ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php else: ?>
        <p>No clients found.</p>
    <?php endif; ?>

    <p><a href="manager_dashboard.php">Back to Dashboard</a></p>
</body>
</html>