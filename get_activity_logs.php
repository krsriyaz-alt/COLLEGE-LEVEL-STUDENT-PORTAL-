<?php
// portal-build: 2026-12-03-a
@ini_set('display_errors', '0'); // a stray PHP notice must never corrupt the JSON this file returns

require 'db.php'; // DB connection
require_once 'auth.php';
mysqli_report(MYSQLI_REPORT_OFF); // failed queries return false instead of throwing (PHP 8.1+)

// Auto-cleanup: delete activity logs older than 15 days
$conn->query("DELETE FROM activity_logs WHERE timestamp < (NOW() - INTERVAL 15 DAY)");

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
$username  = $id['user'];

// The staff table only exists once someone has created a staff login
$staffTable = false;
$t = $conn->query("SHOW TABLES LIKE 'staff'");
if ($t && $t->num_rows > 0) { $staffTable = true; }

$sql = null;

if ($user_type === 'staff') {
    // Staff: activity of students in their own class, plus their own logins. Never the admin feed.
    if ($dept_name !== '' && $year !== '' && $section !== '') {
        $d  = $conn->real_escape_string($dept_name);
        $y  = $conn->real_escape_string($year);
        $sc = $conn->real_escape_string($section);
        $u  = $conn->real_escape_string($username);
        $own = ($u !== '') ? " OR (a.user_type = 'Staff' AND a.user_id = '$u')" : "";
        $sql = "SELECT a.* FROM activity_logs a
                LEFT JOIN students s ON a.user_type = 'Student' AND a.user_id = s.reg_no
                WHERE (a.user_type = 'Student' AND s.department_name = '$d' AND s.year_of_study = '$y' AND s.section = '$sc')
                $own
                ORDER BY a.timestamp DESC LIMIT 50";
    }
} elseif ($user_type === 'department') {
    // Department: its students, its own login, and its staff logins. No department name = nothing.
    if ($dept_name !== '') {
        $d = $conn->real_escape_string($dept_name);
        $staffJoin  = $staffTable ? " LEFT JOIN staff st ON a.user_type = 'Staff' AND a.user_id = st.username" : "";
        $staffMatch = $staffTable ? " OR (a.user_type = 'Staff' AND st.department_name = '$d')" : "";
        $sql = "SELECT a.* FROM activity_logs a
                LEFT JOIN students s ON a.user_type = 'Student' AND a.user_id = s.reg_no
                LEFT JOIN departments d ON a.user_type = 'Department' AND a.user_id = d.username
                $staffJoin
                WHERE (a.user_type = 'Student' AND s.department_name = '$d')
                   OR (a.user_type = 'Department' AND d.department_name = '$d')
                   $staffMatch
                ORDER BY a.timestamp DESC LIMIT 50";
    }
} else {
    // Admin: everything
    $sql = "SELECT * FROM activity_logs ORDER BY timestamp DESC LIMIT 50";
}

$logs = [];
if ($sql !== null) {
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $logs[] = $row;
        }
    }
}

header('Content-Type: application/json');
echo json_encode($logs);
$conn->close();
?>
