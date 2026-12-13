<?php
// portal-build: 2026-12-03-a

require 'db.php'; // Database connection
require_once 'auth.php';
mysqli_report(MYSQLI_REPORT_OFF); // failed queries return false instead of throwing (PHP 8.1+)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Only the admin can create departments
    $id = portal_identity($conn);
    if ($id['role'] !== 'admin') { portal_deny(); }

    $dept_name = $conn->real_escape_string($_POST['dept_name'] ?? '');
    $dept_user = $conn->real_escape_string($_POST['dept_user'] ?? '');
    $dept_email = $conn->real_escape_string($_POST['dept_email'] ?? '');
    if ($dept_name === '' || $dept_user === '' || ($_POST['dept_pass'] ?? '') === '') {
        echo "Error: Please fill in the department name, username and password.";
        $conn->close();
        exit();
    }
    $dept_pass = password_hash($_POST['dept_pass'], PASSWORD_DEFAULT);

    // Check whether this username already exists
    $check = $conn->query("SELECT * FROM departments WHERE username = '$dept_user'");

    if ($check && $check->num_rows > 0) {
        echo "Error: This Login Username already exists. Please choose a different one.";
    } else {
        $sql = "INSERT INTO departments (username, password, department_name, email) VALUES ('$dept_user', '$dept_pass', '$dept_name', '$dept_email')";
        if ($conn->query($sql) === TRUE) {
            echo "Success";
        } else {
            echo "Error: Could not create department - " . $conn->error;
        }
    }
}
$conn->close();
?>
