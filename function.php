<?php
require('sql_connect.php');

// تسجيل الدخول القديم (للتوافق)
function check_login(mysqli $conn, array $data)
{
    $response = array();
    $username = trim($data['user_name']);
    $password = trim($data['password']);

    $stmt = $conn->prepare("SELECT * FROM admin_login WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $response['bool'] = true;
        $_SESSION['loginstatus_doctor'] = true;
    } else {
        $response['bool'] = false;
    }

    $stmt->close();
    return $response;
}

// تسجيل حساب مريض جديد
function register_patient(mysqli $conn, array $data)
{
    $full_name = mysqli_real_escape_string($conn, trim($data['full_name']));
    $age       = (int)$data['age'];
    $phone     = mysqli_real_escape_string($conn, trim($data['phone']));
    $email     = mysqli_real_escape_string($conn, trim($data['email']));
    $gender    = mysqli_real_escape_string($conn, $data['gender']);
    $password  = mysqli_real_escape_string($conn, trim($data['password']));

    $check = mysqli_query($conn, "SELECT id FROM clinic_patients WHERE Phone = '$phone' OR (email != '' AND email = '$email') LIMIT 1");
    if ($check && mysqli_num_rows($check) > 0) {
        return ['bool' => false, 'msg' => 'رقم الهاتف أو البريد الإلكتروني مسجل مسبقاً!'];
    }

    $query = "INSERT INTO clinic_patients (full_name, Age, Phone, email, gender, is_verify, password) 
              VALUES ('$full_name', '$age', '$phone', '$email', '$gender', 'verified', '$password')";

    if (mysqli_query($conn, $query) && mysqli_affected_rows($conn) > 0) {
        return ['bool' => true, 'msg' => 'تم إنشاء حسابك بنجاح! يمكنك تسجيل الدخول الآن.'];
    }
    return ['bool' => false, 'msg' => mysqli_error($conn)];
}

// تسجيل الدخول الموحد وتوجيه المستخدم حسب دوره (Admin / Doctor / Patient)
function unified_login(mysqli $conn, string $login_id, string $password)
{
    $login_id = mysqli_real_escape_string($conn, trim($login_id));
    $password = mysqli_real_escape_string($conn, trim($password));

    // أ) فحص حساب المشرف (Admin)
    $admin_q = mysqli_query($conn, "SELECT * FROM admin_login WHERE username = '$login_id' AND password = '$password' LIMIT 1");
    if ($admin_q && mysqli_num_rows($admin_q) > 0) {
        $admin = mysqli_fetch_assoc($admin_q);
        $_SESSION['role'] = 'admin';
        $_SESSION['loginstatus_admin'] = true;
        $_SESSION['user_name'] = $admin['username'];
        return ['bool' => true, 'redirect' => 'admin/index.php'];
    }

    // ب) فحص حساب الطبيب (Doctor)
    $doc_q = mysqli_query($conn, "SELECT * FROM clinic_doctors WHERE email = '$login_id' AND password = '$password' LIMIT 1");
    if ($doc_q && mysqli_num_rows($doc_q) > 0) {
        $doc = mysqli_fetch_assoc($doc_q);
        $_SESSION['role'] = 'doctor';
        $_SESSION['doctor_id'] = $doc['id'];
        $_SESSION['doctor_name'] = $doc['doctor_name'];
        $_SESSION['loginstatus_doctor'] = true;
        return ['bool' => true, 'redirect' => 'doctor/index.php'];
    }

    // ج) فحص حساب المريض (Patient)
    $pat_q = mysqli_query($conn, "SELECT * FROM clinic_patients WHERE (Phone = '$login_id' OR email = '$login_id') AND password = '$password' LIMIT 1");
    if ($pat_q && mysqli_num_rows($pat_q) > 0) {
        $pat = mysqli_fetch_assoc($pat_q);
        $_SESSION['role'] = 'patient';
        $_SESSION['patient_id'] = $pat['id'];
        $_SESSION['patient_name'] = $pat['full_name'];
        return ['bool' => true, 'redirect' => 'patient/index.php'];
    }

    return ['bool' => false, 'msg' => 'بيانات الدخول غير صحيحة! تأكد من الاسم/الإيميل/الهاتف وكلمة المرور.'];
}

