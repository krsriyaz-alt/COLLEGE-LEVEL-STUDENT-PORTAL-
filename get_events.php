<?php
// portal-build: 2026-12-03-a

// The events THIS person is allowed to see.
//   admin: everything | department + staff: college events + their own department's events
//   student: college events + their own department's events | anyone else: nothing
require 'db.php';
require_once 'auth.php';
require_once 'events.php';
mysqli_report(MYSQLI_REPORT_OFF);
@ini_set('display_errors', '0');
header('Content-Type: application/json');

$id = portal_identity($conn);
$dept = '';
if ($id['role'] === 'department' || $id['role'] === 'staff') {
    $dept = $id['dept'];
} elseif ($id['role'] === 'student') {
    $reg = $conn->real_escape_string($id['user']);
    $s = $conn->query("SELECT department_name FROM students WHERE reg_no = '$reg' LIMIT 1");
    $row = $s ? $s->fetch_assoc() : null;
    $dept = $row ? trim((string)$row['department_name']) : '';
} elseif ($id['role'] !== 'admin') {
    echo '[]'; exit();
}

events_ensure($conn);
$today = events_ist()->format('Y-m-d');
$from  = events_ist('now - 60 days')->format('Y-m-d');

$where = "event_date >= '" . $conn->real_escape_string($from) . "'";
if ($id['role'] !== 'admin') {
    $where .= " AND (scope = 'college'";
    if ($dept !== '') { $where .= " OR (scope = 'department' AND department_name = '" . $conn->real_escape_string($dept) . "')"; }
    $where .= ")";
}

$out = array();
$r = $conn->query("SELECT * FROM events WHERE $where ORDER BY event_date ASC, event_time ASC, id ASC LIMIT 200");
if ($r) {
    while ($e = $r->fetch_assoc()) {
        $e['can_edit']  = events_can_edit($id, $e);
        $e['upcoming']  = ($e['event_date'] >= $today);
        $out[] = $e;
    }
}
echo json_encode($out);
?>
