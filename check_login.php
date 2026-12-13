<?php
// portal-build: 2026-12-03-a
require_once __DIR__ . '/db_prefix.php';

// PHP Warnings & Errors-ஐ மறைத்து, Output-ஐ பாதுகாக்கிறோம்
error_reporting(0);
ini_set('display_errors', 0);
ob_start(); // Start output buffering (Magic starts here)

@ini_set('session.gc_maxlifetime', '28800'); // stay logged in through 8 hours without activity
session_start();

// A browser holds ONE login at a time: logging in as someone new replaces the previous login.
function portal_set_login($key, $value) {
    foreach (array('admin_user', 'dept_user', 'staff_user', 'registrar_user', 'student_reg') as $k) { unset($_SESSION[$k]); }
    @session_regenerate_id(true);
    $_SESSION[$key] = $value;
}

$host = ""; 
$user = "";              
$pass = "";  
$dbname = "";

$response = array('status' => 'error', 'message' => 'An error occurred');

try {
    $conn = new PortalDb($host, $user, $pass, $dbname);

    if ($conn->connect_error) {
        throw new Exception('Database connection failed!');
    }

    // Server nerathai Indian nerathuku (IST) matrum code 🇮🇳
    $conn->query("SET time_zone = '+05:30'");

    // Log record pandrathukana puthu function 🔥
    function logActivity($conn, $user_type, $user_id, $action) {
        $stmt = $conn->prepare("INSERT INTO activity_logs (user_type, user_id, action) VALUES (?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sss", $user_type, $user_id, $action);
            $stmt->execute();
            $stmt->close();
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $login_type = $_POST['login_type'] ?? ''; 

        // 0. RESUME - the page was refreshed (or just needs fresh data). Answered from the login
        //    session, so no password is needed and nobody can resume a login they don't have.
        if ($login_type === 'resume') {
            $response = array('status' => 'error', 'message' => 'No active login');

            if (!empty($_SESSION['admin_user'])) {
                $students_data = [];
                $students_result = $conn->query("SELECT * FROM students ORDER BY reg_no ASC");
                if ($students_result) { while ($row = $students_result->fetch_assoc()) { $students_data[] = $row; } }
                $response = array('status' => 'success', 'role' => 'admin', 'students' => $students_data, 'message' => 'Session active');

            } else if (!empty($_SESSION['dept_user'])) {
                $u = $conn->real_escape_string($_SESSION['dept_user']);
                $r = $conn->query("SELECT department_name FROM departments WHERE username = '$u' LIMIT 1");
                $d = $r ? $r->fetch_assoc() : null;
                if ($d) {
                    $dept_name = $d['department_name'];
                    $dn = $conn->real_escape_string($dept_name);
                    $students_data = [];
                    $students_result = $conn->query("SELECT * FROM students WHERE department_name = '$dn' ORDER BY reg_no ASC");
                    if ($students_result) { while ($row = $students_result->fetch_assoc()) { $students_data[] = $row; } }
                    $response = array('status' => 'success', 'role' => 'department', 'students' => $students_data, 'dept_name' => $dept_name, 'message' => 'Session active');
                }

            } else if (!empty($_SESSION['staff_user'])) {
                $u = $conn->real_escape_string($_SESSION['staff_user']);
                $r = $conn->query("SELECT * FROM staff WHERE username = '$u' LIMIT 1");
                $st = $r ? $r->fetch_assoc() : null;
                if ($st) {
                    $dn = $conn->real_escape_string($st['department_name']);
                    $yr = $conn->real_escape_string($st['year_of_study']);
                    $sc = $conn->real_escape_string($st['section']);
                    $students_data = [];
                    $students_result = $conn->query("SELECT * FROM students WHERE department_name = '$dn' AND year_of_study = '$yr' AND section = '$sc' ORDER BY reg_no ASC");
                    if ($students_result) { while ($row = $students_result->fetch_assoc()) { $students_data[] = $row; } }
                    $response = array(
                        'status' => 'success', 'role' => 'staff', 'students' => $students_data,
                        'username' => $st['username'], 'staff_name' => $st['staff_name'],
                        'dept_name' => $st['department_name'], 'year_of_study' => $st['year_of_study'], 'section' => $st['section'],
                        'message' => 'Session active'
                    );
                }

            } else if (!empty($_SESSION['student_reg'])) {
                $reg = $conn->real_escape_string($_SESSION['student_reg']);
                $r = $conn->query("SELECT * FROM students WHERE reg_no = '$reg' LIMIT 1");
                $stu = $r ? $r->fetch_assoc() : null;
                if ($stu) { $response = array('status' => 'success', 'role' => 'student', 'data' => $stu, 'message' => 'Session active'); }

            } else if (!empty($_SESSION['registrar_user'])) {
                $response = array('status' => 'success', 'role' => 'registrar', 'message' => 'Session active');
            }
        }

        // 1. STUDENT LOGIN
        else if ($login_type === 'student') {
            $reg_no = $conn->real_escape_string($_POST['reg_no_login'] ?? '');
            $dob_entered = $conn->real_escape_string($_POST['dob_login'] ?? ''); 

            $sql = "SELECT * FROM students WHERE reg_no = '$reg_no'";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                $student = $result->fetch_assoc();
                if ($dob_entered === $student['dob']) {
                    portal_set_login('student_reg', $student['reg_no']);
                    logActivity($conn, 'Student', $student['reg_no'], 'Logged into Student Dashboard'); // Activity Logged!
                    $response = array('status' => 'success', 'data' => $student, 'message' => 'Login successful!');
                } else {
                    $response = array('status' => 'error', 'message' => 'Invalid Date of Birth!');
                }
            } else {
                $response = array('status' => 'error', 'message' => 'Register Number not found!');
            }
        }

        // 2. ADMIN LOGIN
        else if ($login_type === 'admin') {
            $admin_user = $conn->real_escape_string($_POST['admin_user'] ?? '');
            $admin_pass = $_POST['admin_pass'] ?? ''; 

            $sql = "SELECT * FROM admins WHERE username = '$admin_user'";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                $admin = $result->fetch_assoc();
                
                if (password_verify($admin_pass, $admin['password'])) {
                    portal_set_login('admin_user', $admin['username']);
                    logActivity($conn, 'Admin', $admin['username'], 'Logged into Admin Control Panel'); // Activity Logged!
                    
                    $students_sql = "SELECT * FROM students ORDER BY reg_no ASC";
                    $students_result = $conn->query($students_sql);
                    $students_data = [];
                    if ($students_result && $students_result->num_rows > 0) {
                        while($row = $students_result->fetch_assoc()) { $students_data[] = $row; }
                    }
                    $response = array('status' => 'success', 'students' => $students_data, 'message' => 'Login successful!');
                } else {
                    $response = array('status' => 'error', 'message' => 'Invalid Password!');
                }
            } else {
                $response = array('status' => 'error', 'message' => 'Username not found!');
            }
        }

        // 3. REGISTRAR LOGIN
        else if ($login_type === 'registrar') {
            $reg_user = $conn->real_escape_string($_POST['reg_username'] ?? '');
            $reg_pass = $_POST['reg_password'] ?? ''; 

            $sql = "SELECT * FROM registrars WHERE username = '$reg_user'";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                $registrar = $result->fetch_assoc();
                
                if (password_verify($reg_pass, $registrar['password'])) {
                    portal_set_login('registrar_user', $registrar['username']);
                    logActivity($conn, 'Registrar', $registrar['username'], 'Logged in to Register a Student'); // Activity Logged!
                    $response = array('status' => 'success', 'message' => 'Login successful!');
                } else {
                    $response = array('status' => 'error', 'message' => 'Invalid Password!');
                }
            } else {
                $response = array('status' => 'error', 'message' => 'Registrar ID not found!');
            }
        }

        // 4. DEPARTMENT LOGIN 
        else if ($login_type === 'department') {
            $dept_user = $conn->real_escape_string($_POST['dept_user'] ?? '');
            $dept_pass = $_POST['dept_pass'] ?? ''; 

            $sql = "SELECT * FROM departments WHERE username = '$dept_user'";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                $dept = $result->fetch_assoc();
                
                if (password_verify($dept_pass, $dept['password'])) {
                    portal_set_login('dept_user', $dept['username']);
                    $dept_name = $dept['department_name']; 

                    logActivity($conn, 'Department', $dept['username'], "Logged into $dept_name Department Portal");
                    
                    $students_sql = "SELECT * FROM students WHERE department_name = '$dept_name' ORDER BY reg_no ASC";
                    $students_result = $conn->query($students_sql);
                    $students_data = [];
                    if ($students_result && $students_result->num_rows > 0) {
                        while($row = $students_result->fetch_assoc()) { $students_data[] = $row; }
                    }
                    
                    $response = array(
                        'status' => 'success', 
                        'students' => $students_data, 
                        'dept_name' => $dept_name,
                        'message' => 'Login successful!'
                    );
                } else {
                    $response = array('status' => 'error', 'message' => 'Invalid Password!');
                }
            } else {
                $response = array('status' => 'error', 'message' => 'Department ID not found!');
            }
        }

        // 5. STAFF LOGIN (class teacher - scoped to one dept + year + section)
        else if ($login_type === 'staff') {
            $staff_user = $conn->real_escape_string($_POST['staff_user'] ?? '');
            $staff_pass = $_POST['staff_pass'] ?? '';

            $sql = "SELECT * FROM staff WHERE username = '$staff_user'";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                $staff = $result->fetch_assoc();

                if (password_verify($staff_pass, $staff['password'])) {
                    portal_set_login('staff_user', $staff['username']);
                    $dept_name = $staff['department_name'];
                    $year_of_study = $staff['year_of_study'];
                    $section = $staff['section'];

                    logActivity($conn, 'Staff', $staff['username'], "Logged into $dept_name Staff Portal");

                    $students_sql = "SELECT * FROM students WHERE department_name = '$dept_name' AND year_of_study = '$year_of_study' AND section = '$section' ORDER BY reg_no ASC";
                    $students_result = $conn->query($students_sql);
                    $students_data = [];
                    if ($students_result && $students_result->num_rows > 0) {
                        while($row = $students_result->fetch_assoc()) { $students_data[] = $row; }
                    }

                    $response = array(
                        'status' => 'success',
                        'students' => $students_data,
                        'username' => $staff['username'],
                        'staff_name' => $staff['staff_name'],
                        'dept_name' => $dept_name,
                        'year_of_study' => $year_of_study,
                        'section' => $section,
                        'message' => 'Login successful!'
                    );
                } else {
                    $response = array('status' => 'error', 'message' => 'Invalid Password!');
                }
            } else {
                $response = array('status' => 'error', 'message' => 'Username not found!');
            }
        }
    }
} catch (Exception $e) {
    $response = array('status' => 'error', 'message' => $e->getMessage());
}

if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}

// Prepare JSON output
$json_output = json_encode($response);

// MAGIC HAPPENS HERE: Clears any hidden junk data printed by server before sending JSON
ob_end_clean(); 
header('Content-Type: application/json');
echo $json_output;
exit();
?>