// إضافة طبيب جديد مع تخصصه وصورته
function add_doctor(mysqli $conn, array $data, string $doctor_image)
{
    $service_id   = (int)$data['service_id'];
    $doctor_name  = mysqli_real_escape_string($conn, $data['doctor_name']);
    $email        = mysqli_real_escape_string($conn, $data['email']);
    $password     = mysqli_real_escape_string($conn, $data['password']);
    $phone        = mysqli_real_escape_string($conn, $data['phone']);
    $bio          = mysqli_real_escape_string($conn, $data['bio']);
    $doctor_image = mysqli_real_escape_string($conn, $doctor_image);

    $query = "INSERT INTO clinic_doctors (service_id, doctor_name, email, password, phone, doctor_image, bio)
              VALUES ('$service_id', '$doctor_name', '$email', '$password', '$phone', '$doctor_image', '$bio')";

    if (mysqli_query($conn, $query) && mysqli_affected_rows($conn) > 0) {
        return "Doctor added successfully!";
    }
    return mysqli_error($conn);
}

// جلب جميع الأطباء مع اسم التخصص
function fetch_all_doctors(mysqli $conn, $service_id = 0)
{
    $res = array();
    $where = ($service_id > 0) ? "WHERE clinic_doctors.service_id = " . (int)$service_id : "";

    $query = "SELECT clinic_doctors.*, clinic_services.services_title 
              FROM clinic_doctors 
              LEFT JOIN clinic_services ON clinic_doctors.service_id = clinic_services.id 
              $where 
              ORDER BY clinic_doctors.id DESC";

    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $res['bool'] = true;
        $res['alldata'] = mysqli_fetch_all($result, MYSQLI_ASSOC);
    } else {
        $res['bool'] = false;
    }
    return $res;
}

// إضافة أو تحديث وقت دوام لطبيب مع منع التداخل وتعارض الأوقات
function add_doctor_schedule(mysqli $conn, array $data)
{
    $doctor_id     = (int)$data['doctor_id'];
    $day_of_week   = mysqli_real_escape_string($conn, $data['day_of_week']);
    $start_time    = mysqli_real_escape_string($conn, $data['start_time']);
    $end_time      = mysqli_real_escape_string($conn, $data['end_time']);
    $slot_duration = (int)$data['slot_duration'];

    if (strtotime($end_time) <= strtotime($start_time)) {
        return "Error: End time must be after start time!";
    }

    mysqli_query($conn, "DELETE FROM doctor_schedules WHERE doctor_id = $doctor_id AND day_of_week = '$day_of_week'");

    $query = "INSERT INTO doctor_schedules (doctor_id, day_of_week, start_time, end_time, slot_duration)
              VALUES ('$doctor_id', '$day_of_week', '$start_time', '$end_time', '$slot_duration')";

    if (mysqli_query($conn, $query) && mysqli_affected_rows($conn) > 0) {
        return "Schedule saved successfully!";
    }
    return mysqli_error($conn);
}

// جلب جدول دوام الأطباء
function fetch_doctor_schedules(mysqli $conn, $doctor_id = 0)
{
    $res = array();
    $where = ($doctor_id > 0) ? "WHERE doctor_schedules.doctor_id = " . (int)$doctor_id : "";

    $query = "SELECT doctor_schedules.*, clinic_doctors.doctor_name 
              FROM doctor_schedules 
              INNER JOIN clinic_doctors ON doctor_schedules.doctor_id = clinic_doctors.id 
              $where 
              ORDER BY doctor_schedules.doctor_id, FIELD(day_of_week, 'Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday','Friday')";

    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $res['bool'] = true;
        $res['alldata'] = mysqli_fetch_all($result, MYSQLI_ASSOC);
    } else {
        $res['bool'] = false;
    }
    return $res;
}

