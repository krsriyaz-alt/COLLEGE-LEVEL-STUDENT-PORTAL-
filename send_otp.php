<?php
// portal-build: 2026-12-03-a
require_once __DIR__ . '/db_prefix.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = ""; 
$user = "";             
$pass = "";              
$dbname = "";    
$conn = new PortalDb($host, $user, $pass, $dbname);

if ($conn->connect_error) { die("Error: Database Connection Failed!"); }

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($conn->real_escape_string($_POST['username']));
    $entered_email = trim($conn->real_escape_string($_POST['email']));
    $user_type = trim($_POST['user_type']);

    // 🔥 Department Table-ஐயும் கண்டுபிடிக்கும் புதிய லாஜிக் 🔥
    if ($user_type === 'student') {
        $table_name = "students";
    } else if ($user_type === 'admin') {
        $table_name = "admins";
    } else if ($user_type === 'department') {
        $table_name = "departments";
    } else {
        $table_name = "registrars";
    }
    
    try {
        $check_table = $conn->query("SHOW TABLES LIKE '$table_name'");
        if($check_table->num_rows == 0 && $user_type === 'admin') { $table_name = "admin"; }

        $col_q = $conn->query("SHOW COLUMNS FROM $table_name");
        if(!$col_q) { die("Error: Table '$table_name' does not exist!"); }
        
        $columns = [];
        while($c = $col_q->fetch_assoc()) { $columns[] = $c['Field']; }
        
        $username_column = $columns[0]; 
        $possible_user_cols = ['username', 'admin_user', 'reg_no', 'reg_username', 'admin_id'];
        foreach($possible_user_cols as $pc) {
            if(in_array($pc, $columns)) { $username_column = $pc; break; }
        }
        
        if(!in_array('email', $columns)) {
            die("Error: No 'email' column found in '$table_name' table!");
        }

        $sql = "SELECT email FROM $table_name WHERE $username_column = '$username'";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $db_email = trim($row['email']); 

            if (empty($db_email)) {
                die("Error: Your email is EMPTY in the database! Go to phpMyAdmin and add your email first.");
            }

            if (strtolower($entered_email) === strtolower($db_email)) {
                // Email Matched! Generate OTP
                $otp = random_int(100000, 999999);
                $conn->query("CREATE TABLE IF NOT EXISTS otp_requests (id INT AUTO_INCREMENT PRIMARY KEY, email VARCHAR(255) NOT NULL, otp VARCHAR(10) NOT NULL, timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
                $conn->query("DELETE FROM otp_requests WHERE email='$entered_email'");
                $conn->query("INSERT INTO otp_requests (email, otp) VALUES ('$entered_email', '$otp')");

                // Try PHPMailer
                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = ''; 
                    $mail->Password = ''; 
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                    $mail->Port = 465;
                    $mail->setFrom($mail->Username, 'Student Portal System');
                    $mail->addAddress($entered_email);
                    $mail->isHTML(true);
                    $mail->Subject = 'Security Alert: Your Password Reset OTP';
                    $mail->Body = "<div style='font-family:Arial; padding:20px; background:#f1f5f9; border-radius:10px;'><h2 style='color:#0f172a;'>Student Portal - Credential Update</h2><p>You requested to change your password. Your One-Time Password (OTP) is:</p><h1 style='color:#10b981; letter-spacing:2px;'>$otp</h1><p style='color:#ef4444; font-size:12px;'>Do not share this code with anyone.</p></div>";
                    $mail->send();
                    
                    echo "Success";
                } catch (Exception $e) {
                    $headers = "From: collegep70@gmail.com\r\nContent-Type: text/html; charset=UTF-8";
                    $backup_msg = "<h2>Student Portal</h2><p>Your OTP is: <b>$otp</b></p>";
                    if(mail($entered_email, 'Security Alert: Your Password Reset OTP', $backup_msg, $headers)) {
                        echo "Success";
                    } else {
                        echo "Error: Server blocked the email.";
                    }
                }
            } else {
                die("Error: Email mismatch! You typed: '$entered_email'");
            }
        } else {
            die("Error: Username '$username' not found in system!");
        }
    } catch(Exception $ex) {
        die("Database Error: " . $ex->getMessage());
    }
}
$conn->close();
?>