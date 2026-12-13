<?php
// portal-build: 2026-12-03-a
require_once __DIR__ . '/db_prefix.php';

// PHP Warnings & Errors-ஐ மறைத்து, Output-ஐ பாதுகாக்கிறோம்
error_reporting(0);
ini_set('display_errors', 0);
ob_start();

session_start();

$host = "sql309.infinityfree.com"; 
$user = "if0_42138031";              
$pass = "haxINpnNTAH";  
$dbname = "if0_42138031_portal";

try {
    // Admin login-ah dhaan indha destructive action pannanumnu confirm pandrom
    if (!isset($_SESSION['admin_user'])) {
        throw new Exception('Unauthorized. Please log in as admin.');
    }

    $conn = new PortalDb($host, $user, $pass, $dbname);

    if ($conn->connect_error) {
        throw new Exception('Database connection failed!');
    }

    // Server nerathai Indian nerathuku (IST) matrum code 🇮🇳
    $conn->query("SET time_zone = '+05:30'");

    $dept_name = isset($_POST['dept_name']) ? trim($_POST['dept_name']) : '';

    if ($dept_name === '') {
        throw new Exception('Department name missing.');
    }

    // Step A0: BACKUP FIRST — dump this department's students + department
    // record to a JSON file before touching the DB. If the backup fails to
    // save, we abort the whole delete so we never lose data silently.
    $backupDir = __DIR__ . '/backups';
    if (!is_dir($backupDir) && !mkdir($backupDir, 0755, true)) {
        throw new Exception('Could not create backup folder. Delete aborted for safety.');
    }
    // Keep the backups folder private (not browsable/downloadable over the web).
    $htaccessPath = $backupDir . '/.htaccess';
    if (!file_exists($htaccessPath)) {
        @file_put_contents($htaccessPath, "<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n    Deny from all\n</IfModule>\n");
    }

    $stmtBackupStudents = $conn->prepare("SELECT * FROM students WHERE department_name = ?");
    if (!$stmtBackupStudents) { throw new Exception('Query prepare failed (backup students).'); }
    $stmtBackupStudents->bind_param("s", $dept_name);
    $stmtBackupStudents->execute();
    $backupStudents = $stmtBackupStudents->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmtBackupStudents->close();

    $stmtBackupDept = $conn->prepare("SELECT * FROM departments WHERE department_name = ?");
    if (!$stmtBackupDept) { throw new Exception('Query prepare failed (backup departments).'); }
    $stmtBackupDept->bind_param("s", $dept_name);
    $stmtBackupDept->execute();
    $backupDeptRow = $stmtBackupDept->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmtBackupDept->close();

    // Staff logins and HOD/roster info for this department (those tables may not exist yet - that is fine)
    $backupStaff = [];
    $backupInfo = [];
    try {
        $sb = $conn->prepare("SELECT * FROM staff WHERE department_name = ?");
        if ($sb) { $sb->bind_param("s", $dept_name); $sb->execute(); $backupStaff = $sb->get_result()->fetch_all(MYSQLI_ASSOC); $sb->close(); }
    } catch (Throwable $e) { $backupStaff = []; }
    try {
        $ib = $conn->prepare("SELECT * FROM department_info WHERE dept_name = ?");
        if ($ib) { $ib->bind_param("s", $dept_name); $ib->execute(); $backupInfo = $ib->get_result()->fetch_all(MYSQLI_ASSOC); $ib->close(); }
    } catch (Throwable $e) { $backupInfo = []; }

    $backupPayload = [
        'department_name' => $dept_name,
        'deleted_at'       => date('Y-m-d H:i:s'),
        'deleted_by'       => isset($_SESSION['admin_user']) ? $_SESSION['admin_user'] : '',
        'students'         => $backupStudents,
        'departments'      => $backupDeptRow,
        'staff'            => $backupStaff,
        'department_info'  => $backupInfo
    ];

    $safeDeptName = preg_replace('/[^A-Za-z0-9_-]/', '_', $dept_name);
    $backupFile = $backupDir . '/' . $safeDeptName . '_' . date('Y-m-d_H-i-s') . '.json';

    if (file_put_contents($backupFile, json_encode($backupPayload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) === false) {
        throw new Exception('Backup could not be saved. Delete aborted for safety.');
    }

    // Step A: andha department-la irukka students ellathaiyum first delete pandrom
    $stmt1 = $conn->prepare("DELETE FROM students WHERE department_name = ?");
    if (!$stmt1) { throw new Exception('Query prepare failed (students).'); }
    $stmt1->bind_param("s", $dept_name);
    $stmt1->execute();
    $deletedStudents = $stmt1->affected_rows;
    $stmt1->close();

    // Step B: appuram department oda login/portal record-ah delete pandrom
    $stmt2 = $conn->prepare("DELETE FROM departments WHERE department_name = ?");
    if (!$stmt2) { throw new Exception('Query prepare failed (departments).'); }
    $stmt2->bind_param("s", $dept_name);
    $stmt2->execute();
    $stmt2->close();

    // Step B2: also remove this department's staff logins and its HOD/roster info,
    // so no orphaned staff accounts (or a stale HOD) are left behind. Both are in the backup above.
    try {
        $sd = $conn->prepare("DELETE FROM staff WHERE department_name = ?");
        if ($sd) { $sd->bind_param("s", $dept_name); $sd->execute(); $sd->close(); }
    } catch (Throwable $e) { /* staff table not created yet - nothing to delete */ }
    try {
        $id = $conn->prepare("DELETE FROM department_info WHERE dept_name = ?");
        if ($id) { $id->bind_param("s", $dept_name); $id->execute(); $id->close(); }
    } catch (Throwable $e) { /* department_info not created yet - nothing to delete */ }

    // Step C: idha activity_logs-la record pannுறோம், Live Activity feed idha kaatும்
    $admin_user = $_SESSION['admin_user'];
    $logType = 'Admin';
    $logAction = "Deleted department '" . $dept_name . "' and " . $deletedStudents . " student(s) [Backup: " . basename($backupFile) . "]";
    $stmt3 = $conn->prepare("INSERT INTO activity_logs (user_type, user_id, action) VALUES (?, ?, ?)");
    if ($stmt3) {
        $stmt3->bind_param("sss", $logType, $admin_user, $logAction);
        $stmt3->execute();
        $stmt3->close();
    }

    $conn->close();
    ob_end_clean();
    echo 'Success';

} catch (Exception $e) {
    ob_end_clean();
    echo 'Error: ' . $e->getMessage();
}
?>