// إضافة مريض وموعد من لوحة الطبيب
function add_appointment(mysqli $conn, array $data)
{
    $full_name   = mysqli_real_escape_string($conn, $data['full_name']);
    $age         = mysqli_real_escape_string($conn, $data['age']);
    $phone       = mysqli_real_escape_string($conn, $data['phone']);
    $gender      = mysqli_real_escape_string($conn, $data['gender']);
    $email       = mysqli_real_escape_string($conn, $data['email'] ?? '');
    $is_verify   = 'verified';
    $password    = '123456';
    $date        = mysqli_real_escape_string($conn, $data['date']);
    $description = mysqli_real_escape_string($conn, $data['description']);

    $query = "INSERT INTO clinic_patients(full_name, Age, Phone, email, gender, is_verify, password)
              VALUES ('$full_name', '$age', '$phone', '$email', '$gender', '$is_verify', '$password')";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_affected_rows($conn) > 0) {
        $last_id = mysqli_insert_id($conn);
        $query2 = "INSERT INTO clinic_appointments (patient_id, appointment_date, description, status, created_by)
                   VALUES ('$last_id', '$date', '$description', 'approved', 'doctor')";
        $result2 = mysqli_query($conn, $query2);

        if ($result2 && mysqli_affected_rows($conn) > 0) {
            return 'data inserted';
        }
        return mysqli_error($conn);
    }
    return mysqli_error($conn);
}

