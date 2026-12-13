<?php
// portal-build: 2026-12-03-a

// Delete an event (and its poster). Admin: any event. Department: only its own department's events.
require 'db.php';
require_once 'auth.php';
require_once 'events.php';
mysqli_report(MYSQLI_REPORT_OFF);
@ini_set('display_errors', '0');

$id = portal_identity($conn);
if (!in_array($id['role'], array('admin', 'department'), true)) { portal_deny(); }

$event_id = (int)($_POST['event_id'] ?? 0);
events_ensure($conn);
$r = $conn->query("SELECT * FROM events WHERE id = $event_id LIMIT 1");
$ev = $r ? $r->fetch_assoc() : null;
if (!$ev) { echo "Error: That event no longer exists."; exit(); }
if (!events_can_edit($id, $ev)) { portal_deny('Error: You can only delete your own ' . ($id['role'] === 'department' ? 'department' : 'college') . ' events.'); }

if ($conn->query("DELETE FROM events WHERE id = $event_id") === true) {
    events_poster_delete($ev['poster_path']);
    echo "Success";
} else {
    echo "Error: Could not delete the event.";
}
?>
