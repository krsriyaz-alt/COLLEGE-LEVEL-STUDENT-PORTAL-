<?php
// portal-build: 2026-12-03-a

// auth.php - works out WHO is logged in, from the PHP session that check_login.php creates.
// Upload this next to the other .php files. Endpoints use it to check what the caller is allowed to do
// on the server, instead of trusting what the browser says.

function portal_session_start() {
    if (session_status() === PHP_SESSION_NONE) {
        @ini_set('session.gc_maxlifetime', '28800'); // stay logged in through 8 hours without activity
        @session_start();
    }
}

// Returns: role (admin | department | staff | registrar | student | null), user, dept, year, section
function portal_identity($conn) {
    portal_session_start();
    $id = array('role' => null, 'user' => '', 'dept' => '', 'year' => '', 'section' => '');

    if (!empty($_SESSION['admin_user'])) {
        $id['role'] = 'admin';
        $id['user'] = $_SESSION['admin_user'];
        return $id;
    }
    if (!empty($_SESSION['dept_user'])) {
        $u = $conn->real_escape_string($_SESSION['dept_user']);
        $r = $conn->query("SELECT department_name FROM departments WHERE username = '$u' LIMIT 1");
        if ($r && ($row = $r->fetch_assoc())) {
            $id['role'] = 'department';
            $id['user'] = $_SESSION['dept_user'];
            $id['dept'] = trim($row['department_name']);
            return $id;
        }
    }
    if (!empty($_SESSION['staff_user'])) {
        $u = $conn->real_escape_string($_SESSION['staff_user']);
        $r = $conn->query("SELECT department_name, year_of_study, section FROM staff WHERE username = '$u' LIMIT 1");
        if ($r && ($row = $r->fetch_assoc())) {
            $id['role'] = 'staff';
            $id['user'] = $_SESSION['staff_user'];
            $id['dept'] = trim($row['department_name']);
            $id['year'] = trim($row['year_of_study']);
            $id['section'] = trim($row['section']);
            return $id;
        }
    }
    if (!empty($_SESSION['registrar_user'])) {
        $id['role'] = 'registrar';
        $id['user'] = $_SESSION['registrar_user'];
        return $id;
    }
    if (!empty($_SESSION['student_reg'])) {
        $id['role'] = 'student';
        $id['user'] = $_SESSION['student_reg'];
        return $id;
    }
    return $id;
}

function portal_deny($msg = 'Error: Your login has expired or you are not allowed to do this. Please log in again.') {
    echo $msg;
    exit();
}

// Is this student row inside what the logged-in person is allowed to manage?
// admin: everyone | department: own department | staff: own department + year + section
function portal_student_in_scope($id, $row) {
    if ($id['role'] === 'admin') { return true; }
    $d = isset($row['department_name']) ? trim((string)$row['department_name']) : '';
    $y = isset($row['year_of_study']) ? trim((string)$row['year_of_study']) : '';
    $s = isset($row['section']) ? trim((string)$row['section']) : '';
    if ($id['role'] === 'department') { return $d !== '' && $d === $id['dept']; }
    if ($id['role'] === 'staff') { return $d !== '' && $d === $id['dept'] && $y === $id['year'] && $s === $id['section']; }
    return false;
}
?>