// إضافة موعد لمريض مسجل مسبقاً
function add_single_appointment(mysqli $conn, array $data)
{
    $patient_id       = mysqli_real_escape_string($conn, $data['patient_id']);
    $appointment_date = mysqli_real_escape_string($conn, $data['appointment_date']);
    $description      = mysqli_real_escape_string($conn, $data['description']);

    $query = "INSERT INTO clinic_appointments (patient_id, appointment_date, description, status, created_by) 
              VALUES ('$patient_id', '$appointment_date', '$description', 'approved', 'doctor')";

    $result = mysqli_query($conn, $query);

    if ($result && mysqli_affected_rows($conn) > 0) {
        return 'Appointment Booked Successfully!';
    }
    return mysqli_error($conn);
}
// توليد الأوقات المتاحة لطبيب في تاريخ محدد (مع استبعاد الأوقات المحجوزة)
function get_available_slots(mysqli $conn, int $doctor_id, string $date)
{
    $available_slots = array();
    $day_name = date('l', strtotime($date));
    $sch_q = mysqli_query($conn, "SELECT * FROM doctor_schedules WHERE doctor_id = $doctor_id AND day_of_week = '$day_name' LIMIT 1");
    if (!$sch_q || mysqli_num_rows($sch_q) == 0) {
        return ['status' => false, 'message' => "Doctor is not available on $day_name."];
    }
    $schedule = mysqli_fetch_assoc($sch_q);
    $start    = strtotime($schedule['start_time']);
    $end      = strtotime($schedule['end_time']);
    $duration = (int)$schedule['slot_duration'] * 60;
    $booked_times = array();
    $book_q = mysqli_query($conn, "SELECT appointment_time FROM clinic_appointments
WHERE doctor_id = $doctor_id
AND appointment_date = '$date'
AND status != 'reject'");
    if ($book_q && mysqli_num_rows($book_q) > 0) {
        while ($row = mysqli_fetch_assoc($book_q)) {
            if (!empty($row['appointment_time'])) {
                $booked_times[] = date('H:i', strtotime($row['appointment_time']));
            }
        }
    }
    for ($time = $start; ($time + $duration) <= $end; $time += $duration) {
        $slot_24 = date('H:i', $time);
        $slot_12 = date('h:i A', $time);
        if (!in_array($slot_24, $booked_times)) {
            $available_slots[] = [
                'time_24' => $slot_24,
                'time_12' => $slot_12
            ];
        }
    }
    if (empty($available_slots)) {
        return ['status' => false, 'message' => "All slots are fully booked on this date."];
    }
    return ['status' => true, 'slots' => $available_slots];
}
// حفظ الحجز الذكي للمريض مع منع التكرار
function book_smart_appointment(mysqli $conn, array $data)
{
    $doctor_id   = (int)$data['doctor_id'];
    $app_date    = mysqli_real_escape_string($conn, $data['appointment_date']);
    $app_time    = mysqli_real_escape_string($conn, $data['appointment_time']);
    $full_name   = mysqli_real_escape_string($conn, $data['full_name']);
    $phone       = mysqli_real_escape_string($conn, $data['phone']);
    $age         = (int)$data['age'];
    $gender      = mysqli_real_escape_string($conn, $data['gender']);
    $description = mysqli_real_escape_string($conn, $data['description']);
    $dup_check = mysqli_query($conn, "SELECT id FROM clinic_appointments
WHERE doctor_id = $doctor_id
AND appointment_date = '$app_date'
AND appointment_time = '$app_time'
AND status != 'reject'");
    if ($dup_check && mysqli_num_rows($dup_check) > 0) {
        return ['bool' => false, 'msg' => "Sorry! This time slot was just booked. Please choose another time."];
    }
    $pat_q = mysqli_query($conn, "SELECT id FROM clinic_patients WHERE Phone = '$phone' LIMIT 1");
    if ($pat_q && mysqli_num_rows($pat_q) > 0) {
        $patient_id = mysqli_fetch_assoc($pat_q)['id'];
    } else {
        $ins_pat = "INSERT INTO clinic_patients (full_name, Age, Phone, email, gender, is_verify, password)
VALUES ('$full_name', '$age', '$phone', '', '$gender', 'verified', '123456')";
        if (!mysqli_query($conn, $ins_pat)) {
            return ['bool' => false, 'msg' => mysqli_error($conn)];
        }
        $patient_id = mysqli_insert_id($conn);
    }
    $ins_app = "INSERT INTO clinic_appointments (patient_id, doctor_id, appointment_date, appointment_time, description, status, created_by)
VALUES ('$patient_id', '$doctor_id', '$app_date', '$app_time', '$description', 'pending', 'patient')";
    if (mysqli_query($conn, $ins_app) && mysqli_affected_rows($conn) > 0) {
        return ['bool' => true, 'msg' => "Appointment booked successfully for $app_date at " . date('h:i A', strtotime($app_time)) . "!"];
    }
    return ['bool' => false, 'msg' => mysqli_error($conn)];
}
// حجز الزوار العام
function book_patient_appointment(mysqli $conn, array $data)
{
    $full_name      = mysqli_real_escape_string($conn, $data['full_name']);
    $phone          = mysqli_real_escape_string($conn, $data['phone']);
    $age            = !empty($data['age']) ? (int)$data['age'] : 0;
    $gender         = mysqli_real_escape_string($conn, $data['gender']);
    $clinic_service = mysqli_real_escape_string($conn, $data['clinic_service']);
    $app_date       = !empty($data['appointment_date']) ? mysqli_real_escape_string($conn, $data['appointment_date']) : date('Y-m-d');
    $problem        = mysqli_real_escape_string($conn, $data['description']);
    $full_description = "[$clinic_service] - $problem";
    $check_q = mysqli_query($conn, "SELECT id FROM clinic_patients WHERE Phone = '$phone' LIMIT 1");
    if ($check_q && mysqli_num_rows($check_q) > 0) {
        $patient_id = mysqli_fetch_assoc($check_q)['id'];
    } else {
        $insert_patient = "INSERT INTO clinic_patients (full_name, Age, Phone, email, gender, is_verify, password)
VALUES ('$full_name', '$age', '$phone', '', '$gender', 'verified', '123456')";
        if (!mysqli_query($conn, $insert_patient)) {
            return "Error creating patient: " . mysqli_error($conn);
        }
        $patient_id = mysqli_insert_id($conn);
    }
    $insert_app = "INSERT INTO clinic_appointments (patient_id, appointment_date, description, status, created_by)
VALUES ('$patient_id', '$app_date', '$full_description', 'pending', 'patient')";
    if (mysqli_query($conn, $insert_app) && mysqli_affected_rows($conn) > 0) {
        return "Your appointment has been booked successfully! Status: Pending approval.";
    }
    return "Booking failed: " . mysqli_error($conn);
}
// جلب المواعيد للطبيب أو الأدمن مع الفلترة
function find_total_appointments(mysqli $conn, $filtter = 'Total')
{
    $response = array();
    $today = date('Y-m-d');
    $conditions = array();
    if (isset($_SESSION['role']) && $_SESSION['role'] == 'doctor' && isset($_SESSION['doctor_id'])) {
        $doc_id = (int)$_SESSION['doctor_id'];
        $conditions[] = "clinic_appointments.doctor_id = $doc_id";
    }
    if ($filtter == 'Today') {
        $conditions[] = "clinic_appointments.appointment_date = '$today'";
    } elseif ($filtter == 'Upcoming') {
        $conditions[] = "clinic_appointments.appointment_date > '$today'";
    }
    $where = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";
    $query = "SELECT clinic_appointments.*, clinic_patients.full_name, clinic_patients.Age, clinic_patients.Phone, clinic_doctors.doctor_name
FROM clinic_appointments
LEFT JOIN clinic_patients ON clinic_appointments.patient_id = clinic_patients.id
LEFT JOIN clinic_doctors ON clinic_appointments.doctor_id = clinic_doctors.id
$where
ORDER BY clinic_appointments.id DESC";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $response['bool'] = true;
        $response['alldata'] = mysqli_fetch_all($result, MYSQLI_ASSOC);
    } else {
        $response['bool'] = false;
    }
    return $response;
}
// تحديث حالة الموعد (قبول / رفض)
function update_appointment_status(mysqli $conn, $id, $status)
{
    $id = (int)$id;
    $status = mysqli_real_escape_string($conn, $status);
    if ($status !== 'approved' && $status !== 'reject') {
        return "Invalid status!";
    }
    $query = "UPDATE clinic_appointments SET status = '$status' WHERE id = $id";
    if (mysqli_query($conn, $query) && mysqli_affected_rows($conn) > 0) {
        return ($status == 'approved') ? "Appointment approved successfully!" : "Appointment rejected!";
    }
    return "No changes made.";
}
// حفظ التشخيص والوصفة الطبية
function save_visit_notes(mysqli $conn, array $data)
{
    $app_id       = (int)$data['appointment_id'];
    $diagnosis    = mysqli_real_escape_string($conn, $data['diagnosis']);
    $prescription = mysqli_real_escape_string($conn, $data['prescription']);
    $query = "UPDATE clinic_appointments
SET diagnosis = '$diagnosis', prescription = '$prescription', status = 'approved'
WHERE id = $app_id";
    if (mysqli_query($conn, $query)) {
        return "Visit notes & prescription saved successfully!";
    }
    return mysqli_error($conn);
}
// جلب مواعيد اليوم
function fetch_today_appointment(mysqli $conn)
{
    $res = array();
    $query = "SELECT clinic_appointments.*, clinic_patients.full_name, clinic_patients.Age, clinic_patients.Phone
FROM clinic_appointments
LEFT JOIN clinic_patients ON clinic_appointments.patient_id = clinic_patients.id
WHERE clinic_appointments.appointment_date = CURDATE()
ORDER BY clinic_appointments.id DESC";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $res['bool'] = true;
        $res['alldata'] = mysqli_fetch_all($result, MYSQLI_ASSOC);
    } else {
        $res['bool'] = false;
    }
    return $res;
}
// جلب مواعيد مريض محدد أو جميع المواعيد
function fetch_appointment(mysqli $conn, $patient_id = 0)
{
    $res = array();
    $patient_id = (int)$patient_id;
    if ($patient_id > 0) {
        $query = "SELECT clinic_appointments.*, clinic_patients.full_name
        FROM clinic_appointments
        INNER JOIN clinic_patients ON clinic_appointments.patient_id = clinic_patients.id
        WHERE clinic_appointments.patient_id = '$patient_id'
        ORDER BY clinic_appointments.id DESC";
    } else {
        $query = "SELECT clinic_appointments.*, clinic_patients.full_name
        FROM clinic_appointments
        INNER JOIN clinic_patients ON clinic_appointments.patient_id = clinic_patients.id
        ORDER BY clinic_appointments.id DESC";
    }
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $res['bool'] = true;
        $res['alldata'] = mysqli_fetch_all($result, MYSQLI_ASSOC);
    } else {
        $res['bool'] = false;
    }
    return $res;
}
// جلب موعد واحد
function fetch_single_appointment(mysqli $conn, $patient_id = 0)
{
    $res = array();
    $patient_id = (int)$patient_id;
    if ($patient_id > 0) {
        $query = "SELECT *
FROM clinic_appointments
INNER JOIN clinic_patients ON clinic_appointments.patient_id = clinic_patients.id
WHERE clinic_appointments.patient_id = '$patient_id'
ORDER BY clinic_appointments.id DESC";
    } else {
        $query = "SELECT clinic_appointments.*, clinic_patients.full_name
FROM clinic_appointments
INNER JOIN clinic_patients ON clinic_appointments.patient_id = clinic_patients.id
ORDER BY clinic_appointments.id DESC";
    }
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $res['bool'] = true;
        $res['alldata'] = mysqli_fetch_assoc($result);
    } else {
        $res['bool'] = false;
    }
    return $res;
}

