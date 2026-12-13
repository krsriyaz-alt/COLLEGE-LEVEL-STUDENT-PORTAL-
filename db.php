<?php
// portal-build: 2026-12-03-a
require_once __DIR__ . '/db_prefix.php';
// இங்க உங்க சர்வர்ல கொடுத்திருக்கிற டீடைல்ஸை போடுங்க
$host = ""; // உங்க cPanel-ல இருக்கிற Hostname
$user = "";             // உங்க Username
$pass = "";             // உங்க ஹோஸ்டிங் அக்கவுண்ட் Password
$dbname = "";    // உங்க டேட்டாபேஸ் Name

$conn = new PortalDb($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>