<?php
// portal-build: 2026-12-03-a

// db_prefix.php - one place that decides how every table of the portal is named.
// Every table starts with DB_PREFIX (for example csd_sethi_students), so the portal can share a database with other projects.
// To change the prefix, change the next line AND rename the tables with the same prefix (see the SQL files).
if (!defined('DB_PREFIX')) { define('DB_PREFIX', 'csd_sethi_'); }

// The tables of the portal. Every file keeps writing plain names (students, staff ...) in its SQL; the prefix is added here.
function db_portal_tables() {
    return array('students', 'admins', 'departments', 'staff', 'registrars', 'department_info', 'department_incharge',
                 'student_requests', 'announcements', 'activity_logs', 'otp_requests', 'student_history',
                 'birthday_wishes_sent', 'events', 'dbm_registry');
}

function db_prefix_words($sql) {
    static $re = null;
    if ($re === null) {
        $names = db_portal_tables();
        usort($names, function($a, $b) { return strlen($b) - strlen($a); });
        $re = '/\b(FROM|JOIN|INTO|UPDATE|TABLE|EXISTS|TRUNCATE)(\s+)(`?)(' . implode('|', $names) . ')(`?)(?=[\s;,()`]|$)/i';
    }
    return preg_replace($re, '$1$2$3' . DB_PREFIX . '$4$5', $sql);
}

// Adds the prefix to the table names of one SQL statement, never touching text inside quotes.
function db_prefix_sql($sql) {
    if (DB_PREFIX === '' || !is_string($sql)) { return $sql; }
    $out = ''; $buf = ''; $n = strlen($sql); $i = 0;
    while ($i < $n) {
        $c = $sql[$i];
        if ($c === "'" || $c === '"') {
            $j = $i + 1;
            while ($j < $n) {
                if ($sql[$j] === '\\') { $j += 2; continue; }
                if ($sql[$j] === $c) { if ($j + 1 < $n && $sql[$j + 1] === $c) { $j += 2; continue; } break; }
                $j++;
            }
            $seg = substr($sql, $i, $j - $i + 1);
            // SHOW TABLES LIKE 'staff' is a table name written as text
            if ($c === "'" && preg_match('/SHOW\s+TABLES\s+LIKE\s*$/i', $buf) && in_array(trim($seg, "'"), db_portal_tables(), true)) {
                $seg = "'" . DB_PREFIX . trim($seg, "'") . "'";
            }
            $out .= db_prefix_words($buf) . $seg; $buf = ''; $i = $j + 1; continue;
        }
        $buf .= $c; $i++;
    }
    return $out . db_prefix_words($buf);
}

// A normal database connection that adds the prefix to table names automatically.
class PortalDb extends mysqli {
    #[\ReturnTypeWillChange]
    public function query($query, $result_mode = MYSQLI_STORE_RESULT) { return parent::query(db_prefix_sql($query), $result_mode); }
    #[\ReturnTypeWillChange]
    public function prepare($query) { return parent::prepare(db_prefix_sql($query)); }
    #[\ReturnTypeWillChange]
    public function real_query($query) { return parent::real_query(db_prefix_sql($query)); }
}
?>
