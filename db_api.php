<?php
// Database Manager API - the administrator can look at, edit and restructure the database from the front end.
require 'db.php';
require_once 'auth.php';
require_once 'dbm.php';
mysqli_report(MYSQLI_REPORT_OFF);
@ini_set('display_errors', '0');
@set_time_limit(60);

$me = dbm_require_admin($conn);
$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';
if ($action === 'token') { dbm_json(array('ok' => true, 'csrf' => dbm_token())); }
$read_only = in_array($action, array('tables', 'columns', 'rows'), true);
if ($_SERVER['REQUEST_METHOD'] === 'POST') { dbm_check_token(); }
elseif (!$read_only) { dbm_fail('This action must be sent with POST.', 405); }

// run a prepared statement; every value is bound as text, never pasted into the SQL
function dbm_exec($conn, $sql, $params, &$err) {
    $stmt = $conn->prepare($sql);
    if (!$stmt) { $err = $conn->error; return false; }
    if (count($params) > 0) {
        $refs = array();
        foreach ($params as $k => $v) { $refs[$k] = &$params[$k]; }
        array_unshift($refs, str_repeat('s', count($params)));
        call_user_func_array(array($stmt, 'bind_param'), $refs);
    }
    if (!$stmt->execute()) { $err = $stmt->error; $stmt->close(); return false; }
    return $stmt;
}
function need_table($conn) {
    $t = isset($_REQUEST['table']) ? $_REQUEST['table'] : '';
    if (!dbm_table_exists($conn, $t)) { dbm_fail('That table does not exist.'); }
    return $t;
}
function need_custom_table($conn, $t, $what) {
    if (!dbm_is_custom_table($conn, $t)) { dbm_fail('The ' . $what . ' of a built-in table is locked because the portal depends on it. You can ' . $what . ' only tables you created here.'); }
}
function need_custom_column($conn, $t, $c, $what) {
    if (!dbm_is_custom_column($conn, $t, $c)) { dbm_fail('The column ' . $c . ' belongs to the portal, so it cannot be ' . $what . '. You can change only columns you added here.'); }
}
function json_post($key) { $v = isset($_POST[$key]) ? json_decode($_POST[$key], true) : null; return is_array($v) ? $v : array(); }
function col_map($cols) { $m = array(); foreach ($cols as $c) { $m[$c['Field']] = $c; } return $m; }
$LOGIN_TABLES = array('admins', 'departments', 'staff', 'registrars');

