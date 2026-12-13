<?php
// portal-build: 2026-12-03-a
@ini_set('display_errors', '0'); // a stray PHP notice must never corrupt the JSON this file returns

require 'db.php'; // Database connection
require_once 'auth.php';

mysqli_report(MYSQLI_REPORT_OFF); // failed queries return false instead of throwing (PHP 8.1+)

// Who is asking decides how much of the staff list they get - phone numbers are not public
$id = portal_identity($conn);
if ($id['role'] === null || $id['role'] === 'registrar') {
    header('Content-Type: application/json');
    echo json_encode(array());
    exit();
}

// Add the phone column to an older staff table - only if it is really missing
$col = $conn->query("SHOW COLUMNS FROM staff LIKE 'phone'");
if ($col && $col->num_rows === 0) {
    $conn->query("ALTER TABLE staff ADD COLUMN phone VARCHAR(20) DEFAULT NULL");
}

// admin: every staff | department and staff: their own department's staff
// student: only the staff in charge of their own class (name and phone, nothing else)
$where = "";
if ($id['role'] === 'department' || $id['role'] === 'staff') {
    $where = " WHERE department_name = '" . $conn->real_escape_string($id['dept']) . "'";
} elseif ($id['role'] === 'student') {
    $reg = $conn->real_escape_string($id['user']);
    $s = $conn->query("SELECT department_name, year_of_study, section FROM students WHERE reg_no = '$reg' LIMIT 1");
    $srow = $s ? $s->fetch_assoc() : null;
    if (!$srow) {
        header('Content-Type: application/json');
        echo json_encode(array());
        exit();
    }
    $where = " WHERE department_name = '" . $conn->real_escape_string($srow['department_name']) . "'"
           . " AND year_of_study = '" . $conn->real_escape_string($srow['year_of_study']) . "'"
           . " AND section = '" . $conn->real_escape_string($srow['section']) . "'";
}

$rows = [];
$result = $conn->query("SELECT username, staff_name, department_name, year_of_study, section, phone FROM staff" . $where);
if (!$result) {
    // phone column migration may not have taken - don't let that hide every staff member
    $result = $conn->query("SELECT username, staff_name, department_name, year_of_study, section FROM staff" . $where);
}
if ($result) {
    while ($row = $result->fetch_assoc()) {
        if (!array_key_exists('phone', $row)) { $row['phone'] = ''; }
        if ($id['role'] === 'student') { $row['username'] = ''; } // students don't need anyone's login name
        $rows[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($rows);
$conn->close();
?>
