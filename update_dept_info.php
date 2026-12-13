<?php
// portal-build: 2026-12-03-a

require 'db.php'; // Database connection
require_once 'auth.php';
mysqli_report(MYSQLI_REPORT_OFF); // failed queries return false instead of throwing (PHP 8.1+)

// Admin can edit any department; a department can edit only its own. Nobody else.
$id = portal_identity($conn);
if (!in_array($id['role'], array('admin', 'department'), true)) { portal_deny(); }

$raw_dept = trim($_POST['dept_name'] ?? '');
if ($id['role'] === 'department' && $raw_dept !== $id['dept']) {
    portal_deny('Error: You can only edit your own department.');
}

$dept_name = $conn->real_escape_string($raw_dept);
$field_type = $_POST['field_type'] ?? '';   // 'hod', 'staff', or a class incharge key like year3_sec_A_incharge
$field_value = $conn->real_escape_string($_POST['field_value'] ?? '');

if ($dept_name === '') { echo "Error"; $conn->close(); exit(); }

if ($field_type === 'hod') {
    $sql = "INSERT INTO department_info (dept_name, hod_name) VALUES ('$dept_name', '$field_value') ON DUPLICATE KEY UPDATE hod_name='$field_value'";
} else if ($field_type === 'staff') {
    $sql = "INSERT INTO department_info (dept_name, staff_members) VALUES ('$dept_name', '$field_value') ON DUPLICATE KEY UPDATE staff_members='$field_value'";
} else if (preg_match('/^year[0-9]+_sec_[A-Za-z0-9]+_incharge$/', $field_type)) {
    // A class's manually-typed incharge name has its own place. It used to be written into the
    // department's staff roster by mistake, wiping out the roster names.
    $conn->query("CREATE TABLE IF NOT EXISTS department_incharge (dept_name VARCHAR(100) NOT NULL, field_key VARCHAR(100) NOT NULL, field_value VARCHAR(255) DEFAULT NULL, PRIMARY KEY (dept_name, field_key))");
    $key = $conn->real_escape_string($field_type);
    $sql = "INSERT INTO department_incharge (dept_name, field_key, field_value) VALUES ('$dept_name', '$key', '$field_value') ON DUPLICATE KEY UPDATE field_value='$field_value'";
} else {
    echo "Error";
    $conn->close();
    exit();
}

if ($conn->query($sql) === TRUE) {
    echo "Success";
} else {
    echo "Error";
}
$conn->close();
?>
