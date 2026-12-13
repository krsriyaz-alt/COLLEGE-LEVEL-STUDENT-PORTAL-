<?php
// portal-build: 2026-12-03-a

require 'db.php'; // DB connection
require_once 'auth.php';
mysqli_report(MYSQLI_REPORT_OFF); // failed queries return false instead of throwing (PHP 8.1+)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // A request can only be sent by the logged-in student, about their own profile
    $id = portal_identity($conn);
    if ($id['role'] !== 'student') { portal_deny(); }

    $reg_no = $conn->real_escape_string($id['user']);
    $name = $conn->real_escape_string($_POST['name'] ?? '');
    $message = $conn->real_escape_string($_POST['message'] ?? '');

    $sql = "INSERT INTO student_requests (reg_no, name, message) VALUES ('$reg_no', '$name', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "Success";
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>
