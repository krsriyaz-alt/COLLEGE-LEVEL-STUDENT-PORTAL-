<?php
// portal-build: 2026-12-03-a

// Create or edit an event.  Admin -> college-wide events.  Department -> events for its own department only.
require 'db.php';
require_once 'auth.php';
require_once 'events.php';
mysqli_report(MYSQLI_REPORT_OFF);
@ini_set('display_errors', '0');

$id = portal_identity($conn);
if (!in_array($id['role'], array('admin', 'department'), true)) { portal_deny(); }
if ($id['role'] === 'department' && $id['dept'] === '') { portal_deny(); }

$title = trim($_POST['title'] ?? '');
$desc  = trim($_POST['description'] ?? '');
$date  = trim($_POST['event_date'] ?? '');
$time  = trim($_POST['event_time'] ?? '');
$venue = trim($_POST['venue'] ?? '');
$event_id = (int)($_POST['event_id'] ?? 0);

if ($title === '' || strlen($title) > 200) { echo "Error: Please type an event title (up to 200 characters)."; exit(); }
if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m) || !checkdate((int)$m[2], (int)$m[3], (int)$m[1])) { echo "Error: Please choose a valid event date."; exit(); }
if (strlen($time) > 20 || strlen($venue) > 200) { echo "Error: The time or venue is too long."; exit(); }

events_ensure($conn);
$e_title = $conn->real_escape_string($title);
$e_desc  = $conn->real_escape_string($desc);
$e_date  = $conn->real_escape_string($date);
$e_time  = $conn->real_escape_string($time);
$e_venue = $conn->real_escape_string($venue);

if ($event_id > 0) {
    $r = $conn->query("SELECT * FROM events WHERE id = $event_id LIMIT 1");
    $old = $r ? $r->fetch_assoc() : null;
    if (!$old) { echo "Error: That event no longer exists."; exit(); }
    if (!events_can_edit($id, $old)) { portal_deny('Error: You can only change your own ' . ($id['role'] === 'department' ? 'department' : 'college') . ' events.'); }

    list($poster, $perr) = events_poster_save();
    if ($perr !== '') { echo "Error: " . $perr; exit(); }
    $poster_sql = '';
    if ($poster !== '') {
        events_poster_delete($old['poster_path']);
        $poster_sql = ", poster_path = '" . $conn->real_escape_string($poster) . "'";
    } elseif (!empty($_POST['remove_poster'])) {
        events_poster_delete($old['poster_path']);
        $poster_sql = ", poster_path = ''";
    }
    $ok = $conn->query("UPDATE events SET title = '$e_title', description = '$e_desc', event_date = '$e_date', event_time = '$e_time', venue = '$e_venue' $poster_sql WHERE id = $event_id");
    echo $ok === true ? "Success" : "Error: Could not save the event.";
    exit();
}

// new event: the audience is decided by WHO is creating it, never by what the browser says
$scope = ($id['role'] === 'admin') ? 'college' : 'department';
$dept  = ($id['role'] === 'admin') ? 'NULL' : "'" . $conn->real_escape_string($id['dept']) . "'";
list($poster, $perr) = events_poster_save();
if ($perr !== '') { echo "Error: " . $perr; exit(); }
$e_poster = $conn->real_escape_string($poster);
$by   = $conn->real_escape_string($id['user']);
$role = $conn->real_escape_string($id['role']);
$now  = events_ist()->format('Y-m-d H:i:s');
$ok = $conn->query("INSERT INTO events (title, description, event_date, event_time, venue, scope, department_name, poster_path, created_by, created_role, created_at)
                    VALUES ('$e_title', '$e_desc', '$e_date', '$e_time', '$e_venue', '$scope', $dept, '$e_poster', '$by', '$role', '$now')");
if ($ok !== true) { events_poster_delete($poster); echo "Error: Could not save the event."; exit(); }
echo "Success";
?>
