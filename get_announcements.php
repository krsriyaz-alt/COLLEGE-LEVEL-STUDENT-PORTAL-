<?php
require_once 'db.php';
header('Content-Type: application/json');

$reg_no    = isset($_GET['reg_no']) ? $conn->real_escape_string(trim($_GET['reg_no'])) : '';
$dept_name = isset($_GET['dept_name']) ? $conn->real_escape_string(trim($_GET['dept_name'])) : '';
$user_type = isset($_GET['user_type']) ? strtolower(trim($_GET['user_type'])) : '';

$sql = '';

if (!empty($reg_no)) {
    // 🔥 மாணவர் லாகின்: அட்மின்/ALL-broadcast மற்றும் தனது டிபார்ட்மென்ட் அனுப்பிய மெசேஜ் மட்டும் காட்டும் 🔥
    $s_query = $conn->query("SELECT department_name FROM students WHERE reg_no = '$reg_no'");
    $s_dept = '';
    if ($s_query && $s_query->num_rows > 0) {
        $s_data = $s_query->fetch_assoc();
        $s_dept = $conn->real_escape_string(trim($s_data['department_name']));
    }
    // TRIM() on sender_dept guards against stray spaces saved in the DB so
    // 'BCA' and 'BCA ' are still treated as the same department.
    $sql = "SELECT * FROM announcements WHERE (TRIM(sender_dept) = 'ALL' OR TRIM(sender_dept) = '$s_dept') AND (target_users = 'ALL' OR FIND_IN_SET('$reg_no', target_users)) ORDER BY id DESC";

} else if (!empty($dept_name)) {
    // 🔥 Department லாகின்: அட்மின்/ALL-broadcast மற்றும் அந்த டிபார்ட்மென்ட் அனுப்பிய மெசேஜ் மட்டும் காட்டும் 🔥
    $sql = "SELECT * FROM announcements WHERE TRIM(sender_dept) = 'ALL' OR TRIM(sender_dept) = '$dept_name' ORDER BY id DESC";

} else if ($user_type === 'admin') {
    // 🔥 Admin லாகின்: அனைத்து மெசேஜ்களையும் காட்டும் 🔥
    $sql = "SELECT * FROM announcements ORDER BY id DESC";
}
// 🔒 Safety default: if a request has none of reg_no / dept_name / user_type=admin,
// $sql is never set, so nothing runs below and an empty array is returned.
// (Old code fell through to "show everything" here — that silently leaked every
// department's announcements to any caller that forgot to send its identity.)

// ⏰ Self-calibrating timezone fix: rather than guessing which timezone the DB/host
// clock is set to (InfinityFree doesn't expose this, and it isn't plain UTC here),
// ask the DB what time IT thinks "now" is, compare that to true IST "now", and
// apply that exact gap to every announcement timestamp below. This stays correct
// no matter what the host's actual clock offset is.
$offsetSeconds = 0;
$dbNowRes = $conn->query("SELECT NOW() AS db_now");
if ($dbNowRes) {
    $dbNowRow = $dbNowRes->fetch_assoc();
    $dbNowTs = strtotime($dbNowRow['db_now']);
    if ($dbNowTs !== false) {
        $trueIstTs = (new DateTime('now', new DateTimeZone('Asia/Kolkata')))->getTimestamp();
        $offsetSeconds = $trueIstTs - $dbNowTs;
    }
}

$data = [];
if ($sql !== '') {
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            if (!empty($row['date'])) {
                $rawTs = strtotime($row['date']);
                $row['date'] = ($rawTs !== false) ? date('d M Y, h:i A', $rawTs + $offsetSeconds) : $row['date'];
            }
            $data[] = $row;
        }
    }
}

echo json_encode($data);
$conn->close();
?>
