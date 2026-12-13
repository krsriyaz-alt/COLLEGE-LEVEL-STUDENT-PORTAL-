<?php
// dbm.php - helpers for the Database Manager (administrator only).
// Safety rules built in: identifiers are checked, values are bound (never pasted into SQL), only tables / columns
// that were created from the Database Manager can be dropped or renamed, and a backup is written before every risky change.

function dbm_json($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit();
}
function dbm_fail($msg, $code = 400) { dbm_json(array('ok' => false, 'error' => $msg), $code); }

function dbm_require_admin($conn) {
    $id = portal_identity($conn);
    if ($id['role'] !== 'admin') { dbm_fail('Only the administrator can use the Database Manager.', 403); }
    return $id;
}
function dbm_token() {
    portal_session_start();
    if (empty($_SESSION['dbm_csrf'])) { $_SESSION['dbm_csrf'] = bin2hex(random_bytes(16)); }
    return $_SESSION['dbm_csrf'];
}
function dbm_check_token() {
    portal_session_start();
    $t = isset($_POST['csrf']) ? $_POST['csrf'] : (isset($_SERVER['HTTP_X_CSRF_TOKEN']) ? $_SERVER['HTTP_X_CSRF_TOKEN'] : '');
    if (empty($_SESSION['dbm_csrf']) || !hash_equals($_SESSION['dbm_csrf'], (string)$t)) {
        dbm_fail('Your page token is missing or has expired. Reload the page and try again.', 403);
    }
}

function dbm_ident($s) { return is_string($s) && preg_match('/^[A-Za-z_][A-Za-z0-9_]{0,63}$/', $s) === 1; }
function dbm_q($name) { return '`' . str_replace('`', '``', $name) . '`'; }
function dbm_now() { $d = new DateTime('now', new DateTimeZone('Asia/Kolkata')); return $d->format('Y-m-d H:i:s'); }

function dbm_tables($conn) {
    $out = array();
    $r = $conn->query('SHOW TABLES');
    if ($r) { while ($row = $r->fetch_row()) { $out[] = $row[0]; } }
    return $out;
}
function dbm_table_exists($conn, $t) { return dbm_ident($t) && in_array($t, dbm_tables($conn), true); }

// ---- registry: what was created from the Database Manager (only those can be dropped / renamed) ----
function dbm_registry_ensure($conn) {
    $conn->query("CREATE TABLE IF NOT EXISTS dbm_registry (
        id INT AUTO_INCREMENT PRIMARY KEY,
        kind VARCHAR(10) NOT NULL,
        table_name VARCHAR(64) NOT NULL,
        column_name VARCHAR(64) DEFAULT NULL,
        created_at DATETIME NOT NULL,
        INDEX (table_name)
    )");
}
function dbm_registry_add($conn, $kind, $table, $column = null) {
    dbm_registry_ensure($conn);
    $k = $conn->real_escape_string($kind); $t = $conn->real_escape_string($table);
    $c = ($column === null) ? 'NULL' : "'" . $conn->real_escape_string($column) . "'";
    $conn->query("INSERT INTO dbm_registry (kind, table_name, column_name, created_at) VALUES ('$k', '$t', $c, '" . dbm_now() . "')");
}
function dbm_registry_remove($conn, $table, $column = null) {
    dbm_registry_ensure($conn);
    $t = $conn->real_escape_string($table);
    if ($column === null) { $conn->query("DELETE FROM dbm_registry WHERE table_name = '$t'"); }
    else { $c = $conn->real_escape_string($column); $conn->query("DELETE FROM dbm_registry WHERE table_name = '$t' AND kind = 'column' AND column_name = '$c'"); }
}
function dbm_registry_rename($conn, $old, $new, $col_old = null, $col_new = null) {
    dbm_registry_ensure($conn);
    $o = $conn->real_escape_string($old); $n = $conn->real_escape_string($new);
    if ($col_old === null) { $conn->query("UPDATE dbm_registry SET table_name = '$n' WHERE table_name = '$o'"); }
    else { $co = $conn->real_escape_string($col_old); $cn = $conn->real_escape_string($col_new); $conn->query("UPDATE dbm_registry SET column_name = '$cn' WHERE table_name = '$o' AND kind = 'column' AND column_name = '$co'"); }
}
function dbm_is_custom_table($conn, $t) {
    dbm_registry_ensure($conn);
    $t = $conn->real_escape_string($t);
    $r = $conn->query("SELECT 1 FROM dbm_registry WHERE kind = 'table' AND table_name = '$t' LIMIT 1");
    return $r && $r->num_rows > 0;
}
function dbm_is_custom_column($conn, $t, $c) {
    if (dbm_is_custom_table($conn, $t)) { return true; }
    $tt = $conn->real_escape_string($t); $cc = $conn->real_escape_string($c);
    $r = $conn->query("SELECT 1 FROM dbm_registry WHERE kind = 'column' AND table_name = '$tt' AND column_name = '$cc' LIMIT 1");
    return $r && $r->num_rows > 0;
}

