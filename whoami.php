<?php
// portal-build: 2026-12-03-a

// Diagnostic: open this address in the browser AFTER logging in. It shows what the server thinks your login is.
// (No passwords or data - just the role.)  Once everything works you can delete this file.
header('Content-Type: application/json');
require 'db.php';
if (!file_exists(__DIR__ . '/auth.php')) {
    echo json_encode(array('problem' => 'auth.php is missing on the server - upload it next to the other files'));
    exit();
}
require_once 'auth.php';
$id = portal_identity($conn);
echo json_encode(array(
    'logged_in_as' => $id['role'],
    'user'         => $id['user'],
    'department'   => $id['dept'],
    'year'         => $id['year'],
    'section'      => $id['section'],
    'note'         => $id['role'] === null ? 'The server does not see a login. Log in again; if this stays empty after logging in, tell the developer.' : 'ok'
));
?>
