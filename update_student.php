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
        if (empty($_POST) && empty($_FILES) && $_SERVER['CONTENT_LENGTH'] > 0) { echo "Error: Uploaded files are too large! Please reduce image size."; exit; }

        $original_reg_no = $conn->real_escape_string($_POST['original_reg_no'] ?? ''); if(empty($original_reg_no)) { echo "Error: Student Register Number missing!"; exit; }
        $reg_no = $conn->real_escape_string($_POST['reg_no'] ?? ''); if(empty($reg_no)) { echo "Error: Student Register Number missing!"; exit; }
        $check_query = "SELECT photo_path, tc_photo, voter_id_photo FROM students WHERE reg_no = '$original_reg_no'"; $result = $conn->query($check_query); if ($result->num_rows == 0) { echo "Error: Student not found!"; exit; } $existing_data = $result->fetch_assoc();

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

        // ---- who is allowed to edit this student ----
        // admin: anyone | department: its own department | staff: its own class | student: only themselves
        $id = portal_identity($conn);
        $cur = $conn->query("SELECT department_name, year_of_study, section FROM students WHERE reg_no = '$original_reg_no' LIMIT 1");
        $cur_row = $cur ? $cur->fetch_assoc() : null;
        if (!$cur_row) { echo "Error: Student not found!"; exit; }
        if ($id['role'] === 'admin') {
            // no restriction
        } elseif ($id['role'] === 'department' || $id['role'] === 'staff') {
            if (!portal_student_in_scope($id, $cur_row)) {
                echo "Error: You can only edit students from your own " . ($id['role'] === 'staff' ? "class." : "department.");
                exit;
            }
            $department_name = $conn->real_escape_string($id['dept']);
            if ($id['role'] === 'staff') {
                $year_of_study = $conn->real_escape_string($id['year']);
                $section       = $conn->real_escape_string($id['section']);
            }
        } elseif ($id['role'] === 'student') {
            if ($id['user'] !== ($_POST['original_reg_no'] ?? '') || $reg_no !== $original_reg_no) {
                echo "Error: You can only update your own profile.";
                exit;
            }
            // A student may fill in a blank department/year/section, but cannot move themselves to a different one
            if (trim((string)$cur_row['department_name']) !== '') { $department_name = $conn->real_escape_string($cur_row['department_name']); }
            if (trim((string)$cur_row['year_of_study']) !== '')   { $year_of_study   = $conn->real_escape_string($cur_row['year_of_study']); }
            if (trim((string)$cur_row['section']) !== '')         { $section         = $conn->real_escape_string($cur_row['section']); }
        } else {
            portal_deny();
        }

        $upload_dir = 'uploads/'; if (!is_dir($upload_dir)) { mkdir($upload_dir, 0755, true); }
        $photo_path = safe_upload('student_photo', 'profile', $upload_dir, $existing_data['photo_path'], false, 100, 250);
        $tc_path = safe_upload('tc_photo', 'tc', $upload_dir, $existing_data['tc_photo'], true);
        $voter_path = safe_upload('voter_id_photo', 'voter', $upload_dir, $existing_data['voter_id_photo'], true);

        $old_full = null; $oq = $conn->query("SELECT * FROM students WHERE reg_no = '$original_reg_no' LIMIT 1"); if ($oq) { $old_full = $oq->fetch_assoc(); }

        $sql = "UPDATE students SET 
            reg_no='$reg_no', application_no='$application_no', name='$name', gender='$gender', dob='$dob', blood_group='$blood_group', 
            phone='$phone', email='$email', aadhaar_no='$aadhaar_no', umis_id='$umis_id', emis_id='$emis_id', abcd_id='$abcd_id', 
            passport='$passport', nationality='$nationality', nativity='$nativity', mother_tongue='$mother_tongue', 
            community='$community', caste='$caste', religion='$religion', first_graduate='$first_graduate', 
            special_cat_status='$special_cat_status', special_cat_type='$special_cat_type', extra_curr='$extra_curr', 
            extra_curr_type='$extra_curr_type', place_willing='$place_willing', admission_mode='$admission_mode', 
            language_known='$language_known', why_college='$why_college', mark_10='$mark_10', total_mark_10='$total_mark_10', pct_10='$pct_10', school_10='$school_10', district_10='$district_10', board_10='$board_10', 
            mark_12='$mark_12', total_mark_12='$total_mark_12', pct_12='$pct_12', school_12='$school_12', district_12='$district_12', board_12='$board_12', year_of_study='$year_of_study', department_name='$department_name', batch_year='$batch_year', student_status='$student_status', 
            mode_of_edu='$mode_of_edu', mode_of_mgmt='$mode_of_mgmt', section='$section', medium='$medium', part1_lang='$part1_lang', hosteller='$hosteller', transport_mode='$transport_mode', special_category='$special_category', parent_status='$parent_status', guardian_name='$guardian_name', guardian_ph='$guardian_ph', guardian_place='$guardian_place', 
            father_name='$father_name', father_ph='$father_ph', father_qual='$father_qual', father_email='$father_email', father_occ='$father_occ', father_inc='$father_inc', mother_name='$mother_name', mother_ph='$mother_ph', 
            mother_qual='$mother_qual', mother_email='$mother_email', mother_occ='$mother_occ', mother_inc='$mother_inc', siblings='$siblings', sibling_name='$sibling_name', sibling_status='$sibling_status', sibling_dept='$sibling_dept', sibling_year='$sibling_year', sibling_batch='$sibling_batch', marital_status='$marital_status', taluk='$taluk', address='$address', area='$area', city='$city', state='$state', pincode='$pincode', country='$country', photo_path='$photo_path', tc_photo='$tc_path', voter_id_photo='$voter_path'
            WHERE reg_no='$original_reg_no'";

        if ($conn->query($sql) === TRUE) {
            $nq = $conn->query("SELECT * FROM students WHERE reg_no = '$reg_no' LIMIT 1");
            $diff = history_diff($old_full, $nq ? $nq->fetch_assoc() : null);
            if (count($diff) > 0) { history_log($conn, $reg_no, 'updated', $diff, $id); }
            echo "Success";
        } else { echo "Database Error: " . str_replace("'", "\"", $conn->error); }
    } catch (Exception $e) { echo "System Error: " . $e->getMessage(); }
}
$conn->close();
?>