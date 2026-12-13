<?php
// portal-build: 2026-12-03-a

error_reporting(E_ALL); ini_set('display_errors', 0); require 'db.php'; require_once 'auth.php'; require_once 'history.php';
if (!function_exists('safe_upload')) {
    // Accepts only real images (JPG/PNG/GIF/WEBP) - and PDFs when $allow_pdf is true. Random file name, original name is never used.
    function safe_upload($field, $prefix, $upload_dir, $existing, $allow_pdf = false, $min_kb = 0, $max_kb = 5120) {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) { return $existing; }
        $range = ($min_kb > 0) ? ('The photo must be between ' . $min_kb . ' KB and ' . $max_kb . ' KB.') : ('That file is too large (max ' . round($max_kb / 1024) . ' MB).');
        if ($_FILES[$field]['error'] === UPLOAD_ERR_INI_SIZE || $_FILES[$field]['error'] === UPLOAD_ERR_FORM_SIZE) { throw new Exception($range . ' Your file is too large.'); }
        if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) { throw new Exception('The file could not be uploaded. Please try again.'); }
        $f = $_FILES[$field];
        $kb = $f['size'] / 1024;
        if ($kb > $max_kb || $kb < $min_kb) { throw new Exception($range . ($min_kb > 0 ? ' Your file is ' . ($kb < $min_kb ? floor($kb) : ceil($kb)) . ' KB.' : '')); }
        $ext = null;
        $info = @getimagesize($f['tmp_name']);
        $types = array(IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif');
        if (defined('IMAGETYPE_WEBP')) { $types[IMAGETYPE_WEBP] = 'webp'; }
        if ($info && isset($types[$info[2]])) {
            $ext = $types[$info[2]];
        } elseif ($allow_pdf) {
            $fh = @fopen($f['tmp_name'], 'rb'); $head = $fh ? fread($fh, 5) : ''; if ($fh) { fclose($fh); }
            if ($head === '%PDF-') { $ext = 'pdf'; }
        }
        if ($ext === null) { throw new Exception($allow_pdf ? 'Only JPG, PNG, GIF, WEBP or PDF files are allowed.' : 'Only JPG, PNG, GIF or WEBP images are allowed.'); }
        $name = $prefix . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
        if (!move_uploaded_file($f['tmp_name'], $upload_dir . $name)) { throw new Exception('Could not save the uploaded file.'); }
        return $upload_dir . $name;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        if (empty($_POST) && empty($_FILES) && $_SERVER['CONTENT_LENGTH'] > 0) { echo "Error: Uploaded images are too large! Please select images smaller than 2MB."; exit; }

        $reg_no = $conn->real_escape_string($_POST['reg_no'] ?? '');
        if(empty($reg_no)) { echo "Error: Register Number is missing!"; exit; }

        $application_no = $conn->real_escape_string($_POST['application_no'] ?? ''); $name = $conn->real_escape_string($_POST['name'] ?? ''); $gender = $conn->real_escape_string($_POST['gender'] ?? ''); $dob = $conn->real_escape_string($_POST['dob'] ?? ''); $blood_group = $conn->real_escape_string($_POST['blood_group'] ?? ''); 
        $phone = $conn->real_escape_string($_POST['phone'] ?? ''); $email = $conn->real_escape_string($_POST['email'] ?? ''); $aadhaar_no = $conn->real_escape_string($_POST['aadhaar_no'] ?? '');
        $umis_id = $conn->real_escape_string($_POST['umis_id'] ?? ''); $emis_id = $conn->real_escape_string($_POST['emis_id'] ?? ''); $abcd_id = $conn->real_escape_string($_POST['abcd_id'] ?? ''); $passport = $conn->real_escape_string($_POST['passport'] ?? '');
        $nationality = $conn->real_escape_string($_POST['nationality'] ?? ''); $nativity = $conn->real_escape_string($_POST['nativity'] ?? ''); $mother_tongue = $conn->real_escape_string($_POST['mother_tongue'] ?? ''); $community = $conn->real_escape_string($_POST['community'] ?? ''); $caste = $conn->real_escape_string($_POST['caste'] ?? ''); $religion = $conn->real_escape_string($_POST['religion'] ?? '');
        $first_graduate = $conn->real_escape_string($_POST['first_graduate'] ?? ''); $special_cat_status = $conn->real_escape_string($_POST['special_cat_status'] ?? ''); $special_cat_type = $conn->real_escape_string($_POST['special_cat_type'] ?? '');
        
        $extra_curr = $conn->real_escape_string($_POST['extra_curr'] ?? ''); $extra_curr_type = $_POST['extra_curr_type'] ?? ''; if ($extra_curr_type === 'Others') { $extra_curr_type = $_POST['extra_curr_others'] ?? ''; } $extra_curr_type = $conn->real_escape_string($extra_curr_type);
        $place_willing = $conn->real_escape_string($_POST['place_willing'] ?? ''); $admission_mode = $conn->real_escape_string($_POST['admission_mode'] ?? ''); $why_college = $conn->real_escape_string($_POST['why_college'] ?? '');
        
        // Language Fix
        $language_known = $conn->real_escape_string($_POST['language_known'] ?? '');

        // 10th and 12th Marks Update (Total and Percentage Added)
        $mark_10 = $conn->real_escape_string($_POST['mark_10'] ?? ''); 
        $total_mark_10 = $conn->real_escape_string($_POST['total_mark_10'] ?? ''); 
        $pct_10 = $conn->real_escape_string($_POST['pct_10'] ?? ''); 
        $school_10 = $conn->real_escape_string($_POST['school_10'] ?? ''); 
        $district_10 = $conn->real_escape_string($_POST['district_10'] ?? ''); 
        $board_10 = $conn->real_escape_string($_POST['board_10'] ?? '');

        $mark_12 = $conn->real_escape_string($_POST['mark_12'] ?? ''); 
        $total_mark_12 = $conn->real_escape_string($_POST['total_mark_12'] ?? ''); 
        $pct_12 = $conn->real_escape_string($_POST['pct_12'] ?? ''); 
        $school_12 = $conn->real_escape_string($_POST['school_12'] ?? ''); 
        $district_12 = $conn->real_escape_string($_POST['district_12'] ?? ''); 
        $board_12 = $conn->real_escape_string($_POST['board_12'] ?? '');

        $year_of_study = $conn->real_escape_string($_POST['year_of_study'] ?? ''); $department_name = $conn->real_escape_string($_POST['department_name'] ?? ''); $batch_year = $conn->real_escape_string($_POST['batch_year'] ?? ''); $student_status = $conn->real_escape_string($_POST['student_status'] ?? ''); $mode_of_edu = $conn->real_escape_string($_POST['mode_of_edu'] ?? ''); $mode_of_mgmt = $conn->real_escape_string($_POST['mode_of_mgmt'] ?? ''); $section = $conn->real_escape_string($_POST['section'] ?? ''); $medium = $conn->real_escape_string($_POST['medium'] ?? ''); $part1_lang = $conn->real_escape_string($_POST['part1_lang'] ?? ''); $hosteller = $conn->real_escape_string($_POST['hosteller'] ?? ''); $transport_mode = $conn->real_escape_string($_POST['transport_mode'] ?? ''); $special_category = $conn->real_escape_string($_POST['special_category'] ?? '');

        $parent_status = $conn->real_escape_string($_POST['parent_status'] ?? ''); $guardian_name = $conn->real_escape_string($_POST['guardian_name'] ?? ''); $guardian_ph = $conn->real_escape_string($_POST['guardian_ph'] ?? ''); $guardian_place = $conn->real_escape_string($_POST['guardian_place'] ?? '');
        $father_name = $conn->real_escape_string($_POST['father_name'] ?? ''); $father_ph = $conn->real_escape_string($_POST['father_ph'] ?? ''); $father_qual = $conn->real_escape_string($_POST['father_qual'] ?? ''); $father_email = $conn->real_escape_string($_POST['father_email'] ?? ''); $father_occ = $conn->real_escape_string($_POST['father_occ'] ?? ''); $father_inc = $conn->real_escape_string($_POST['father_inc'] ?? '');
        $mother_name = $conn->real_escape_string($_POST['mother_name'] ?? ''); $mother_ph = $conn->real_escape_string($_POST['mother_ph'] ?? ''); $mother_qual = $conn->real_escape_string($_POST['mother_qual'] ?? ''); $mother_email = $conn->real_escape_string($_POST['mother_email'] ?? ''); $mother_occ = $conn->real_escape_string($_POST['mother_occ'] ?? ''); $mother_inc = $conn->real_escape_string($_POST['mother_inc'] ?? '');

        // Sibling Fix
        $siblings = $conn->real_escape_string($_POST['siblings'] ?? ''); $sibling_name = $conn->real_escape_string($_POST['sibling_name'] ?? ''); $sibling_status = $conn->real_escape_string($_POST['sibling_status'] ?? '');
        $sibling_dept = $conn->real_escape_string($_POST['sibling_dept'] ?? ''); $sibling_year = $conn->real_escape_string($_POST['sibling_year'] ?? ''); $sibling_batch = $conn->real_escape_string($_POST['sibling_batch'] ?? '');
        
        $marital_status = $conn->real_escape_string($_POST['marital_status'] ?? ''); $taluk = $conn->real_escape_string($_POST['taluk'] ?? '');
        $address = $conn->real_escape_string($_POST['address'] ?? ''); $area = $conn->real_escape_string($_POST['area'] ?? ''); $city = $conn->real_escape_string($_POST['city'] ?? ''); $state = $conn->real_escape_string($_POST['state'] ?? ''); $pincode = $conn->real_escape_string($_POST['pincode'] ?? ''); $country = $conn->real_escape_string($_POST['country'] ?? '');

        // ---- who is allowed to add a student ----
        // admin and registrar: anywhere | department: only its own department | staff: only its own class
        $id = portal_identity($conn);
        if (!in_array($id['role'], array('admin', 'department', 'staff', 'registrar'), true)) { portal_deny(); }
        if ($id['role'] === 'department') { $department_name = $conn->real_escape_string($id['dept']); }
        if ($id['role'] === 'staff') {
            $department_name = $conn->real_escape_string($id['dept']);
            $year_of_study   = $conn->real_escape_string($id['year']);
            $section         = $conn->real_escape_string($id['section']);
        }

        $upload_dir = 'uploads/'; if (!is_dir($upload_dir)) { mkdir($upload_dir, 0755, true); }
        $photo_path = safe_upload('student_photo', 'profile', $upload_dir, '', false, 100, 250);
        $tc_path = safe_upload('tc_photo', 'tc', $upload_dir, '', true);
        $voter_path = safe_upload('voter_id_photo', 'voter', $upload_dir, '', true);

        $check_query = "SELECT reg_no FROM students WHERE reg_no = '$reg_no'"; if ($conn->query($check_query)->num_rows > 0) { echo "Error: Register Number already exists!"; exit; }

        $sql = "INSERT INTO students (
            reg_no, application_no, name, gender, dob, blood_group, phone, email, aadhaar_no, umis_id, emis_id, abcd_id, passport, nationality, nativity, mother_tongue, community, caste, religion, first_graduate, special_cat_status, special_cat_type, extra_curr, extra_curr_type, place_willing, admission_mode, language_known, why_college, mark_10, total_mark_10, pct_10, school_10, district_10, board_10, mark_12, total_mark_12, pct_12, school_12, district_12, board_12, year_of_study, department_name, batch_year, student_status, mode_of_edu, mode_of_mgmt, section, medium, part1_lang, hosteller, transport_mode, special_category, parent_status, guardian_name, guardian_ph, guardian_place, father_name, father_ph, father_qual, father_email, father_occ, father_inc, mother_name, mother_ph, mother_qual, mother_email, mother_occ, mother_inc, siblings, sibling_name, sibling_status, sibling_dept, sibling_year, sibling_batch, marital_status, taluk, address, area, city, state, pincode, country, photo_path, tc_photo, voter_id_photo
        ) VALUES (
            '$reg_no', '$application_no', '$name', '$gender', '$dob', '$blood_group', '$phone', '$email', '$aadhaar_no', '$umis_id', '$emis_id', '$abcd_id', '$passport', '$nationality', '$nativity', '$mother_tongue', '$community', '$caste', '$religion', '$first_graduate', '$special_cat_status', '$special_cat_type', '$extra_curr', '$extra_curr_type', '$place_willing', '$admission_mode', '$language_known', '$why_college', '$mark_10', '$total_mark_10', '$pct_10', '$school_10', '$district_10', '$board_10', '$mark_12', '$total_mark_12', '$pct_12', '$school_12', '$district_12', '$board_12', '$year_of_study', '$department_name', '$batch_year', '$student_status', '$mode_of_edu', '$mode_of_mgmt', '$section', '$medium', '$part1_lang', '$hosteller', '$transport_mode', '$special_category', '$parent_status', '$guardian_name', '$guardian_ph', '$guardian_place', '$father_name', '$father_ph', '$father_qual', '$father_email', '$father_occ', '$father_inc', '$mother_name', '$mother_ph', '$mother_qual', '$mother_email', '$mother_occ', '$mother_inc', '$siblings', '$sibling_name', '$sibling_status', '$sibling_dept', '$sibling_year', '$sibling_batch', '$marital_status', '$taluk', '$address', '$area', '$city', '$state', '$pincode', '$country', '$photo_path', '$tc_path', '$voter_path'
        )";

        if ($conn->query($sql) === TRUE) {
            history_log($conn, $reg_no, 'created', array('name' => $name, 'department' => $department_name, 'year' => $year_of_study, 'section' => $section), $id);
            echo "Success";
        } else { echo "Database Error: " . str_replace("'", "\"", $conn->error); }
    } catch (Exception $e) { echo "System Error: " . $e->getMessage(); }
}
$conn->close();
?>