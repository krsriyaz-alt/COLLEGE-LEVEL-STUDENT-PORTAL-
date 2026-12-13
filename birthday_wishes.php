<?php
// portal-build: 2026-12-03-a

// Sends today's birthday wishes automatically (one private announcement per student, once per year).
// Called by the dashboards when a teacher / admin opens them. Safe to call many times.
require 'db.php';
require_once 'auth.php';
mysqli_report(MYSQLI_REPORT_OFF);
@ini_set('display_errors', '0');
header('Content-Type: application/json');

$id = portal_identity($conn);
if (!in_array($id['role'], array('admin', 'department', 'staff'), true)) { echo json_encode(array('sent' => 0, 'today' => array())); exit(); }

$now  = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
$md   = $now->format('m-d');
$year = (int)$now->format('Y');

// Whose birthday is it today, inside what this person manages?
$where = "SUBSTRING(dob, 6, 5) = '$md' AND dob REGEXP '^[0-9]{4}-[0-9]{2}-[0-9]{2}'";
$sender_dept = 'ALL';
if ($id['role'] === 'department' || $id['role'] === 'staff') {
    $where .= " AND department_name = '" . $conn->real_escape_string($id['dept']) . "'";
    $sender_dept = $conn->real_escape_string($id['dept']);
}
if ($id['role'] === 'staff') {
    $where .= " AND year_of_study = '" . $conn->real_escape_string($id['year']) . "' AND section = '" . $conn->real_escape_string($id['section']) . "'";
}

$today = array();
$q = $conn->query("SELECT reg_no, name FROM students WHERE $where ORDER BY name ASC");
if ($q) { while ($r = $q->fetch_assoc()) { $today[] = $r; } }

$sent = 0;
if (count($today) > 0) {
    $conn->query("CREATE TABLE IF NOT EXISTS birthday_wishes_sent (reg_no VARCHAR(60) NOT NULL, wish_year INT NOT NULL, PRIMARY KEY (reg_no, wish_year))");
    $conn->query("CREATE TABLE IF NOT EXISTS announcements (id INT AUTO_INCREMENT PRIMARY KEY, subject VARCHAR(255) NOT NULL, message TEXT NOT NULL, target_users TEXT DEFAULT 'ALL', sender_dept VARCHAR(100) DEFAULT 'ALL', date TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
    foreach ($today as $s) {
        $reg = $conn->real_escape_string($s['reg_no']);
        // claim this student's wish for this year first - if someone else already did, skip (no double wishes)
        $claim = $conn->query("INSERT INTO birthday_wishes_sent (reg_no, wish_year) VALUES ('$reg', $year)");
        if ($claim !== true) { continue; }
        $first = trim(explode(' ', trim($s['name']))[0]);
        if ($first === '') { $first = 'Student'; }
        $subject = $conn->real_escape_string('Happy Birthday, ' . $first . '!');
        $msg = $conn->real_escape_string('Dear ' . $first . ', wishing you a very happy birthday! May this year bring you happiness, good health and great success. With best wishes from your college family.');
        $ok = $conn->query("INSERT INTO announcements (subject, message, target_users, sender_dept) VALUES ('$subject', '$msg', '$reg', '$sender_dept')");
        if ($ok === true) { $sent++; } else { $conn->query("DELETE FROM birthday_wishes_sent WHERE reg_no = '$reg' AND wish_year = $year"); }
    }
}
echo json_encode(array('sent' => $sent, 'today' => $today));
?>
