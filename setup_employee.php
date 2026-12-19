<?php
// ONE-TIME SETUP: run once, then DELETE this file from the project.
require_once "db.php";
$username = "missioncontrol";
$password = "Mars@2026!";
$employeeId = 1;

$check = $conn->prepare("SELECT employee_id FROM Employees WHERE employee_id = ?");
$check->bind_param("i", $employeeId);
$check->execute();
if ($check->get_result()->num_rows === 0) {
    exit("Employee ID 1 was not found in the Employees table.");
}

$exists = $conn->prepare("SELECT user_id FROM employee_users WHERE username = ?");
$exists->bind_param("s", $username);
$exists->execute();
if ($exists->get_result()->num_rows > 0) {
    exit("The demonstration account already exists. You can log in.");
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$insert = $conn->prepare(
    "INSERT INTO employee_users (username, password_hash, employee_id) VALUES (?, ?, ?)"
);
$insert->bind_param("ssi", $username, $hash, $employeeId);
$insert->execute();

echo "<h2>Demo account created.</h2>";
echo "<p>User ID: missioncontrol</p><p>Password: Mars@2026!</p>";
echo "<p><strong>Delete setup_employee.php now.</strong></p>";
echo '<a href="login.php">Go to login</a>';
?>