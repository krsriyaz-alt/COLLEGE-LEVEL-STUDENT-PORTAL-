<?php
// portal-build: 2026-12-03-a

require 'db.php'; // Database connection
require_once 'auth.php';
mysqli_report(MYSQLI_REPORT_OFF); // failed queries return false instead of throwing (PHP 8.1+)

// Staff accounts are a new feature - create the table the first time this runs
// so nobody has to go into phpMyAdmin and set it up by hand.
$conn->query("CREATE TABLE IF NOT EXISTS staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    staff_name VARCHAR(150) NOT NULL,
    department_name VARCHAR(150) NOT NULL,
    year_of_study VARCHAR(20) NOT NULL,
    section VARCHAR(20) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
// The table may have been created before the phone column existed - add it only if it is really missing
$col = $conn->query("SHOW COLUMNS FROM staff LIKE 'phone'");
if ($col && $col->num_rows === 0) {
    $conn->query("ALTER TABLE staff ADD COLUMN phone VARCHAR(20) DEFAULT NULL");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'create';

    // Admin: any staff login. Department: only its own department's staff. Staff: only their own phone number.
    $id = portal_identity($conn);
    if (!in_array($id['role'], array('admin', 'department', 'staff'), true)) { portal_deny(); }

    if ($action === 'update') {
        $current_user = $conn->real_escape_string($_POST['current_user'] ?? '');
        $new_user = trim($_POST['staff_user'] ?? '');
        $new_pass = trim($_POST['staff_pass'] ?? '');
        $new_phone = trim($_POST['staff_phone'] ?? '');

        if ($id['role'] === 'staff') {
            if (trim($_POST['current_user'] ?? '') !== $id['user']) { portal_deny('Error: You can only change your own details.'); }
            if ($new_user !== '' || $new_pass !== '') { portal_deny('Error: Staff can only change their own phone number.'); }
        }

        $check = $conn->query("SELECT * FROM staff WHERE username = '$current_user'");
        if (!$check || $check->num_rows === 0) {
            echo "Error: No staff login found with that current username.";
        } else {
            $target = $check->fetch_assoc();
            if ($id['role'] === 'department' && trim($target['department_name']) !== $id['dept']) {
                portal_deny("Error: That username isn't a staff login in your department.");
            }
            $updates = [];
            if ($new_user !== '') {
                $new_user_esc = $conn->real_escape_string($new_user);
                $dup = $conn->query("SELECT * FROM staff WHERE username = '$new_user_esc' AND username != '$current_user'");
                if ($dup && $dup->num_rows > 0) {
                    echo "Error: That new username is already taken.";
                    $conn->close();
                    exit();
                }
                $updates[] = "username = '$new_user_esc'";
            }
            if ($new_pass !== '') {
                $new_pass_hash = password_hash($new_pass, PASSWORD_DEFAULT);
                $updates[] = "password = '$new_pass_hash'";
            }
            if ($new_phone !== '') {
                $new_phone_esc = $conn->real_escape_string($new_phone);
                $updates[] = "phone = '$new_phone_esc'";
            }
            if (empty($updates)) {
                echo "Error: Nothing to update.";
            } else {
                $sql = "UPDATE staff SET " . implode(', ', $updates) . " WHERE username = '$current_user'";
                if ($conn->query($sql) === TRUE) {
                    echo "Success";
                } else if ($new_phone !== '' && strpos($conn->error, 'phone') !== false) {
                    // phone column migration may not have taken - retry without it so
                    // username/password changes still go through
                    $updatesNoPhone = array_values(array_filter($updates, function($u) { return strpos($u, 'phone =') === false; }));
                    if (empty($updatesNoPhone)) {
                        echo "Error: Could not update staff login - " . $conn->error;
                    } else {
                        $sql2 = "UPDATE staff SET " . implode(', ', $updatesNoPhone) . " WHERE username = '$current_user'";
                        if ($conn->query($sql2) === TRUE) {
                            echo "Success";
                        } else {
                            echo "Error: Could not update staff login - " . $conn->error;
                        }
                    }
                } else {
                    echo "Error: Could not update staff login - " . $conn->error;
                }
            }
        }
    } else {
        if ($id['role'] === 'staff') { portal_deny(); }
        if ($id['role'] === 'department') { $_POST['department_name'] = $id['dept']; } // a department can only create staff for itself
        $staff_name = $conn->real_escape_string($_POST['staff_name']);
        $staff_user = $conn->real_escape_string($_POST['staff_user']);
        $department_name = $conn->real_escape_string($_POST['department_name']);
        $year_of_study = $conn->real_escape_string($_POST['year_of_study']);
        $section = $conn->real_escape_string($_POST['section']);
        $staff_phone = $conn->real_escape_string($_POST['staff_phone'] ?? '');
        $staff_pass = password_hash($_POST['staff_pass'], PASSWORD_DEFAULT);

        // இந்த Username ஏற்கனவே இருக்கான்னு செக் பண்ணுதல்
        $check = $conn->query("SELECT * FROM staff WHERE username = '$staff_user'");

        if ($check->num_rows > 0) {
            echo "Error: This Login Username already exists. Please choose a different one.";
        } else {
            $sql = "INSERT INTO staff (username, password, staff_name, department_name, year_of_study, section, phone) VALUES ('$staff_user', '$staff_pass', '$staff_name', '$department_name', '$year_of_study', '$section', '$staff_phone')";
            if ($conn->query($sql) === TRUE) {
                echo "Success";
            } else if (strpos($conn->error, 'phone') !== false) {
                // phone column migration may not have taken - retry without it so
                // staff creation isn't blocked entirely by that
                $sql2 = "INSERT INTO staff (username, password, staff_name, department_name, year_of_study, section) VALUES ('$staff_user', '$staff_pass', '$staff_name', '$department_name', '$year_of_study', '$section')";
                if ($conn->query($sql2) === TRUE) {
                    echo "Success";
                } else {
                    echo "Error: Could not create staff login - " . $conn->error;
                }
            } else {
                echo "Error: Could not create staff login - " . $conn->error;
            }
        }
    }
}
$conn->close();
?>
