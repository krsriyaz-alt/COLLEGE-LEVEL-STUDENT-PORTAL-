<?php
// portal-build: 2026-12-03-a

// history.php - records WHO changed WHICH student and WHAT changed.
// Used by the add / edit / delete / import files. Recording a change can never stop the real action from working.

function history_now() {
    $d = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
    return $d->format('Y-m-d H:i:s');
}

function history_ensure($conn) {
    static $done = false;
    if ($done) { return; }
    $done = true;
    $conn->query("CREATE TABLE IF NOT EXISTS student_history (
        id INT AUTO_INCREMENT PRIMARY KEY,
        reg_no VARCHAR(60) NOT NULL,
        changed_by VARCHAR(100) NOT NULL,
        role VARCHAR(20) NOT NULL,
        action VARCHAR(20) NOT NULL,
        details TEXT,
        changed_at DATETIME NOT NULL,
        INDEX (reg_no)
    )");
}

function history_log($conn, $reg_no, $action, $details, $id) {
    try {
        history_ensure($conn);
        $by   = $conn->real_escape_string(($id && !empty($id['user'])) ? $id['user'] : 'unknown');
        $role = $conn->real_escape_string(($id && !empty($id['role'])) ? $id['role'] : 'unknown');
        $reg  = $conn->real_escape_string((string)$reg_no);
        $act  = $conn->real_escape_string((string)$action);
        $json = $conn->real_escape_string(json_encode($details));
        $when = history_now();
        $conn->query("INSERT INTO student_history (reg_no, changed_by, role, action, details, changed_at) VALUES ('$reg', '$by', '$role', '$act', '$json', '$when')");
    } catch (Throwable $e) {
        // never let the history break the real save
    }
}

// Which fields differ between two rows of the students table? Returns field => array(old, new).
function history_diff($old, $new) {
    $skip = array('id', 'created_at', 'updated_at', 'password');
    $mask = array('aadhaar_no');   // recorded as "changed", never the number itself
    $out = array();
    if (!is_array($old) || !is_array($new)) { return $out; }
    foreach ($new as $k => $v) {
        if (in_array($k, $skip, true)) { continue; }
        $o = isset($old[$k]) ? (string)$old[$k] : '';
        $n = (string)$v;
        if (trim($o) === trim($n)) { continue; }
        if (in_array($k, $mask, true)) { $out[$k] = array('changed', 'changed'); continue; }
        $out[$k] = array(history_cut($o), history_cut($n));
    }
    return $out;
}

function history_cut($s) {
    return function_exists('mb_substr') ? mb_substr($s, 0, 120) : substr($s, 0, 120);
}
?>
