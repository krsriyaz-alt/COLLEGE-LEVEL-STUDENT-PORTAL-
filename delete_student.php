<?php
// portal-build: 2026-12-03-a

require 'db.php';
require_once 'auth.php';
require_once 'history.php';
mysqli_report(MYSQLI_REPORT_OFF); // failed queries return false instead of throwing (PHP 8.1+)

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reg_no'])) {
    // Only admin, department and staff may delete - and only students inside their own scope
    $id = portal_identity($conn);
    if (!in_array($id['role'], array('admin', 'department', 'staff'), true)) { portal_deny(); }

    $reg_no = $conn->real_escape_string($_POST['reg_no']);

    $r = $conn->query("SELECT name, department_name, year_of_study, section FROM students WHERE reg_no='$reg_no' LIMIT 1");
    $row = $r ? $r->fetch_assoc() : null;
    if (!$row) { echo "Error: Student not found."; exit(); }
    if (!portal_student_in_scope($id, $row)) {
        portal_deny('Error: You can only delete students from your own ' . ($id['role'] === 'staff' ? 'class.' : 'department.'));
    }

    // Their profile-change requests go with them, so no orphaned requests stay in the Requests list
    $conn->query("DELETE FROM student_requests WHERE reg_no='$reg_no'");

    $sql = "DELETE FROM students WHERE reg_no='$reg_no'";

    if ($conn->query($sql) === TRUE) {
        history_log($conn, $_POST['reg_no'], 'deleted', array('name' => $row['name'], 'department' => $row['department_name'], 'year' => $row['year_of_study'], 'section' => $row['section']), $id);
        echo "Success";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