// جلب جميع المرضى
function find_total_pateints(mysqli $conn)
{
    $response = array();
    $query = "SELECT clinic_patients.*, clinic_appointments.appointment_date
FROM clinic_patients
LEFT JOIN clinic_appointments ON clinic_patients.id = clinic_appointments.patient_id";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $response['bool'] = true;
        $response['alldata'] = mysqli_fetch_all($result, MYSQLI_ASSOC);
    } else {
        $response['bool'] = false;
    }
    return $response;
}
// جلب مواعيد المريض في لوحته مع الطبيب والتشخيص والوصفة
function fetch_patient_dashboard_appointments(mysqli $conn, int $patient_id)
{
    $res = array();
    $patient_id = (int)$patient_id;
    $query = "SELECT clinic_appointments.*, clinic_doctors.doctor_name, clinic_services.services_title
FROM clinic_appointments
LEFT JOIN clinic_doctors ON clinic_appointments.doctor_id = clinic_doctors.id
LEFT JOIN clinic_services ON clinic_doctors.service_id = clinic_services.id
WHERE clinic_appointments.patient_id = $patient_id
ORDER BY clinic_appointments.appointment_date DESC, clinic_appointments.appointment_time DESC";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $res['bool'] = true;
        $res['alldata'] = mysqli_fetch_all($result, MYSQLI_ASSOC);
    } else {
        $res['bool'] = false;
    }
    return $res;
}