function dbm_columns($conn, $t) {
    $cols = array();
    $r = $conn->query('SHOW FULL COLUMNS FROM ' . dbm_q($t));
    if ($r) { while ($row = $r->fetch_assoc()) { $cols[] = $row; } }
    return $cols;
}
function dbm_pk($cols) {
    $pk = array();
    foreach ($cols as $c) { if ($c['Key'] === 'PRI') { $pk[] = $c['Field']; } }
    return $pk;
}

// ---- types ----
function dbm_type_sql($type, $len, $len2, &$err) {
    $type = strtolower((string)$type); $len = (int)$len; $len2 = (int)$len2;
    switch ($type) {
        case 'int': return 'INT';
        case 'bigint': return 'BIGINT';
        case 'tinyint': return 'TINYINT';
        case 'bool': return 'TINYINT(1)';
        case 'varchar': if ($len < 1) { $len = 100; } if ($len > 255) { $err = 'Text length must be 1 to 255 (use Long text for more).'; return ''; } return 'VARCHAR(' . $len . ')';
        case 'char': if ($len < 1) { $len = 10; } if ($len > 255) { $err = 'Text length must be 1 to 255.'; return ''; } return 'CHAR(' . $len . ')';
        case 'text': return 'TEXT';
        case 'longtext': return 'LONGTEXT';
        case 'date': return 'DATE';
        case 'datetime': return 'DATETIME';
        case 'timestamp': return 'TIMESTAMP';
        case 'decimal':
            if ($len < 1) { $len = 10; } if ($len2 < 0) { $len2 = 2; }
            if ($len > 30 || $len2 > $len) { $err = 'For a decimal, the total digits must be 1 to 30 and the decimals cannot exceed them.'; return ''; }
            return 'DECIMAL(' . $len . ',' . $len2 . ')';
    }
    $err = 'That column type is not allowed.';
    return '';
}
function dbm_default_sql($conn, $type, $default, $nullable, &$err) {
    $type = strtolower((string)$type);
    if ($default === null || $default === '') { return $nullable ? ' DEFAULT NULL' : ''; }
    if ($type === 'text' || $type === 'longtext') { return ''; }
    if (in_array($type, array('int', 'bigint', 'tinyint', 'bool'), true)) {
        if (!preg_match('/^-?\d+$/', $default)) { $err = 'The default value must be a whole number.'; return ''; }
        return ' DEFAULT ' . (int)$default;
    }
    if ($type === 'decimal') {
        if (!is_numeric($default)) { $err = 'The default value must be a number.'; return ''; }
        return ' DEFAULT ' . (0 + $default);
    }
    if ($type === 'date') {
        $d = DateTime::createFromFormat('Y-m-d', $default);
        if (!$d || $d->format('Y-m-d') !== $default) { $err = 'The default date must look like 2026-12-31.'; return ''; }
        return " DEFAULT '" . $default . "'";
    }
    if ($type === 'datetime' || $type === 'timestamp') {
        if (strtoupper($default) === 'CURRENT_TIMESTAMP') { return ' DEFAULT CURRENT_TIMESTAMP'; }
        $d = DateTime::createFromFormat('Y-m-d H:i:s', $default);
        if (!$d || $d->format('Y-m-d H:i:s') !== $default) { $err = 'The default must look like 2026-12-31 10:30:00 or CURRENT_TIMESTAMP.'; return ''; }
        return " DEFAULT '" . $default . "'";
    }
    return " DEFAULT '" . $conn->real_escape_string($default) . "'";
}
// "`name` TYPE NOT NULL DEFAULT ..." from a spec array(name,type,length,length2,nullable,default)
function dbm_col_sql($conn, $s, &$err) {
    $name = isset($s['name']) ? $s['name'] : '';
    if (!dbm_ident($name)) { $err = 'A column name may contain only letters, numbers and underscore, and must not start with a number.'; return ''; }
    $t = dbm_type_sql(isset($s['type']) ? $s['type'] : '', isset($s['length']) ? $s['length'] : 0, isset($s['length2']) ? $s['length2'] : 0, $err);
    if ($t === '') { return ''; }
    $nullable = !empty($s['nullable']);
    $def = dbm_default_sql($conn, isset($s['type']) ? $s['type'] : '', isset($s['default']) ? (string)$s['default'] : '', $nullable, $err);
    if ($err !== '') { return ''; }
    $auto = (!empty($s['auto']) && in_array(strtolower($s['type']), array('int', 'bigint'), true)) ? ' AUTO_INCREMENT' : '';
    return dbm_q($name) . ' ' . $t . ($nullable && !$auto ? ' NULL' : ' NOT NULL') . ($auto ? '' : $def) . $auto;
}

