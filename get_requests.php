<?php
// portal-build: 2026-12-03-a
@ini_set('display_errors', '0'); // a stray PHP notice must never corrupt the JSON this file returns

require 'db.php'; // DB connection
require_once 'auth.php';
mysqli_report(MYSQLI_REPORT_OFF); // failed queries return false instead of throwing (PHP 8.1+)

// Who is asking comes from the login session, not from what the browser claims
$id = portal_identity($conn);
if (!in_array($id['role'], array('admin', 'department', 'staff'), true)) {
    header('Content-Type: application/json');
    echo json_encode(array());
    exit();
}
$user_type = $id['role'];
$dept_name = $id['dept'];
$year      = $id['year'];
$section   = $id['section'];

$sql = null;

if ($user_type === 'staff') {
    // Staff: only requests from students in their own class (dept + year + section).
    // If any part of the class is missing, show nothing - never fall through to the admin view.
    if ($dept_name !== '' && $year !== '' && $section !== '') {
        $d  = $conn->real_escape_string($dept_name);
        $y  = $conn->real_escape_string($year);
        $sc = $conn->real_escape_string($section);
        $sql = "SELECT r.*, s.department_name FROM student_requests r
                LEFT JOIN students s ON r.reg_no = s.reg_no
                WHERE s.department_name = '$d' AND s.year_of_study = '$y' AND s.section = '$sc'
                ORDER BY r.id DESC";
    }
} elseif ($user_type === 'department') {
    // Department: whole department only. A department login with no department name gets nothing.
    if ($dept_name !== '') {
        $d = $conn->real_escape_string($dept_name);
        $sql = "SELECT r.*, s.department_name FROM student_requests r
                LEFT JOIN students s ON r.reg_no = s.reg_no
                WHERE s.department_name = '$d'
                ORDER BY r.id DESC";
    }
} else {
    // Admin: everything (department name included)
    $sql = "SELECT r.*, s.department_name FROM student_requests r
            LEFT JOIN students s ON r.reg_no = s.reg_no
            ORDER BY r.id DESC";
}

$requests = array();
if ($sql !== null) {
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $requests[] = $row;
        }
    }
}

header('Content-Type: application/json');
echo json_encode($requests);
$conn->close();
?>