switch ($action) {

case 'tables':
    $out = array();
    foreach (dbm_tables($conn) as $t) {
        $cnt = 0; $r = $conn->query('SELECT COUNT(*) FROM ' . dbm_q($t));
        if ($r) { $row = $r->fetch_row(); $cnt = (int)$row[0]; }
        $size = 0;
        $i = $conn->query("SELECT data_length + index_length FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = '" . $conn->real_escape_string($t) . "'");
        if ($i) { $row = $i->fetch_row(); $size = (int)$row[0]; }
        $out[] = array('name' => $t, 'rows' => $cnt, 'size' => $size, 'custom' => dbm_is_custom_table($conn, $t), 'system' => ($t === 'dbm_registry'));
    }
    dbm_json(array('ok' => true, 'tables' => $out));

case 'columns':
    $t = need_table($conn);
    $cols = dbm_columns($conn, $t);
    $out = array();
    foreach ($cols as $c) {
        $out[] = array('field' => $c['Field'], 'type' => $c['Type'], 'nullable' => ($c['Null'] === 'YES'), 'key' => $c['Key'], 'default' => $c['Default'], 'extra' => $c['Extra'], 'custom' => dbm_is_custom_column($conn, $t, $c['Field']));
    }
    dbm_json(array('ok' => true, 'table' => $t, 'custom_table' => dbm_is_custom_table($conn, $t), 'columns' => $out, 'pk' => dbm_pk($cols)));

case 'rows':
    $t = need_table($conn);
    $cols = dbm_columns($conn, $t); $pk = dbm_pk($cols); $names = array();
    foreach ($cols as $c) { $names[] = $c['Field']; }
    $page = max(1, (int)(isset($_REQUEST['page']) ? $_REQUEST['page'] : 1));
    $per = min(200, max(5, (int)(isset($_REQUEST['per']) ? $_REQUEST['per'] : 50)));
    $sort = isset($_REQUEST['sort']) ? $_REQUEST['sort'] : '';
    if (!in_array($sort, $names, true)) { $sort = count($pk) ? $pk[0] : $names[0]; }
    $dir = (isset($_REQUEST['dir']) && strtolower($_REQUEST['dir']) === 'desc') ? 'DESC' : 'ASC';
    $q = isset($_REQUEST['q']) ? trim($_REQUEST['q']) : '';
    $where = ''; $params = array();
    if ($q !== '') {
        $like = '%' . str_replace(array('\\', '%', '_'), array('\\\\', '\\%', '\\_'), $q) . '%';
        $parts = array();
        foreach ($names as $n) { $parts[] = 'CAST(' . dbm_q($n) . ' AS CHAR) LIKE ?'; $params[] = $like; }
        $where = ' WHERE ' . implode(' OR ', $parts);
    }
    $err = '';
    $st = dbm_exec($conn, 'SELECT COUNT(*) FROM ' . dbm_q($t) . $where, $params, $err);
    if (!$st) { dbm_fail('Could not read the table: ' . $err); }
    $cr = $st->get_result(); $total = 0; if ($cr) { $x = $cr->fetch_row(); $total = (int)$x[0]; } $st->close();
    $p2 = $params; $p2[] = (string)$per; $p2[] = (string)(($page - 1) * $per);
    $st = dbm_exec($conn, 'SELECT * FROM ' . dbm_q($t) . $where . ' ORDER BY ' . dbm_q($sort) . ' ' . $dir . ' LIMIT ? OFFSET ?', $p2, $err);
    if (!$st) { dbm_fail('Could not read the table: ' . $err); }
    $rr = $st->get_result(); $rows = array();
    if ($rr) { while ($row = $rr->fetch_assoc()) {
        if (isset($row['password']) && $row['password'] !== '' && $row['password'] !== null) { $row['password'] = '********'; }
        $rows[] = $row;
    } }
    $st->close();
    dbm_json(array('ok' => true, 'rows' => $rows, 'total' => $total, 'page' => $page, 'per' => $per, 'pk' => $pk, 'sort' => $sort, 'dir' => $dir));

case 'insert_row':
case 'update_row':
    $t = need_table($conn);
    $cols = dbm_columns($conn, $t); $map = col_map($cols); $pk = dbm_pk($cols);
    $vals = json_post('values'); $set = array(); $params = array();
    foreach ($vals as $name => $value) {
        if (!isset($map[$name])) { dbm_fail('Unknown column: ' . $name); }
        $c = $map[$name]; $nullable = ($c['Null'] === 'YES');
        if (stripos($c['Extra'], 'generated') !== false) { continue; }
        if ($name === 'password' && in_array($t, $LOGIN_TABLES, true)) {
            if ($value === '' || $value === null) { continue; }              // blank = keep the old password
            $set[$name] = password_hash((string)$value, PASSWORD_DEFAULT); continue;
        }
        $err = '';
        $v = dbm_validate_value($c['Type'], $nullable, $value, $err);
        if ($err !== '') { dbm_fail($name . ': ' . $err); }
        $set[$name] = $v;
    }
    if ($action === 'insert_row') {
        foreach ($cols as $c) {
            $n = $c['Field'];
            if (!array_key_exists($n, $set) && $c['Null'] === 'NO' && $c['Default'] === null && stripos($c['Extra'], 'auto_increment') === false && stripos($c['Extra'], 'generated') === false) {
                dbm_fail($n . ' is required.');
            }
        }
        $names = array_keys($set);
        $sql = count($names) ? 'INSERT INTO ' . dbm_q($t) . ' (' . implode(',', array_map('dbm_q', $names)) . ') VALUES (' . implode(',', array_fill(0, count($names), '?')) . ')' : 'INSERT INTO ' . dbm_q($t) . ' () VALUES ()';
        $err = ''; $st = dbm_exec($conn, $sql, array_values($set), $err);
        if (!$st) { dbm_fail('Could not add the row: ' . $err); }
        $new_id = $conn->insert_id; $st->close();
        dbm_log($conn, $me, 'added a row to ' . $t);
        dbm_json(array('ok' => true, 'insert_id' => $new_id));
    }
    // update
    $key = json_post('pk');
    if (!count($pk)) { dbm_fail('This table has no primary key, so a single row cannot be edited safely.'); }
    foreach ($pk as $k) { if (!array_key_exists($k, $key)) { dbm_fail('Missing the key value for ' . $k . '.'); } }
    if (!count($set)) { dbm_json(array('ok' => true, 'changed' => 0)); }
    $sets = array(); $params = array();
    foreach ($set as $n => $v) { $sets[] = dbm_q($n) . ' = ?'; $params[] = $v; }
    $w = array(); foreach ($pk as $k) { $w[] = dbm_q($k) . ' = ?'; $params[] = (string)$key[$k]; }
    $err = ''; $st = dbm_exec($conn, 'UPDATE ' . dbm_q($t) . ' SET ' . implode(', ', $sets) . ' WHERE ' . implode(' AND ', $w) . ' LIMIT 1', $params, $err);
    if (!$st) { dbm_fail('Could not save the row: ' . $err); }
    $aff = $st->affected_rows; $st->close();
    dbm_log($conn, $me, 'edited a row in ' . $t);
    dbm_json(array('ok' => true, 'changed' => $aff));

case 'delete_row':
    $t = need_table($conn);
    $cols = dbm_columns($conn, $t); $pk = dbm_pk($cols); $key = json_post('pk');
    if (!count($pk)) { dbm_fail('This table has no primary key, so a single row cannot be deleted safely.'); }
    $w = array(); $params = array();
    foreach ($pk as $k) { if (!array_key_exists($k, $key)) { dbm_fail('Missing the key value for ' . $k . '.'); } $w[] = dbm_q($k) . ' = ?'; $params[] = (string)$key[$k]; }
    if ($t === 'admins') {
        $n = $conn->query('SELECT COUNT(*) FROM admins'); $nr = $n ? $n->fetch_row() : array(0);
        if ((int)$nr[0] <= 1) { dbm_fail('You cannot delete the only administrator.'); }
    }
    $err = ''; $st = dbm_exec($conn, 'DELETE FROM ' . dbm_q($t) . ' WHERE ' . implode(' AND ', $w) . ' LIMIT 1', $params, $err);
    if (!$st) { dbm_fail('Could not delete the row: ' . $err); }
    $aff = $st->affected_rows; $st->close();
    dbm_log($conn, $me, 'deleted a row from ' . $t);
    dbm_json(array('ok' => true, 'deleted' => $aff));

case 'add_column':
    $t = need_table($conn);
    $spec = array('name' => isset($_POST['name']) ? $_POST['name'] : '', 'type' => isset($_POST['type']) ? $_POST['type'] : '', 'length' => isset($_POST['length']) ? $_POST['length'] : 0, 'length2' => isset($_POST['length2']) ? $_POST['length2'] : 0, 'nullable' => !empty($_POST['nullable']), 'default' => isset($_POST['default']) ? $_POST['default'] : '');
    $err = ''; $def = dbm_col_sql($conn, $spec, $err);
    if ($err !== '') { dbm_fail($err); }
    $map = col_map(dbm_columns($conn, $t));
    if (isset($map[$spec['name']])) { dbm_fail('A column named ' . $spec['name'] . ' already exists.'); }
    $after = '';
    if (!empty($_POST['after']) && isset($map[$_POST['after']])) { $after = ' AFTER ' . dbm_q($_POST['after']); }
    if (!$conn->query('ALTER TABLE ' . dbm_q($t) . ' ADD COLUMN ' . $def . $after)) { dbm_fail('Could not add the column: ' . $conn->error); }
    dbm_registry_add($conn, 'column', $t, $spec['name']);
    dbm_log($conn, $me, 'added column ' . $spec['name'] . ' to ' . $t);
    dbm_json(array('ok' => true));

case 'modify_column':
    $t = need_table($conn); $name = isset($_POST['name']) ? $_POST['name'] : '';
    $map = col_map(dbm_columns($conn, $t));
    if (!isset($map[$name])) { dbm_fail('That column does not exist.'); }
    need_custom_column($conn, $t, $name, 'changed');
    $spec = array('name' => $name, 'type' => isset($_POST['type']) ? $_POST['type'] : '', 'length' => isset($_POST['length']) ? $_POST['length'] : 0, 'length2' => isset($_POST['length2']) ? $_POST['length2'] : 0, 'nullable' => !empty($_POST['nullable']), 'default' => isset($_POST['default']) ? $_POST['default'] : '');
    $err = ''; $def = dbm_col_sql($conn, $spec, $err);
    if ($err !== '') { dbm_fail($err); }
    $bk = dbm_backup_to_file($conn, 'before-change-column');
    if ($bk === '') { dbm_fail('A safety backup could not be written, so nothing was changed.'); }
    if (!$conn->query('ALTER TABLE ' . dbm_q($t) . ' MODIFY COLUMN ' . $def)) { dbm_fail('Could not change the column: ' . $conn->error); }
    dbm_log($conn, $me, 'changed column ' . $name . ' of ' . $t . ' (backup ' . $bk . ')');
    dbm_json(array('ok' => true, 'backup' => $bk));

case 'rename_column':
    $t = need_table($conn); $old = isset($_POST['name']) ? $_POST['name'] : ''; $new = isset($_POST['new_name']) ? $_POST['new_name'] : '';
    $map = col_map(dbm_columns($conn, $t));
    if (!isset($map[$old])) { dbm_fail('That column does not exist.'); }
    need_custom_column($conn, $t, $old, 'renamed');
    if (!dbm_ident($new)) { dbm_fail('A column name may contain only letters, numbers and underscore, and must not start with a number.'); }
    if (isset($map[$new])) { dbm_fail('A column named ' . $new . ' already exists.'); }
    $c = $map[$old];
    $def = dbm_q($new) . ' ' . $c['Type'] . ($c['Null'] === 'YES' ? ' NULL' : ' NOT NULL');
    if ($c['Default'] !== null) { $def .= (preg_match('/^current_timestamp/i', $c['Default']) ? ' DEFAULT ' . $c['Default'] : " DEFAULT '" . $conn->real_escape_string($c['Default']) . "'"); }
    elseif ($c['Null'] === 'YES') { $def .= ' DEFAULT NULL'; }
    if (stripos($c['Extra'], 'auto_increment') !== false) { $def .= ' AUTO_INCREMENT'; }
    $bk = dbm_backup_to_file($conn, 'before-rename-column');
    if ($bk === '') { dbm_fail('A safety backup could not be written, so nothing was changed.'); }
    if (!$conn->query('ALTER TABLE ' . dbm_q($t) . ' CHANGE ' . dbm_q($old) . ' ' . $def)) { dbm_fail('Could not rename the column: ' . $conn->error); }
    dbm_registry_rename($conn, $t, $t, $old, $new);
    dbm_log($conn, $me, 'renamed column ' . $old . ' to ' . $new . ' in ' . $t);
    dbm_json(array('ok' => true, 'backup' => $bk));

case 'drop_column':
    $t = need_table($conn); $name = isset($_POST['name']) ? $_POST['name'] : '';
    $map = col_map(dbm_columns($conn, $t));
    if (!isset($map[$name])) { dbm_fail('That column does not exist.'); }
    need_custom_column($conn, $t, $name, 'deleted');
    if (!isset($_POST['confirm']) || $_POST['confirm'] !== $name) { dbm_fail('Type the column name to confirm.'); }
    if (count($map) <= 1) { dbm_fail('A table must keep at least one column.'); }
    $bk = dbm_backup_to_file($conn, 'before-drop-column');
    if ($bk === '') { dbm_fail('A safety backup could not be written, so nothing was changed.'); }
    if (!$conn->query('ALTER TABLE ' . dbm_q($t) . ' DROP COLUMN ' . dbm_q($name))) { dbm_fail('Could not delete the column: ' . $conn->error); }
    dbm_registry_remove($conn, $t, $name);
    dbm_log($conn, $me, 'deleted column ' . $name . ' from ' . $t . ' (backup ' . $bk . ')');
    dbm_json(array('ok' => true, 'backup' => $bk));

case 'create_table':
    $name = isset($_POST['name']) ? $_POST['name'] : '';
    if (!dbm_ident($name) || stripos($name, 'dbm_') === 0) { dbm_fail('A table name may contain only letters, numbers and underscore, must not start with a number, and must not start with dbm_.'); }
    if (dbm_table_exists($conn, $name)) { dbm_fail('A table named ' . $name . ' already exists.'); }
    $specs = json_post('columns');
    if (!count($specs)) { dbm_fail('Add at least one column.'); }
    $defs = array(); $pkc = array(); $seen = array();
    foreach ($specs as $s) {
        $err = ''; $d = dbm_col_sql($conn, $s, $err);
        if ($err !== '') { dbm_fail($err); }
        if (isset($seen[strtolower($s['name'])])) { dbm_fail('The column ' . $s['name'] . ' is listed twice.'); }
        $seen[strtolower($s['name'])] = true;
        $defs[] = $d;
        if (!empty($s['pk'])) { $pkc[] = dbm_q($s['name']); }
    }
    if (count($pkc)) { $defs[] = 'PRIMARY KEY (' . implode(',', $pkc) . ')'; }
    if (!$conn->query('CREATE TABLE ' . dbm_q($name) . ' (' . implode(', ', $defs) . ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4')) { dbm_fail('Could not create the table: ' . $conn->error); }
    dbm_registry_add($conn, 'table', $name);
    dbm_log($conn, $me, 'created table ' . $name);
    dbm_json(array('ok' => true));

case 'rename_table':
    $t = need_table($conn); $new = isset($_POST['new_name']) ? $_POST['new_name'] : '';
    need_custom_table($conn, $t, 'rename');
    if (!dbm_ident($new) || stripos($new, 'dbm_') === 0) { dbm_fail('A table name may contain only letters, numbers and underscore, must not start with a number, and must not start with dbm_.'); }
    if (dbm_table_exists($conn, $new)) { dbm_fail('A table named ' . $new . ' already exists.'); }
    if (!$conn->query('RENAME TABLE ' . dbm_q($t) . ' TO ' . dbm_q($new))) { dbm_fail('Could not rename the table: ' . $conn->error); }
    dbm_registry_rename($conn, $t, $new);
    dbm_log($conn, $me, 'renamed table ' . $t . ' to ' . $new);
    dbm_json(array('ok' => true));

case 'drop_table':
case 'truncate_table':
    $t = need_table($conn);
    need_custom_table($conn, $t, $action === 'drop_table' ? 'delete' : 'empty');
    if (!isset($_POST['confirm']) || $_POST['confirm'] !== $t) { dbm_fail('Type the table name to confirm.'); }
    $bk = dbm_backup_to_file($conn, $action === 'drop_table' ? 'before-drop-table' : 'before-empty-table');
    if ($bk === '') { dbm_fail('A safety backup could not be written, so nothing was changed.'); }
    $sql = ($action === 'drop_table' ? 'DROP TABLE ' : 'TRUNCATE TABLE ') . dbm_q($t);
    if (!$conn->query($sql)) { dbm_fail('Could not complete this: ' . $conn->error); }
    if ($action === 'drop_table') { dbm_registry_remove($conn, $t); }
    dbm_log($conn, $me, ($action === 'drop_table' ? 'deleted table ' : 'emptied table ') . $t . ' (backup ' . $bk . ')');
    dbm_json(array('ok' => true, 'backup' => $bk));

default:
    dbm_fail('Unknown action.');
}
?>
