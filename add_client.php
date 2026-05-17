<?php
// add_client.php

session_start();
require 'db.php';
require 'cryptography.php'; // Include the cryptography functions

if (!isset($_SESSION['employee_id'])) {
    header("Location: employee.php");  // Redirect if not logged in
    exit();
}

// Handle adding client records (Encrypting each field before inserting into the database)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employee_id = $_SESSION['employee_id']; // Assuming the employee is logged in
    $client_id = $_POST['client_id'];
    $name = $_POST['name'];
    $blood_type = $_POST['blood_type'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $dob = $_POST['dob'];
    $height = $_POST['height'];
    $weight = $_POST['weight'];
    $company = $_POST['company'];
    $contract_start = $_POST['contract_start'];
    $contract_end = $_POST['contract_end'];
    $contract_value = $_POST['contract_value'];
    $phone = $_POST['phone'];
    $emergency_phone = $_POST['emergency_phone'];
    $remarks = $_POST['remarks'];

    // Encrypt client details
    $encrypted_name = encrypt($name);
    $encrypted_blood_type = encrypt($blood_type);
    $encrypted_gender = encrypt($gender);
    $encrypted_dob = encrypt($dob);
    $encrypted_company = encrypt($company);
    $encrypted_phone = encrypt($phone);
    $encrypted_emergency_phone = encrypt($emergency_phone);
    $encrypted_remarks = encrypt($remarks);

    // Insert into clients table with encrypted client details
    $stmt = $pdo->prepare("INSERT INTO clients (employee_id, client_id, name, blood_type, gender, age, dob, height, weight, company, contract_start, contract_end, contract_value, phone, emergency_phone, remarks) 
                           VALUES (:employee_id, :client_id, :name, :blood_type, :gender, :age, :dob, :height, :weight, :company, :contract_start, :contract_end, :contract_value, :phone, :emergency_phone, :remarks)");
    $stmt->execute([
        'employee_id' => $employee_id,
        'client_id' => $client_id,
        'name' => $encrypted_name,
        'blood_type' => $encrypted_blood_type,
        'gender' => $encrypted_gender,
        'age' => $age,
        'dob' => $encrypted_dob,
        'height' => $height,
        'weight' => $weight,
        'company' => $encrypted_company,
        'contract_start' => $contract_start,
        'contract_end' => $contract_end,
        'contract_value' => $contract_value,
        'phone' => $encrypted_phone,
        'emergency_phone' => $encrypted_emergency_phone,
        'remarks' => $encrypted_remarks
    ]);

    echo "Client added successfully!";
}
?>

<!-- Add Client Form -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Add Client</title>
</head>
<body>
    <h1>Add Client</h1>
    <form method="POST">
        <input type="text" name="client_id" placeholder="Client ID" required>
        <input type="text" name="name" placeholder="Client Name" required>
        <input type="text" name="blood_type" placeholder="Blood Type">
        <input type="text" name="gender" placeholder="Gender">
        <input type="number" name="age" placeholder="Age" required>
        <input type="date" name="dob" placeholder="Date of Birth">
        <input type="number" name="height" step="0.1" placeholder="Height">
        <input type="number" name="weight" step="0.1" placeholder="Weight">
        <input type="text" name="company" placeholder="Company">
        <input type="date" name="contract_start" placeholder="Contract Start Date">
        <input type="date" name="contract_end" placeholder="Contract End Date">
        <input type="number" name="contract_value" placeholder="Contract Value">
        <input type="text" name="phone" placeholder="Phone">
        <input type="text" name="emergency_phone" placeholder="Emergency Phone">
        <textarea name="remarks" placeholder="Remarks"></textarea>
        <button type="submit">Add Client</button>
    </form>
    <p><a href="index.php">Back to Home</a></p>

</body>
</html>
