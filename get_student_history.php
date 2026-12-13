<?php
// portal-build: 2026-12-03-a

// Returns the change history of ONE student (newest first) - only to people allowed to manage that student.
require 'db.php';
require_once 'auth.php';
mysqli_report(MYSQLI_REPORT_OFF);
@ini_set('display_errors', '0');
header('Content-Type: application/json');

$id = portal_identity($conn);
if (!in_array($id['role'], array('admin', 'department', 'staff'), true)) { echo '[]'; exit(); }

$reg_raw = isset($_GET['reg_no']) ? trim($_GET['reg_no']) : '';
if ($reg_raw === '') { echo '[]'; exit(); }
$reg = $conn->real_escape_string($reg_raw);

$s = $conn->query("SELECT department_name, year_of_study, section FROM students WHERE reg_no = '$reg' LIMIT 1");
$row = $s ? $s->fetch_assoc() : null;
if ($row) {
    if (!portal_student_in_scope($id, $row)) { echo '[]'; exit(); }
} else {
    // a student who has been deleted: only the admin may still read the trail
    if ($id['role'] !== 'admin') { echo '[]'; exit(); }
}

$out = array();
$r = $conn->query("SELECT id, changed_by, role, action, details, changed_at FROM student_history WHERE reg_no = '$reg' ORDER BY id DESC LIMIT 60");
if ($r) {
    while ($h = $r->fetch_assoc()) {
        $h['details'] = json_decode($h['details'], true);
        $out[] = $h;
    }
}
echo json_encode($out);
?>
