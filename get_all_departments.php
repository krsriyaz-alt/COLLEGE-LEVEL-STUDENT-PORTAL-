<?php
require 'db.php'; // டேட்டாபேஸ் கனெக்ஷன்
header('Content-Type: application/json');

$names = [];
$result = $conn->query("SELECT department_name FROM departments ORDER BY department_name ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        if (!empty($row['department_name'])) {
            $names[] = $row['department_name'];
        }
    }
}
echo json_encode($names);
$conn->close();
?>
