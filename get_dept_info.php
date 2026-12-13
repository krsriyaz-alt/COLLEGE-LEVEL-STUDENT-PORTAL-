<?php
// portal-build: 2026-12-03-a
@ini_set('display_errors', '0'); // a stray PHP notice must never corrupt the JSON this file returns

require 'db.php';
mysqli_report(MYSQLI_REPORT_OFF); // failed queries return false instead of throwing (PHP 8.1+)

$dept_name = $conn->real_escape_string($_GET['dept_name'] ?? '');

$out = array('hod_name' => '', 'staff_members' => '');

$result = $conn->query("SELECT hod_name, staff_members FROM department_info WHERE dept_name='$dept_name'");
if ($result && $result->num_rows > 0) {
    $out = $result->fetch_assoc();
}

// Manually-typed class incharge names (year3_sec_A_incharge ...) - merged in so the page can show them
$t = $conn->query("SHOW TABLES LIKE 'department_incharge'");
if ($t && $t->num_rows > 0) {
    $inc = $conn->query("SELECT field_key, field_value FROM department_incharge WHERE dept_name='$dept_name'");
    if ($inc) {
        while ($row = $inc->fetch_assoc()) {
            $out[$row['field_key']] = $row['field_value'];
        }
    }
}

header('Content-Type: application/json');
echo json_encode($out);
$conn->close();
?>