// إضافة تفاصيل العيادة
function add_clinic_detailes(mysqli $conn, array $data, string $clinic_logo, string $about_image)
{
    $clinic_name       = mysqli_real_escape_string($conn, $data['clinic_name']);
    $phone             = mysqli_real_escape_string($conn, $data['phone']);
    $email             = mysqli_real_escape_string($conn, $data['email']);
    $address           = mysqli_real_escape_string($conn, $data['address']);
    $about_title       = mysqli_real_escape_string($conn, $data['about_title']);
    $about_description = mysqli_real_escape_string($conn, $data['about_description']);
    $clinic_logo       = mysqli_real_escape_string($conn, $clinic_logo);
    $about_image       = mysqli_real_escape_string($conn, $about_image);
    $query = "INSERT INTO clinic_details (clinic_logo, clinic_name, phone, email, address, about_image, about_title, description)
VALUES ('$clinic_logo', '$clinic_name', '$phone', '$email', '$address', '$about_image', '$about_title', '$about_description')";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_affected_rows($conn) > 0) {
        return "Data has been inserted successfully!";
    }
    return mysqli_error($conn);
}
// جلب أحدث تفاصيل العيادة للواجهة الرئيسية
function fetch_clinic_details(mysqli $conn)
{
    $res = array();
    $query = "SELECT * FROM clinic_details";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $all = mysqli_fetch_all($result, MYSQLI_ASSOC);
        $res['bool'] = true;
        $res['data'] = end($all);
    } else {
        $res['bool'] = false;
    }
    return $res;
}
// إضافة سلايدر
function add_slider(mysqli $conn, array $data, string $slider_image)
{
    $title        = mysqli_real_escape_string($conn, $data['title']);
    $doctor_name  = mysqli_real_escape_string($conn, $data['doctor_name']);
    $time_from    = mysqli_real_escape_string($conn, $data['time_from']);
    $time_to      = mysqli_real_escape_string($conn, $data['time_to']);
    $description  = mysqli_real_escape_string($conn, $data['description']);
    $slider_image = mysqli_real_escape_string($conn, $slider_image);
    $query = "INSERT INTO clinic_slider (title, doctor_name, time_from, time_to, description, image)
VALUES ('$title', '$doctor_name', '$time_from', '$time_to', '$description', '$slider_image')";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_affected_rows($conn) > 0) {
        return "Slider added successfully!";
    }
    return mysqli_error($conn);
}
// عرض السلايدر
function fetch_all_sliders(mysqli $conn)
{
    $res = array();
    $query = "SELECT * FROM clinic_slider ORDER BY id DESC";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $res['bool'] = true;
        $res['alldata'] = mysqli_fetch_all($result, MYSQLI_ASSOC);
    } else {
        $res['bool'] = false;
    }
    return $res;
}
// حذف السلايدر
function delete_slider(mysqli $conn, $id)
{
    $id = (int)$id;
    $img_query = mysqli_query($conn, "SELECT image FROM clinic_slider WHERE id = $id");
    if ($img_query && mysqli_num_rows($img_query) > 0) {
        $row = mysqli_fetch_assoc($img_query);
        $img_path = "../image/" . $row['image'];
        if (!empty($row['image']) && file_exists($img_path)) {
            unlink($img_path);
        }
    }
    $query = "DELETE FROM clinic_slider WHERE id = $id";
    if (mysqli_query($conn, $query) && mysqli_affected_rows($conn) > 0) {
        return "Slider deleted successfully!";
    }
    return "Failed to delete slider.";
}
// إضافة خدمة جديدة
function add_service(mysqli $conn, array $data, string $service_image)
{
    $title         = mysqli_real_escape_string($conn, $data['services_title']);
    $description   = mysqli_real_escape_string($conn, $data['services_description']);
    $service_image = mysqli_real_escape_string($conn, $service_image);
    $query = "INSERT INTO clinic_services (services_image, services_title, services_description)
VALUES ('$service_image', '$title', '$description')";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_affected_rows($conn) > 0) {
        return "Service added successfully!";
    }
    return mysqli_error($conn);
}
// عرض الخدمات مع الفرز حسب اسم العيادة
function fetch_all_services(mysqli $conn, $filter = 'All')
{
    $res = array();
    if ($filter != 'All' && !empty($filter)) {
        $filter = mysqli_real_escape_string($conn, $filter);
        $query = "SELECT * FROM clinic_services WHERE services_title = '$filter' ORDER BY id DESC";
    } else {
        $query = "SELECT * FROM clinic_services ORDER BY id DESC";
    }
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $res['bool'] = true;
        $res['alldata'] = mysqli_fetch_all($result, MYSQLI_ASSOC);
    } else {
        $res['bool'] = false;
    }
    return $res;
}
// جلب أسماء العيادات للقائمة المنسدلة للفرز
function fetch_service_titles(mysqli $conn)
{
    $titles = array();
    $query = "SELECT DISTINCT services_title FROM clinic_services ORDER BY services_title ASC";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $titles = mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
    return $titles;
}
// تحديث الخدمة
function update_service(mysqli $conn, array $data, string $new_image = "")
{
    $id          = (int)$data['service_id'];
    $title       = mysqli_real_escape_string($conn, $data['services_title']);
    $description = mysqli_real_escape_string($conn, $data['services_description']);
    if (!empty($new_image)) {
        $old_q = mysqli_query($conn, "SELECT services_image FROM clinic_services WHERE id = $id");
        if ($old_q && mysqli_num_rows($old_q) > 0) {
            $old_row = mysqli_fetch_assoc($old_q);
            $old_path = "../image/" . $old_row['services_image'];
            if (!empty($old_row['services_image']) && file_exists($old_path)) {
                unlink($old_path);
            }
        }
        $new_image = mysqli_real_escape_string($conn, $new_image);
        $query = "UPDATE clinic_services SET services_image = '$new_image', services_title = '$title', services_description = '$description' WHERE id = $id";
    } else {
        $query = "UPDATE clinic_services SET services_title = '$title', services_description = '$description' WHERE id = $id";
    }
    if (mysqli_query($conn, $query)) {
        return "Service updated successfully!";
    }
    return mysqli_error($conn);
}
// حذف الخدمة
function delete_service(mysqli $conn, $id)
{
    $id = (int)$id;
    $img_q = mysqli_query($conn, "SELECT services_image FROM clinic_services WHERE id = $id");
    if ($img_q && mysqli_num_rows($img_q) > 0) {
        $row = mysqli_fetch_assoc($img_q);
        $img_path = "../image/" . $row['services_image'];
        if (!empty($row['services_image']) && file_exists($img_path)) {
            unlink($img_path);
        }
    }
    $query = "DELETE FROM clinic_services WHERE id = $id";
    if (mysqli_query($conn, $query) && mysqli_affected_rows($conn) > 0) {
        return "Service deleted successfully!";
    }
    return "Failed to delete service.";
}
// ==========================================================
// 6. ADMIN REPORTS & STATISTICS (التقارير والإحصائيات)
// ==========================================================
// جلب الإحصائيات العامة للعيادة
function fetch_clinic_statistics(mysqli $conn)
{
    $stats = array();
    $stats['total_patients'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as c FROM clinic_patients"))['c'];
    $stats['total_doctors']  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as c FROM clinic_doctors"))['c'];
    $stats['total_services'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as c FROM clinic_services"))['c'];
    $stats['total_apps']     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as c FROM clinic_appointments"))['c'];
    $stats['approved_apps']  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as c FROM clinic_appointments WHERE status='approved'"))['c'];
    $stats['pending_apps']   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as c FROM clinic_appointments WHERE status='pending'"))['c'];
    $stats['rejected_apps']  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as c FROM clinic_appointments WHERE status='reject'"))['c'];

    return $stats;
}
// جلب تقرير المواعيد مفصلاً حسب كل طبيب وتخصصه
function fetch_doctors_report(mysqli $conn)
{
    $res = array();
    $query = "SELECT clinic_doctors.doctor_name, clinic_services.services_title,
COUNT(clinic_appointments.id) as total_doc_apps,
SUM(CASE WHEN clinic_appointments.status = 'approved' THEN 1 ELSE 0 END) as approved_count,
SUM(CASE WHEN clinic_appointments.status = 'pending' THEN 1 ELSE 0 END) as pending_count
FROM clinic_doctors
LEFT JOIN clinic_services ON clinic_doctors.service_id = clinic_services.id
LEFT JOIN clinic_appointments ON clinic_doctors.id = clinic_appointments.doctor_id
GROUP BY clinic_doctors.id
ORDER BY total_doc_apps DESC";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $res['bool'] = true;
        $res['alldata'] = mysqli_fetch_all($result, MYSQLI_ASSOC);
    } else {
        $res['bool'] = false;
    }
    return $res;
}
