<?php
// portal-build: 2026-12-03-a

error_reporting(E_ALL);
ini_set('display_errors', 0); 
ini_set('auto_detect_line_endings', TRUE); 
require 'db.php';
require_once 'auth.php';
require_once 'history.php';
mysqli_report(MYSQLI_REPORT_OFF); // a bad row now gets reported in the result instead of crashing the whole import (PHP 8.1+)
 
header('Content-Type: application/json');
 
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['csv_file'])) {
    // Only admin, department and staff can import. Department/staff imports stay inside their own department/class.
    $id = portal_identity($conn);
    if (!in_array($id['role'], array('admin', 'department', 'staff'), true)) {
        echo json_encode(['status' => 'error', 'message' => 'Your login has expired or you are not allowed to import. Please log in again.']);
        exit;
    }
    $skipped_other = 0;
    $file = $_FILES['csv_file']['tmp_name'];
    if (empty($file)) { echo json_encode(['status' => 'error', 'message' => 'No file uploaded!']); exit; }
 
    $valid_columns = [];
    $col_query = $conn->query("SHOW COLUMNS FROM students");
    while($row = $col_query->fetch_assoc()) { $valid_columns[] = $row['Field']; }
 
    $handle = fopen($file, "r");
    $bom = fread($handle, 3);
    if ($bom !== "\xEF\xBB\xBF") { rewind($handle); }
 
    $sample_line = fgets($handle);
    $delimiter = (substr_count($sample_line, ';') > substr_count($sample_line, ',')) ? ';' : ',';
    rewind($handle);
    if ($bom === "\xEF\xBB\xBF") { fread($handle, 3); }
 
    $headers = [];
    while (($row = fgetcsv($handle, 10000, $delimiter)) !== FALSE) {
        if (count(array_filter($row)) > 0) { $headers = $row; break; }
    }
 
    if (empty($headers)) { echo json_encode(['status' => 'error', 'message' => 'CSV file is totally empty or unreadable!']); exit; }
 
    function cleanHeader($str) { return strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $str)); }
 
    // 🔥 FIX #1: These 4 columns must NEVER be treated as numbers anywhere in this
    // script. They are ID strings, not quantities — leading zeros and full digit
    // length must be preserved exactly as typed/imported.
    $id_string_columns = ['aadhaar_no', 'umis_id', 'emis_id', 'abcd_id'];
 
    // 🔥 FIX #2: Detects Excel scientific-notation corruption (e.g. 8.74598E+11)
    // that happens when a CSV/Excel source file had these ID columns formatted
    // as "General"/"Number" instead of "Text". If we see this pattern, we do NOT
    // guess-reconstruct the original number (that data is already lossy/wrong by
    // the time it reaches this script) — we reject just that field and record a
    // warning so the admin knows to fix the source file and re-import that row.
    function looksLikeScientificNotation($val) {
        return preg_match('/^-?\d(\.\d+)?E\+?\d+$/i', trim($val));
    }

    // 🔥 FIX #5: 'dob' raw values from Excel/CSV can arrive in many formats
    // (Excel commonly exports as DD-MM-YYYY, or as a raw serial number if the
    // source cell was formatted as "Number"/"General"). MySQL's DATE column
    // only accepts YYYY-MM-DD — anything else it can't parse silently becomes
    // 0000-00-00. Convert here before the value ever reaches the DB. Returns
    // '' (blank) if the value truly can't be parsed, so it stays NULL/blank
    // instead of turning into a fake zero-date.
    function convertToMysqlDate($val) {
        $val = trim($val);
        if ($val === '') return '';
        if (is_numeric($val)) { // Excel serial date number
            return gmdate('Y-m-d', ((float)$val - 25569) * 86400);
        }
        foreach (['d-m-Y', 'd/m/Y', 'Y-m-d', 'm/d/Y', 'd.m.Y'] as $fmt) {
            $dt = DateTime::createFromFormat($fmt, $val);
            if ($dt && $dt->format($fmt) === $val) { return $dt->format('Y-m-d'); }
        }
        $ts = strtotime($val);
        return ($ts !== false) ? date('Y-m-d', $ts) : '';
    }
 
    $header_map = [
        cleanHeader('Register Number') => 'reg_no', cleanHeader('Reg No') => 'reg_no',
        cleanHeader('Application Number') => 'application_no', cleanHeader('Batch Year') => 'batch_year',
        cleanHeader('Year of Study') => 'year_of_study', cleanHeader('Department Name') => 'department_name',
        cleanHeader('Student Status') => 'student_status', cleanHeader('Mode of Education') => 'mode_of_edu',
        cleanHeader('Mode of Management') => 'mode_of_mgmt', cleanHeader('Section') => 'section',
        cleanHeader('Medium') => 'medium', cleanHeader('Part 1 Language') => 'part1_lang',
        cleanHeader('Hosteller (Yes/No)') => 'hosteller', cleanHeader('Hosteller') => 'hosteller',
        cleanHeader('Transport Mode') => 'transport_mode', cleanHeader('Special Category') => 'special_cat_status',
        cleanHeader('Special Category Type') => 'special_cat_type', cleanHeader('Date of Birth') => 'dob',
        cleanHeader('Student Name') => 'name', cleanHeader('Name') => 'name', cleanHeader('Gender') => 'gender',
        cleanHeader('Blood Group') => 'blood_group', cleanHeader('Phone Number') => 'phone', cleanHeader('Email ID') => 'email',
        cleanHeader('Nationality') => 'nationality', cleanHeader('Aadhaar Number') => 'aadhaar_no',
        cleanHeader('Aadhaar No') => 'aadhaar_no',
        cleanHeader('Community') => 'community', cleanHeader('Caste') => 'caste', cleanHeader('Religion') => 'religion',
        cleanHeader('Nativity') => 'nativity', cleanHeader('Mother Tongue') => 'mother_tongue', cleanHeader('First Graduate') => 'first_graduate',
        cleanHeader('UMIS ID') => 'umis_id', cleanHeader('EMIS ID') => 'emis_id', 
        // 🔥 FIX #3: was mapped to a non-existent column 'abc_id'. The real DB /
        // form field (see SYS_FIELDS on the front-end) is 'abcd_id'. Both common
        // header spellings now map to the correct column.
        cleanHeader('ABCD ID') => 'abcd_id', cleanHeader('ABC ID') => 'abcd_id',
        cleanHeader('Extra Curricular') => 'extra_curr', cleanHeader('Place Willing') => 'place_willing',
        cleanHeader('Passport') => 'passport', cleanHeader('Mode of Admission') => 'admission_mode',
        cleanHeader('Language Known') => 'language_known', cleanHeader('Why Choose College') => 'why_college',
        cleanHeader('10th Mark') => 'mark_10', cleanHeader('10th School Name') => 'school_10', cleanHeader('10th District') => 'district_10',
        cleanHeader('10th Board') => 'board_10', cleanHeader('12th Mark') => 'mark_12', cleanHeader('12th School Name') => 'school_12',
        cleanHeader('12th District') => 'district_12', cleanHeader('12th Board') => 'board_12', cleanHeader('Parent Status') => 'parent_status',
        cleanHeader('Guardian Name') => 'guardian_name', cleanHeader('Guardian Phone') => 'guardian_ph', cleanHeader('Guardian Place') => 'guardian_place',
        cleanHeader("Father's Name") => 'father_name', cleanHeader("Father's Phone") => 'father_ph', cleanHeader("Father's Qualification") => 'father_qual',
        cleanHeader("Father's Email") => 'father_email', cleanHeader("Father's Occupation") => 'father_occ', cleanHeader("Father's Income") => 'father_inc',
        cleanHeader("Mother's Name") => 'mother_name', cleanHeader("Mother's Phone") => 'mother_ph', cleanHeader("Mother's Qualification") => 'mother_qual',
        cleanHeader("Mother's Email") => 'mother_email', cleanHeader("Mother's Occupation") => 'mother_occ', cleanHeader("Mother's Income") => 'mother_inc',
        cleanHeader('Taluk') => 'taluk', cleanHeader('Siblings') => 'siblings', cleanHeader('Sibling Name') => 'sibling_name',
        cleanHeader('Sibling Status') => 'sibling_status', cleanHeader('Marital Status') => 'marital_status',
        cleanHeader('Address') => 'address', cleanHeader('Area Name') => 'area', cleanHeader('City') => 'city',
        cleanHeader('State') => 'state', cleanHeader('Pincode') => 'pincode', cleanHeader('Country') => 'country'
    ];
 
    $db_columns = [];
    foreach ($headers as $h) {
        $clean_h = cleanHeader($h);
        if (isset($header_map[$clean_h])) { $db_columns[] = $header_map[$clean_h]; } 
        else {
            $matched = false;
            foreach ($valid_columns as $vc) { if (cleanHeader($vc) === $clean_h) { $db_columns[] = $vc; $matched = true; break; } }
            if (!$matched) { $db_columns[] = trim($h); }
        }
    }
 
    $imported_count = 0; $sql_errors = []; $corrupted_id_warnings = [];
    $row_num = 1; // header was row 1
 
    while (($data = fgetcsv($handle, 10000, $delimiter)) !== FALSE) {
        $row_num++;
        if (empty(array_filter($data))) continue;
        $row_data = []; $reg_no = '';
 
        for ($i = 0; $i < count($db_columns); $i++) {
            if (!isset($db_columns[$i]) || empty($db_columns[$i])) continue;
            $col = $db_columns[$i];
            $raw_val = isset($data[$i]) ? trim($data[$i]) : '';
 
            // 🔥 FIX #4: catch corrupted ID values BEFORE they ever reach the DB.
            if (in_array($col, $id_string_columns) && $raw_val !== '' && looksLikeScientificNotation($raw_val)) {
                $corrupted_id_warnings[] = "Row $row_num: '$col' looks corrupted ($raw_val) — skipped this field, fix the source Excel column format to Text and re-import.";
                $raw_val = ''; // don't save garbage
            }

            if ($col === 'dob' && $raw_val !== '') {
                $raw_val = convertToMysqlDate($raw_val);
            }
 
            $val = $conn->real_escape_string($raw_val);
            if (in_array($col, $valid_columns)) { $row_data[$col] = $val; }
            if ($col === 'reg_no') { $reg_no = $val; }
        }
 
        if (empty($reg_no)) continue;

        if ($id['role'] !== 'admin') {
            // Never overwrite a student who belongs to another department/class...
            $existing = $conn->query("SELECT department_name, year_of_study, section FROM students WHERE reg_no = '$reg_no' LIMIT 1");
            $ex = $existing ? $existing->fetch_assoc() : null;
            if ($ex && !portal_student_in_scope($id, $ex)) { $skipped_other++; continue; }
            // ...and place everyone else inside the importer's own department (and class, for staff)
            if (in_array('department_name', $valid_columns)) { $row_data['department_name'] = $conn->real_escape_string($id['dept']); }
            if ($id['role'] === 'staff') {
                if (in_array('year_of_study', $valid_columns)) { $row_data['year_of_study'] = $conn->real_escape_string($id['year']); }
                if (in_array('section', $valid_columns)) { $row_data['section'] = $conn->real_escape_string($id['section']); }
            }
        }
 
        if (!empty($row_data)) {
            $cols = implode(", ", array_keys($row_data));
            $vals = "'" . implode("', '", array_values($row_data)) . "'";
            
            $updates = [];
            foreach ($row_data as $k => $v) { if ($k !== 'reg_no') { $updates[] = "$k = '$v'"; } }
            $update_str = empty($updates) ? "reg_no = reg_no" : implode(", ", $updates);
 
            $sql = "INSERT INTO students ($cols) VALUES ($vals) ON DUPLICATE KEY UPDATE $update_str";
            if ($conn->query($sql)) { $imported_count++; if ($conn->affected_rows > 0) { history_log($conn, $reg_no, 'imported', array('result' => ($conn->affected_rows == 1 ? 'new student added from CSV' : 'details updated from CSV')), $id); } } else { $sql_errors[] = $conn->error; }
        }
    }
    fclose($handle);
    if($imported_count > 0) {
        $msg = "Import complete! $imported_count students imported successfully.";
        if (!empty($corrupted_id_warnings)) {
            $msg .= " ⚠ " . count($corrupted_id_warnings) . " ID field(s) were skipped due to Excel scientific-notation corruption: " . implode(' | ', $corrupted_id_warnings);
        }
        if ($skipped_other > 0) { $msg .= " $skipped_other row(s) were skipped because those register numbers belong to another " . ($id['role'] === 'staff' ? 'class.' : 'department.'); }
        echo json_encode(['status' => 'success', 'message' => $msg]);
    } 
    else {
        $err_msg = count($sql_errors) > 0 ? "SQL Error: " . $sql_errors[0] : "Could not find 'Register Number'.";
        if ($skipped_other > 0) { $err_msg = "$skipped_other row(s) belong to another " . ($id['role'] === 'staff' ? 'class' : 'department') . " and were skipped."; }
        echo json_encode(['status' => 'error', 'message' => "0 students imported. Reason: " . $err_msg]);
    }
} else { echo json_encode(['status' => 'error', 'message' => 'Invalid request!']); }
$conn->close();
?>