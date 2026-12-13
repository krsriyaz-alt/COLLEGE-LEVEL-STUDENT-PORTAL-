<?php
// portal-build: 2026-12-03-a

// events.php - shared helpers for the Events calendar (college-wide events and department events).

function events_ensure($conn) {
    static $done = false;
    if ($done) { return; }
    $done = true;
    $conn->query("CREATE TABLE IF NOT EXISTS events (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(200) NOT NULL,
        description TEXT,
        event_date DATE NOT NULL,
        event_time VARCHAR(20) DEFAULT '',
        venue VARCHAR(200) DEFAULT '',
        scope VARCHAR(12) NOT NULL DEFAULT 'college',
        department_name VARCHAR(150) DEFAULT NULL,
        poster_path VARCHAR(255) DEFAULT '',
        created_by VARCHAR(100) DEFAULT '',
        created_role VARCHAR(20) DEFAULT '',
        created_at DATETIME NOT NULL,
        INDEX (event_date),
        INDEX (department_name)
    )");
}

function events_ist($modify = 'now') {
    return new DateTime($modify, new DateTimeZone('Asia/Kolkata'));
}

// May this person change this event?  admin: any | department: only its own department's events
function events_can_edit($id, $ev) {
    if ($id['role'] === 'admin') { return true; }
    if ($id['role'] === 'department') {
        return $ev['scope'] === 'department' && trim((string)$ev['department_name']) === $id['dept'] && $id['dept'] !== '';
    }
    return false;
}

// Saves an uploaded poster. PNG only. Returns array(path, error) - path is '' when nothing was uploaded.
function events_poster_save() {
    if (!isset($_FILES['poster']) || $_FILES['poster']['error'] === UPLOAD_ERR_NO_FILE) { return array('', ''); }
    $f = $_FILES['poster'];
    if ($f['error'] !== UPLOAD_ERR_OK) { return array('', 'The poster could not be uploaded (it may be too large).'); }
    if ($f['size'] > 3 * 1024 * 1024) { return array('', 'The poster is too large. Please use a PNG under 3 MB.'); }
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    $info = @getimagesize($f['tmp_name']);
    if ($ext !== 'png' || !$info || $info[2] !== IMAGETYPE_PNG) { return array('', 'The poster must be a PNG image (.png). Other formats are not allowed.'); }
    $dir = 'uploads/events/';
    if (!is_dir($dir)) { @mkdir($dir, 0755, true); }
    $name = 'event_' . bin2hex(random_bytes(8)) . '.png';
    if (!move_uploaded_file($f['tmp_name'], $dir . $name)) { return array('', 'The poster could not be saved on the server.'); }
    return array($dir . $name, '');
}

// Deletes a poster file, but only ever inside uploads/events/
function events_poster_delete($path) {
    $path = (string)$path;
    if ($path === '' || strpos($path, 'uploads/events/') !== 0 || strpos($path, '..') !== false) { return; }
    if (is_file($path)) { @unlink($path); }
}
?>
