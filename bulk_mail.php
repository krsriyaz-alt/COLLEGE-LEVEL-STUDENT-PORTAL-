<?php
// portal-build: 2026-12-03-a

error_reporting(E_ALL);
ini_set('display_errors', 0); // never show PHP errors to the browser
session_start();

require_once 'db.php';
require_once 'auth.php';
mysqli_report(MYSQLI_REPORT_OFF); // failed queries return false instead of throwing (PHP 8.1+)

if (!$conn) { die("Error: Database Connection Failed!"); }

if (!isset($_POST['subject']) || !isset($_POST['message'])) {
    die("Error: Subject or message is missing.");
}

$subject = mysqli_real_escape_string($conn, $_POST['subject']);
$message = mysqli_real_escape_string($conn, $_POST['message']);
$recipient_type = isset($_POST['recipient_type']) ? $_POST['recipient_type'] : 'all';

// Who is sending comes from the login session, not from what the browser claims
$id = portal_identity($conn);
if (!in_array($id['role'], array('admin', 'department', 'staff'), true)) {
    die("Error: Your login has expired or you are not allowed to send announcements. Please log in again.");
}
$user_type = $id['role'];
$dept_name = $id['dept'];
$year      = $id['year'];
$section   = $id['section'];

$sender_dept = 'ALL'; // admin announcements are recorded as 'ALL'
if (($user_type === 'department' || $user_type === 'staff') && $dept_name !== '') {
    $sender_dept = mysqli_real_escape_string($conn, $dept_name);
}

// Staff must never broadcast outside their own class. Work out the class roster on the server.
$class_regs = null;
if ($user_type === 'staff') {
    if ($dept_name === '' || $year === '' || $section === '') {
        die("Error: Your class (department, year, section) could not be identified.");
    }
    $d  = $conn->real_escape_string($dept_name);
    $y  = $conn->real_escape_string($year);
    $sc = $conn->real_escape_string($section);
    $class_regs = array();
    $r = $conn->query("SELECT reg_no FROM students WHERE department_name = '$d' AND year_of_study = '$y' AND section = '$sc'");
    if ($r) { while ($row = $r->fetch_assoc()) { $class_regs[] = $row['reg_no']; } }
    if (count($class_regs) === 0) {
        die("Error: There are no students in your class to send this to.");
    }
}

$target_users = 'ALL';
if ($recipient_type === 'selective') {
    if (isset($_POST['selected_ids'])) {
        $selected = json_decode($_POST['selected_ids'], true);
        if (is_array($selected) && count($selected) > 0) {
            if ($class_regs !== null) {
                // staff: keep only students who are really in their class
                $selected = array_values(array_intersect($selected, $class_regs));
                if (count($selected) === 0) { die("Error: No students selected from your class!"); }
            }
            $sanitized = array_map(function($id) use ($conn) { return mysqli_real_escape_string($conn, $id); }, $selected);
            $target_users = implode(",", $sanitized);
        } else {
            die("Error: No students selected!");
        }
    }
} elseif ($class_regs !== null) {
    // staff + "all": means "all students in MY class", never the whole college
    $target_users = implode(",", array_map(function($id) use ($conn) { return mysqli_real_escape_string($conn, $id); }, $class_regs));
}

// Make sure the announcements table (and its columns) exist
$conn->query("CREATE TABLE IF NOT EXISTS announcements (id INT AUTO_INCREMENT PRIMARY KEY, subject VARCHAR(255) NOT NULL, message TEXT NOT NULL, target_users TEXT DEFAULT 'ALL', sender_dept VARCHAR(100) DEFAULT 'ALL', date TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");

$check_col = $conn->query("SHOW COLUMNS FROM announcements LIKE 'target_users'");
if($check_col && $check_col->num_rows == 0){
    $conn->query("ALTER TABLE announcements ADD COLUMN target_users TEXT DEFAULT 'ALL'");
}
$check_dept_col = $conn->query("SHOW COLUMNS FROM announcements LIKE 'sender_dept'");
if($check_dept_col && $check_dept_col->num_rows == 0){
    $conn->query("ALTER TABLE announcements ADD COLUMN sender_dept VARCHAR(100) DEFAULT 'ALL'");
}

$sql = "INSERT INTO announcements (subject, message, target_users, sender_dept) VALUES ('$subject', '$message', '$target_users', '$sender_dept')";

if ($conn->query($sql) === TRUE) {
    if ($recipient_type === 'selective') {
        echo "Success: Announcement sent to Selected Students only! ✅";
    } elseif ($user_type === 'staff') {
        echo "Success: Announcement sent to all students in your class! ✅";
    } elseif ($user_type === 'department') {
        echo "Success: Announcement sent to All $sender_dept students! ✅";
    } else {
        echo "Success: Announcement sent to All Active students globally! ✅";
    }
} else {
    echo "Error: Database insertion failed - " . $conn->error;
}
$conn->close();
?>
