<?php
// portal-build: 2026-12-03-a

require 'db.php'; // DB connection
require_once 'auth.php';
mysqli_report(MYSQLI_REPORT_OFF); // failed queries return false instead of throwing (PHP 8.1+)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Only admin, department and staff may resolve requests - and only requests from students in their own scope
    $id = portal_identity($conn);
    if (!in_array($id['role'], array('admin', 'department', 'staff'), true)) { portal_deny(); }

    $req_id = intval($_POST['id'] ?? 0);

    $r = $conn->query("SELECT s.department_name, s.year_of_study, s.section
                       FROM student_requests q LEFT JOIN students s ON q.reg_no = s.reg_no
                       WHERE q.id = $req_id LIMIT 1");
    $row = $r ? $r->fetch_assoc() : null;
    if (!$row) { echo "Error: Request not found."; $conn->close(); exit(); }
    if (!portal_student_in_scope($id, $row)) {
        portal_deny('Error: You can only resolve requests from your own ' . ($id['role'] === 'staff' ? 'class.' : 'department.'));
    }

    $sql = "DELETE FROM student_requests WHERE id = $req_id";

    if ($conn->query($sql) === TRUE) {
        echo "Success";
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>