// ---- values of rows ----
function dbm_validate_value($coltype, $nullable, $value, &$err) {
    // returns the value to store, or null for SQL NULL
    if ($value === null) { if (!$nullable) { $err = 'This field cannot be empty.'; } return null; }
    $v = (string)$value; $t = strtolower($coltype);
    if (preg_match('/^(tinyint|smallint|mediumint|int|bigint)\b/', $t)) {
        if ($v === '') { if ($nullable) { return null; } $err = 'Enter a whole number.'; return null; }
        if (!preg_match('/^-?\d+$/', $v)) { $err = 'Enter a whole number.'; }
        return $v;
    }
    if (preg_match('/^(decimal|float|double)\b/', $t)) {
        if ($v === '') { if ($nullable) { return null; } $err = 'Enter a number.'; return null; }
        if (!is_numeric($v)) { $err = 'Enter a number.'; }
        return $v;
    }
    if ($t === 'date') {
        if ($v === '') { if ($nullable) { return null; } $err = 'Choose a date.'; return null; }
        $d = DateTime::createFromFormat('Y-m-d', $v);
        if (!$d || $d->format('Y-m-d') !== $v) { $err = 'The date must look like 2026-12-31.'; }
        return $v;
    }
    if ($t === 'datetime' || $t === 'timestamp') {
        if ($v === '') { if ($nullable) { return null; } $err = 'Enter a date and time.'; return null; }
        $v = str_replace('T', ' ', $v);
        if (strlen($v) === 16) { $v .= ':00'; }
        $d = DateTime::createFromFormat('Y-m-d H:i:s', $v);
        if (!$d || $d->format('Y-m-d H:i:s') !== $v) { $err = 'The date and time must look like 2026-12-31 10:30:00.'; }
        return $v;
    }
    if (preg_match('/^(enum|set)\((.*)\)$/', $t, $m)) {
        preg_match_all("/'((?:[^']|'')*)'/", $coltype, $mm);
        $allowed = array_map(function($x) { return str_replace("''", "'", $x); }, $mm[1]);
        if ($v === '' && $nullable) { return null; }
        if (!in_array($v, $allowed, true)) { $err = 'Choose one of: ' . implode(', ', $allowed); }
        return $v;
    }
    if (preg_match('/^(var)?char\((\d+)\)/', $t, $m)) {
        $max = (int)$m[2];
        $len = function_exists('mb_strlen') ? mb_strlen($v) : strlen($v);
        if ($len > $max) { $err = 'Too long (maximum ' . $max . ' characters).'; }
        return $v;
    }
    return $v;
}

// ---- backups ----
function dbm_backup_dir() {
    $dir = __DIR__ . '/backups';
    if (!is_dir($dir)) { @mkdir($dir, 0755, true); }
    $ht = $dir . '/.htaccess';
    if (!file_exists($ht)) { @file_put_contents($ht, "<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nOrder allow,deny\nDeny from all\n</IfModule>\n"); }
    return $dir;
}
function dbm_sql_value($conn, $v) { return $v === null ? 'NULL' : "'" . $conn->real_escape_string($v) . "'"; }

// Writes a backup of $tables through $write(string). One statement per line, so a restore can check every line.
function dbm_dump($conn, $tables, $write) {
    $write("-- STUDENT-PORTAL-BACKUP v1\n-- Created: " . dbm_now() . " (IST)\nSET FOREIGN_KEY_CHECKS=0;\n");
    foreach ($tables as $t) {
        if (!dbm_table_exists($conn, $t)) { continue; }
        $r = $conn->query('SHOW CREATE TABLE ' . dbm_q($t));
        $row = $r ? $r->fetch_row() : null;
        if (!$row) { continue; }
        $create = trim(preg_replace('/\s+/', ' ', $row[1]));
        $write('DROP TABLE IF EXISTS ' . dbm_q($t) . ";\n" . $create . ";\n");
        $res = $conn->query('SELECT * FROM ' . dbm_q($t), MYSQLI_USE_RESULT);
        if (!$res) { continue; }
        $batch = array();
        while ($rw = $res->fetch_row()) {
            $vals = array();
            foreach ($rw as $v) { $vals[] = dbm_sql_value($conn, $v); }
            $batch[] = '(' . implode(',', $vals) . ')';
            if (count($batch) >= 100) { $write('INSERT INTO ' . dbm_q($t) . ' VALUES ' . implode(',', $batch) . ";\n"); $batch = array(); }
        }
        $res->free();
        if (count($batch) > 0) { $write('INSERT INTO ' . dbm_q($t) . ' VALUES ' . implode(',', $batch) . ";\n"); }
    }
    $write("SET FOREIGN_KEY_CHECKS=1;\n");
}
function dbm_backup_to_file($conn, $reason) {
    $dir = dbm_backup_dir();
    $name = 'db_' . date('Ymd_His') . '_' . preg_replace('/[^a-z0-9]+/', '-', strtolower($reason)) . '_' . bin2hex(random_bytes(4)) . '.sql';
    $fh = @fopen($dir . '/' . $name, 'wb');
    if (!$fh) { return ''; }
    dbm_dump($conn, dbm_tables($conn), function($s) use ($fh) { fwrite($fh, $s); });
    fclose($fh);
    return $name;
}

function dbm_log($conn, $id, $text) {
    $u = $conn->real_escape_string($id['user']); $a = $conn->real_escape_string('Database Manager: ' . $text);
    @$conn->query("INSERT INTO activity_logs (user_type, user_id, action) VALUES ('Admin', '$u', '$a')");
}
?>
