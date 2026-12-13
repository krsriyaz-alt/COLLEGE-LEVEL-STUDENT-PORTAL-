<?php
// check_install.php - open this address in the browser to see whether every file of the latest update is on the server.
// It shows no passwords and no student data. Delete this file once everything is green.
$BUILD = '2026-12-03-a';
$required = array(
    'login.php'                 => 'Main page',
    'db.php'                    => 'Database connection (with table prefix)',
    'db_prefix.php'             => 'Table prefix setting (csd_sethi_)',
    'auth.php'                  => 'Login checks (new)',
    'check_login.php'           => 'Login',
    'logout.php'                => 'Logout (new)',
    'whoami.php'                => 'Login diagnostic (new)',
    'get_all_staff.php'         => 'Staff Directory',
    'get_activity_logs.php'     => 'Live System Activity',
    'get_requests.php'          => 'Requests',
    'get_students_for_mail.php' => 'Announcements - student list',
    'bulk_mail.php'             => 'Announcements - sending',
    'add_staff_account.php'     => 'Create / edit staff logins',
    'add_new_dept.php'          => 'Create department',
    'delete_department.php'     => 'Delete department',
    'update_dept_info.php'      => 'HOD / incharge / roster',
    'get_dept_info.php'         => 'HOD / incharge / roster (read)',
    'save_student.php'          => 'Add student',
    'update_student.php'        => 'Edit student',
    'delete_student.php'        => 'Delete student',
    'transfer_student.php'      => 'Transfer students',
    'bulk_import.php'           => 'Import CSV',
    'save_request.php'          => 'Student requests - send',
    'delete_request.php'        => 'Student requests - resolve',
    'reset_password.php'        => 'Reset password',
    'send_otp.php'              => 'Reset password - OTP',
    'history.php'               => 'Change history (new)',
    'get_student_history.php'   => 'Change history - viewer (new)',
    'birthday_wishes.php'       => 'Automatic birthday wishes (new)',
    'events.php'                => 'Events calendar (new)',
    'save_event.php'            => 'Events - create / edit (new)',
    'delete_event.php'          => 'Events - delete (new)',
    'get_events.php'            => 'Events - list (new)',
);
$legacy = array('registrar_login.php', 'forgot_password.php');

session_start();
if (!isset($_SESSION['check_install_visits'])) { $_SESSION['check_install_visits'] = 0; }
$_SESSION['check_install_visits']++;

$problems = 0;
$rows = '';
foreach ($required as $file => $what) {
    $path = __DIR__ . '/' . $file;
    if (!file_exists($path)) {
        $status = '<b style="color:#dc2626">&#10060; MISSING - upload it</b>'; $problems++;
    } elseif (strpos((string)file_get_contents($path), $BUILD) === false) {
        $status = '<b style="color:#d97706">&#9888;&#65039; OLD version - upload it again</b>'; $problems++;
    } else {
        $status = '<span style="color:#059669">&#9989; OK</span>';
    }
    $rows .= '<tr><td><code>' . htmlspecialchars($file) . '</code></td><td>' . htmlspecialchars($what) . '</td><td>' . $status . '</td></tr>';
}
$old = array();
foreach ($legacy as $f) { if (file_exists(__DIR__ . '/' . $f)) { $old[] = $f; } }
?><!DOCTYPE html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Install check</title>
<style>
 body{font-family:system-ui,Segoe UI,Arial,sans-serif;background:#f1f5f9;margin:0;padding:16px;color:#0f172a}
 .box{max-width:760px;margin:0 auto;background:#fff;border-radius:14px;padding:18px 20px;box-shadow:0 4px 18px rgba(0,0,0,.06)}
 h1{font-size:20px;margin:0 0 6px} table{width:100%;border-collapse:collapse;margin-top:10px;font-size:14px}
 td{padding:8px 6px;border-bottom:1px solid #e2e8f0;vertical-align:top} .big{font-size:16px;font-weight:700;margin:12px 0}
 .ok{color:#059669}.bad{color:#dc2626} small{color:#64748b}
</style></head><body><div class="box">
<h1>Install check</h1>
<small>PHP <?php echo htmlspecialchars(PHP_VERSION); ?> &middot; build <?php echo htmlspecialchars($BUILD); ?></small>
<?php if ($problems === 0) { ?>
  <div class="big ok">&#9989; All files are in place and up to date.</div>
<?php } else { ?>
  <div class="big bad"><?php echo (int)$problems; ?> file(s) need attention - upload the ones marked below, then reload this page.</div>
<?php } ?>
<table><?php echo $rows; ?></table>
<?php if (count($old)) { ?>
  <p><b>You can delete these old files</b> (nothing uses them): <?php echo htmlspecialchars(implode(', ', $old)); ?></p>
<?php } ?>
<hr style="border:0;border-top:1px solid #e2e8f0;margin:16px 0">
<p><b>Login memory test:</b> reload this page. This number should go up each time: <b><?php echo (int)$_SESSION['check_install_visits']; ?></b><br>
<small>If it always shows 1, the server is not keeping logins between page loads - tell the developer.</small></p>
<p><b>Are you logged in?</b> Log in on the main page first, then open <code>whoami.php</code>. It should say <code>"logged_in_as":"admin"</code> (or your role).</p>
<p><small>When everything is green, delete <code>check_install.php</code> and <code>whoami.php</code> from the server.</small></p>
</div></body></html>
