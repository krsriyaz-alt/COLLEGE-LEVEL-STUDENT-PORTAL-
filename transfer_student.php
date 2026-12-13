<?php
// portal-build: 2026-12-03-a

error_reporting(E_ALL); 
ini_set('display_errors', 0); 
require 'db.php'; // database connection
require_once 'auth.php';
require_once 'history.php';
mysqli_report(MYSQLI_REPORT_OFF); // failed queries return false instead of throwing (PHP 8.1+)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Only the admin can move students between departments
    $id = portal_identity($conn);
    if ($id['role'] !== 'admin') { portal_deny(); }
    try {
        // Front-end இல் இருந்து வரும் டேட்டாவை வாங்குதல்
        $reg_nos_json = $_POST['reg_nos'] ?? '';
        $new_dept = $conn->real_escape_string($_POST['new_dept'] ?? '');

        // டேட்டா சரியாக வந்திருக்கிறதா என செக் செய்தல்
        if (empty($reg_nos_json) || empty($new_dept)) {
            echo "Error: Missing data. Please select students and a department.";
            exit;
        }

        // The target department has to exist, so students are never moved into a typo
        $dchk = $conn->query("SELECT 1 FROM departments WHERE department_name = '$new_dept' LIMIT 1");
        if (!$dchk || $dchk->num_rows === 0) { echo "Error: That department does not exist."; $conn->close(); exit; }

        // JSON Array-ஐ PHP Array ஆக மாற்றுதல்
        $reg_nos_array = json_decode($reg_nos_json, true);

        if (!is_array($reg_nos_array) || count($reg_nos_array) === 0) {
            echo "Error: No valid students selected.";
            exit;
        }

        // SQL IN Clause-க்காக ரெஜிஸ்டர் நம்பர்களை பாதுகாப்பாக மாற்றுதல்
        $escaped_reg_nos = [];
        foreach ($reg_nos_array as $reg) {
            $escaped_reg_nos[] = "'" . $conn->real_escape_string($reg) . "'";
        }
        $in_clause = implode(',', $escaped_reg_nos);

        // டேட்டாபேஸில் டிபார்ட்மென்ட்டை அப்டேட் செய்தல்
        $sql = "UPDATE students SET department_name = '$new_dept' WHERE reg_no IN ($in_clause)";

        $before = array();
        $bq = $conn->query("SELECT reg_no, department_name FROM students WHERE reg_no IN ($in_clause)");
        if ($bq) { while ($b = $bq->fetch_assoc()) { $before[$b['reg_no']] = $b['department_name']; } }
        if ($conn->query($sql) === TRUE) {
            foreach ($before as $rn => $old_dept) { history_log($conn, $rn, 'transferred', array('department' => array($old_dept, $_POST['new_dept'])), $id); }
            echo "Success";
        } else {
            echo "Database Error: " . $conn->error;
        }

    } catch (Exception $e) {
        echo "System Error: " . $e->getMessage();
    }
} else {
    echo "Error: Invalid Request Method.";
}

$conn->close();
?>