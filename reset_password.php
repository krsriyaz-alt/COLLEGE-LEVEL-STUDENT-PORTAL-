<?php
// portal-build: 2026-12-03-a
require_once __DIR__ . '/db_prefix.php';

$host = "sql309.infinityfree.com"; 
$user = "if0_42138031";             
$pass = "haxINpnNTAH";              
$dbname = "if0_42138031_portal";    

$conn = new PortalDb($host, $user, $pass, $dbname);

if ($conn->connect_error) { die("Error: Connection Failed!"); }

mysqli_report(MYSQLI_REPORT_OFF); // failed queries return false instead of throwing (PHP 8.1+)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old_username = $conn->real_escape_string($_POST['old_username'] ?? '');
    $new_username = $conn->real_escape_string($_POST['new_username'] ?? '');
    $new_password_plain = $_POST['new_password'] ?? '';
    $user_type = $_POST['user_type'] ?? '';
    $raw_email = trim($_POST['email'] ?? '');
    $email = $conn->real_escape_string($raw_email);
    $otp = $conn->real_escape_string($_POST['otp'] ?? '');

    if ($old_username === '' || $new_username === '' || $new_password_plain === '' || $email === '' || $otp === '') {
        echo "Error: Missing details.";
        $conn->close();
        exit();
    }
    $new_password = password_hash($new_password_plain, PASSWORD_DEFAULT);

    // 1) The OTP must exist for this email
    $otp_check = $conn->query("SELECT * FROM otp_requests WHERE email='$email' AND otp='$otp'");

    if ($otp_check && $otp_check->num_rows > 0) {

        // 2) The OTP must not be older than 15 minutes (skipped quietly if the timestamp column is missing)
        $age = $conn->query("SELECT TIMESTAMPDIFF(MINUTE, `timestamp`, NOW()) AS age_min FROM otp_requests WHERE email='$email' AND otp='$otp' LIMIT 1");
        if ($age && ($age_row = $age->fetch_assoc()) && $age_row['age_min'] !== null && (int)$age_row['age_min'] > 15) {
            $conn->query("DELETE FROM otp_requests WHERE email='$email'");
            echo "OTP expired. Please request a new one.";
            $conn->close();
            exit();
        }

        // Which table/column holds this kind of account
        if ($user_type === 'student') {
            $table_name = "students";
            $user_col = "reg_no";
        } else if ($user_type === 'admin') {
            $table_name = "admins";
            $user_col = "username";
        } else if ($user_type === 'department') {
            $table_name = "departments";
            $user_col = "username";
        } else if ($user_type === 'registrar') {
            $table_name = "registrars";
            $user_col = "username";
        } else {
            echo "Error: Unknown account type.";
            $conn->close();
            exit();
        }

        // Admin table may be called "admin" on older installs
        if ($user_type === 'admin') {
            $check_table = $conn->query("SHOW TABLES LIKE 'admins'");
            if ($check_table && $check_table->num_rows == 0) { $table_name = "admin"; }
        }

        // 3) The OTP must belong to the account being changed: that account's own email has to be
        //    the email the OTP was sent to. (Without this, an OTP for ANY email could reset ANY account.)
        $acct = $conn->query("SELECT email FROM $table_name WHERE $user_col = '$old_username' LIMIT 1");
        $acct_row = $acct ? $acct->fetch_assoc() : null;
        if (!$acct_row || strcasecmp(trim((string)$acct_row['email']), $raw_email) !== 0) {
            echo "Invalid OTP";
            $conn->close();
            exit();
        }

        // 4) New username must not already belong to someone else
        if ($new_username !== $old_username) {
            $dup = $conn->query("SELECT 1 FROM $table_name WHERE $user_col = '$new_username' LIMIT 1");
            if ($dup && $dup->num_rows > 0) {
                echo "Error: That username is already taken. Please choose another.";
                $conn->close();
                exit();
            }
        }

        // Update username + password
        $update_sql = "UPDATE $table_name SET $user_col = '$new_username', password = '$new_password' WHERE $user_col = '$old_username'";

        if ($conn->query($update_sql) === TRUE && $conn->affected_rows > 0) {
            $conn->query("DELETE FROM otp_requests WHERE email='$email'"); // OTP is single-use
            echo "Success";
        } else {
            echo "Error: Database update failed! " . $conn->error;
        }
    } else {
        echo "Invalid OTP";
    }
}
$conn->close();
?>
