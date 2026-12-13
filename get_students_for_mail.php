<?php
// portal-build: 2026-12-03-a

error_reporting(E_ALL);
ini_set('display_errors', 0);
require 'db.php';
require_once 'auth.php';
mysqli_report(MYSQLI_REPORT_OFF); // failed queries return false instead of throwing (PHP 8.1+)

header('Content-Type: application/json');

// Who is asking comes from the login session, not from what the browser claims
$id = portal_identity($conn);
if (!in_array($id['role'], array('admin', 'department', 'staff'), true)) {
    echo json_encode(array());
    exit();
}
$user_type = $id['role'];
$dept_name = $id['dept'];
$year      = $id['year'];
$section   = $id['section'];

// Student list for the announcement recipient picker
$sql = "SELECT reg_no, name, department_name, batch_year, photo_path, email FROM students WHERE 1=1";
$allowed = true;

if ($user_type === 'staff') {
    // Staff: only their own class. Missing class info = empty list (never everyone).
    if ($dept_name !== '' && $year !== '' && $section !== '') {
        $sql .= " AND department_name = '" . $conn->real_escape_string($dept_name) . "'"
              . " AND year_of_study = '" . $conn->real_escape_string($year) . "'"
              . " AND section = '" . $conn->real_escape_string($section) . "'";
    } else {
        $allowed = false;
    }
} elseif ($user_type === 'department') {
    // Department: only their department. No department name = empty list.
    if ($dept_name !== '') {
        $sql .= " AND department_name = '" . $conn->real_escape_string($dept_name) . "'";
    } else {
        $allowed = false;
    }
}

$sql .= " ORDER BY reg_no ASC";

$students = [];
if ($allowed) {
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            if (empty($row['photo_path'])) {
                $row['photo_path'] = 'https://via.placeholder.com/40';
            }
            $students[] = $row;
        }
    }
}

echo json_encode($students);
$conn->close();
?>
