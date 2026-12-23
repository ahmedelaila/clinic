<?php
require_once(__DIR__ . '/sql_connect.php');

date_default_timezone_set('Asia/Gaza');
// أخطاء قاعدة البيانات تُرمى كاستثناءات
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// ================= دوال مساعدة =================
// كل الاستعلامات تمر من هنا: prepare ثم bind_param ثم execute
function db_run(mysqli $conn, string $sql, string $types = "", ...$params): mysqli_stmt
{
    $stmt = $conn->prepare($sql);
    if ($types !== "") {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    return $stmt;
}

function db_all(mysqli $conn, string $sql, string $types = "", ...$params): array
{
    return db_run($conn, $sql, $types, ...$params)->get_result()->fetch_all(MYSQLI_ASSOC);
}

function db_one(mysqli $conn, string $sql, string $types = "", ...$params): ?array
{
    return db_run($conn, $sql, $types, ...$params)->get_result()->fetch_assoc();
}

// نفس شكل النتيجة القديم: bool + alldata
function db_result(mysqli $conn, string $sql, string $types = "", ...$params): array
{
    $rows = db_all($conn, $sql, $types, ...$params);
    return $rows ? ['bool' => true, 'alldata' => $rows] : ['bool' => false];
}

// تسجيل تفاصيل الخطأ في السجل بدل عرضها للمستخدم
function db_fail(mysqli_sql_exception $e): string
{
    error_log($e->getMessage());
    return "Database error, the operation was not completed.";
}

function valid_phone(string $phone): bool
{
    return preg_match('/^[0-9]{7,15}$/D', $phone) === 1;
}

function is_today_or_later(string $date): bool
{
    $d = DateTime::createFromFormat('!Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date && $date >= date('Y-m-d');
}

function current_doctor_id(array $data): ?int
{
    if (($_SESSION['role'] ?? '') === 'doctor' && isset($_SESSION['doctor_id'])) {
        return (int)$_SESSION['doctor_id'];
    }
    return !empty($data['doctor_id']) ? (int)$data['doctor_id'] : null;
}

// يرجع [رقم المريض, كلمة المرور المؤقتة أو null إذا كان موجوداً]
function find_or_create_patient(mysqli $conn, string $name, int $age, string $phone, string $gender, string $email = ''): array
{
    $row = db_one($conn, "SELECT id FROM clinic_patients WHERE Phone = ? LIMIT 1", "s", $phone);
    if ($row) {
        return [(int)$row['id'], null];
    }
    $temp  = bin2hex(random_bytes(5)); // 10 خانات عشوائية بدل 123456
    $hash  = password_hash($temp, PASSWORD_DEFAULT);
    $email = ($email === '') ? null : $email;
    db_run($conn, "INSERT INTO clinic_patients (full_name, Age, Phone, email, gender, is_verify, password)
                   VALUES (?, ?, ?, ?, ?, 'verified', ?)", "sissss", $name, $age, $phone, $email, $gender, $hash);
    return [(int)$conn->insert_id, $temp];
}

function temp_password_note(?string $temp): string
{
    return $temp === null ? "" : " Your temporary password is: $temp (log in with your phone number).";
}

function remove_image(string $file): void
{
    $path = "../image/" . $file;
    if ($file !== '' && is_file($path)) {
        unlink($path);
    }
}

// ================= إلغاء المواعيد (قبل 24 ساعة على الأقل) =================
function can_cancel_appointment(array $app): bool
{
    if (!in_array($app['status'], ['pending', 'approved'], true)) {
        return false;
    }
    // الموعد بدون ساعة يُحسب من بداية يومه
    $starts = strtotime($app['appointment_date'] . ' ' . ($app['appointment_time'] ?: '00:00:00'));
    return $starts - time() >= 24 * 60 * 60;
}

function cancel_appointment(mysqli $conn, int $appointment_id, int $patient_id): array
{
    // شرط patient_id يمنع إلغاء موعد مريض آخر
    $app = db_one($conn, "SELECT status, appointment_date, appointment_time FROM clinic_appointments
                          WHERE id = ? AND patient_id = ?", "ii", $appointment_id, $patient_id);
    if (!$app) {
        return ['bool' => false, 'msg' => 'الموعد غير موجود.'];
    }
    if (!can_cancel_appointment($app)) {
        return ['bool' => false, 'msg' => 'لا يمكن الإلغاء: يجب أن يكون قبل الموعد بـ 24 ساعة على الأقل.'];
    }
    db_run($conn, "UPDATE clinic_appointments SET status = 'cancelled' WHERE id = ? AND patient_id = ?", "ii", $appointment_id, $patient_id);
    return ['bool' => true, 'msg' => 'تم إلغاء الموعد.'];
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

// زر الإلغاء للوحة المريض: يظهر فقط إذا كان الإلغاء مسموحاً
function cancel_button(array $app): string
{
    if (!can_cancel_appointment($app)) {
        return '';
    }
    return '<form method="post" action="../cancel_appointment.php" onsubmit="return confirm(\'تأكيد إلغاء الموعد؟\')">'
        . '<input type="hidden" name="csrf" value="' . csrf_token() . '">'
        . '<input type="hidden" name="appointment_id" value="' . (int)$app['id'] . '">'
        . '<button type="submit" class="btn btn-sm btn-outline-danger">إلغاء الموعد</button></form>';
}

// ================= دوال النظام =================

// تسجيل الدخول القديم (للتوافق)
function check_login(mysqli $conn, array $data)
{
    $admin = db_one($conn, "SELECT * FROM admin_login WHERE username = ? LIMIT 1", "s", trim($data['user_name']));

    if ($admin && password_verify(trim($data['password']), $admin['password'])) {
        $_SESSION['loginstatus_doctor'] = true;
        return ['bool' => true];
    }
    return ['bool' => false];
}

// تسجيل حساب مريض جديد
function register_patient(mysqli $conn, array $data)
{
    $full_name = trim($data['full_name'] ?? '');
    $age       = (int)($data['age'] ?? 0);
    $phone     = trim($data['phone'] ?? '');
    $email     = trim($data['email'] ?? '');
    $gender    = trim($data['gender'] ?? '');
    $password  = trim($data['password'] ?? '');

    // التحقق من المدخلات
    if ($full_name === '' || $gender === '' || $age < 1 || $age > 120) {
        return ['bool' => false, 'msg' => 'الرجاء تعبئة الاسم والجنس وعمر صحيح.'];
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['bool' => false, 'msg' => 'صيغة البريد الإلكتروني غير صحيحة!'];
    }
    if (!valid_phone($phone)) {
        return ['bool' => false, 'msg' => 'رقم الهاتف يجب أن يكون أرقاماً فقط (من 7 إلى 15 رقماً).'];
    }
    if (!preg_match('/^.{8,}$/us', $password) || strlen($password) > 72) {
        return ['bool' => false, 'msg' => 'كلمة المرور يجب ألا تقل عن 8 خانات (وألا تتجاوز 72 بايت).'];
    }

    try {
        if (db_one($conn, "SELECT id FROM clinic_patients WHERE Phone = ? OR email = ? LIMIT 1", "ss", $phone, $email)) {
            return ['bool' => false, 'msg' => 'رقم الهاتف أو البريد الإلكتروني مسجل مسبقاً!'];
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        db_run($conn, "INSERT INTO clinic_patients (full_name, Age, Phone, email, gender, is_verify, password)
                       VALUES (?, ?, ?, ?, ?, 'verified', ?)", "sissss", $full_name, $age, $phone, $email, $gender, $hash);
        return ['bool' => true, 'msg' => 'تم إنشاء حسابك بنجاح! يمكنك تسجيل الدخول الآن.'];
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            return ['bool' => false, 'msg' => 'رقم الهاتف أو البريد الإلكتروني مسجل مسبقاً!'];
        }
        return ['bool' => false, 'msg' => db_fail($e)];
    }
}

// تسجيل الدخول الموحد وتوجيه المستخدم حسب دوره (Admin / Doctor / Patient)
function unified_login(mysqli $conn, string $login_id, string $password)
{
    $login_id = trim($login_id);
    $password = trim($password);
    $fail = ['bool' => false, 'msg' => 'بيانات الدخول غير صحيحة! تأكد من الاسم/الإيميل/الهاتف وكلمة المرور.'];
    if ($login_id === '' || $password === '') {
        return $fail;
    }

    // أ) فحص حساب المشرف (Admin)
    $admin = db_one($conn, "SELECT * FROM admin_login WHERE username = ? LIMIT 1", "s", $login_id);
    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['role'] = 'admin';
        $_SESSION['loginstatus_admin'] = true;
        $_SESSION['user_name'] = $admin['username'];
        return ['bool' => true, 'redirect' => 'admin/index.php'];
    }

    // ب) فحص حساب الطبيب (Doctor)
    $doc = db_one($conn, "SELECT * FROM clinic_doctors WHERE email = ? LIMIT 1", "s", $login_id);
    if ($doc && password_verify($password, $doc['password'])) {
        session_regenerate_id(true);
        $_SESSION['role'] = 'doctor';
        $_SESSION['doctor_id'] = $doc['id'];
        $_SESSION['doctor_name'] = $doc['doctor_name'];
        $_SESSION['loginstatus_doctor'] = true;
        return ['bool' => true, 'redirect' => 'doctor/index.php'];
    }

    // ج) فحص حساب المريض (Patient)
    $patients = db_all($conn, "SELECT * FROM clinic_patients WHERE Phone = ? OR email = ?", "ss", $login_id, $login_id);
    foreach ($patients as $pat) {
        if (password_verify($password, $pat['password'])) {
            session_regenerate_id(true);
            $_SESSION['role'] = 'patient';
            $_SESSION['patient_id'] = $pat['id'];
            $_SESSION['patient_name'] = $pat['full_name'];
            return ['bool' => true, 'redirect' => 'patient/index.php'];
        }
    }

    return $fail;
}

// إضافة طبيب جديد مع تخصصه وصورته
function add_doctor(mysqli $conn, array $data, string $doctor_image)
{
    $password = trim($data['password'] ?? '');
    if ($password === '') {
        return "Error: Password is required!";
    }
    try {
        db_run($conn, "INSERT INTO clinic_doctors (service_id, doctor_name, email, password, phone, doctor_image, bio)
                       VALUES (?, ?, ?, ?, ?, ?, ?)", "issssss",
            (int)$data['service_id'], $data['doctor_name'], trim($data['email']),
            password_hash($password, PASSWORD_DEFAULT), $data['phone'], $doctor_image, $data['bio']);
        return "Doctor added successfully!";
    } catch (mysqli_sql_exception $e) {
        return db_fail($e);
    }
}

// جلب جميع الأطباء مع اسم التخصص
function fetch_all_doctors(mysqli $conn, $service_id = 0)
{
    $sql = "SELECT clinic_doctors.*, clinic_services.services_title
            FROM clinic_doctors
            LEFT JOIN clinic_services ON clinic_doctors.service_id = clinic_services.id";
    if ($service_id > 0) {
        return db_result($conn, "$sql WHERE clinic_doctors.service_id = ? ORDER BY clinic_doctors.id DESC", "i", (int)$service_id);
    }
    return db_result($conn, "$sql ORDER BY clinic_doctors.id DESC");
}

// إضافة أو تحديث وقت دوام لطبيب مع منع التداخل وتعارض الأوقات
function add_doctor_schedule(mysqli $conn, array $data)
{
    $doctor_id     = (int)$data['doctor_id'];
    $day_of_week   = $data['day_of_week'];
    $start_time    = $data['start_time'];
    $end_time      = $data['end_time'];
    $slot_duration = (int)$data['slot_duration'];

    if (strtotime($end_time) <= strtotime($start_time)) {
        return "Error: End time must be after start time!";
    }
    if ($slot_duration <= 0) {
        return "Error: Slot duration must be positive!";
    }

    $conn->begin_transaction();
    try {
        db_run($conn, "DELETE FROM doctor_schedules WHERE doctor_id = ? AND day_of_week = ?", "is", $doctor_id, $day_of_week);
        db_run($conn, "INSERT INTO doctor_schedules (doctor_id, day_of_week, start_time, end_time, slot_duration)
                       VALUES (?, ?, ?, ?, ?)", "isssi", $doctor_id, $day_of_week, $start_time, $end_time, $slot_duration);
        $conn->commit();
        return "Schedule saved successfully!";
    } catch (mysqli_sql_exception $e) {
        $conn->rollback();
        return db_fail($e);
    }
}

// جلب جدول دوام الأطباء
function fetch_doctor_schedules(mysqli $conn, $doctor_id = 0)
{
    $sql = "SELECT doctor_schedules.*, clinic_doctors.doctor_name
            FROM doctor_schedules
            INNER JOIN clinic_doctors ON doctor_schedules.doctor_id = clinic_doctors.id";
    $order = "ORDER BY doctor_schedules.doctor_id, FIELD(day_of_week, 'Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday','Friday')";
    if ($doctor_id > 0) {
        return db_result($conn, "$sql WHERE doctor_schedules.doctor_id = ? $order", "i", (int)$doctor_id);
    }
    return db_result($conn, "$sql $order");
}

// إضافة مريض وموعد من لوحة الطبيب
function add_appointment(mysqli $conn, array $data)
{
    $date  = $data['date'] ?? '';
    $phone = trim($data['phone'] ?? '');
    $email = trim($data['email'] ?? '');
    if (!is_today_or_later($date)) {
        return "Error: Appointment date cannot be in the past!";
    }
    if (!valid_phone($phone)) {
        return "Error: Phone must contain digits only (7-15).";
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Error: Invalid email address!";
    }
    try {
        [$patient_id, $temp] = find_or_create_patient($conn, $data['full_name'], (int)$data['age'], $phone, $data['gender'], $email);
        db_run($conn, "INSERT INTO clinic_appointments (patient_id, doctor_id, appointment_date, description, status, created_by)
                       VALUES (?, ?, ?, ?, 'approved', 'doctor')", "iiss",
            $patient_id, current_doctor_id($data), $date, $data['description']);
        if ($temp !== null) {
            // اعرضها للطبيب ليسلمها للمريض ثم احذفها من الجلسة
            $_SESSION['new_patient_password'] = $temp;
        }
        return 'data inserted';
    } catch (mysqli_sql_exception $e) {
        return db_fail($e);
    }
}

// إضافة موعد لمريض مسجل مسبقاً
function add_single_appointment(mysqli $conn, array $data)
{
    if (!is_today_or_later($data['appointment_date'] ?? '')) {
        return "Error: Appointment date cannot be in the past!";
    }
    try {
        db_run($conn, "INSERT INTO clinic_appointments (patient_id, doctor_id, appointment_date, description, status, created_by)
                       VALUES (?, ?, ?, ?, 'approved', 'doctor')", "iiss",
            (int)$data['patient_id'], current_doctor_id($data), $data['appointment_date'], $data['description']);
        return 'Appointment Booked Successfully!';
    } catch (mysqli_sql_exception $e) {
        return db_fail($e);
    }
}
// توليد الأوقات المتاحة لطبيب في تاريخ محدد (مع استبعاد الأوقات المحجوزة)
function get_available_slots(mysqli $conn, int $doctor_id, string $date)
{
    if (!is_today_or_later($date)) {
        return ['status' => false, 'message' => "You cannot book a date in the past."];
    }
    $day_name = date('l', strtotime($date));
    $schedule = db_one($conn, "SELECT * FROM doctor_schedules WHERE doctor_id = ? AND day_of_week = ? LIMIT 1", "is", $doctor_id, $day_name);
    if (!$schedule) {
        return ['status' => false, 'message' => "Doctor is not available on $day_name."];
    }
    $start    = strtotime($date . ' ' . $schedule['start_time']);
    $end      = strtotime($date . ' ' . $schedule['end_time']);
    $duration = (int)$schedule['slot_duration'] * 60;

    $rows = db_all($conn, "SELECT appointment_time FROM clinic_appointments
                           WHERE doctor_id = ? AND appointment_date = ?
                           AND status NOT IN ('reject', 'cancelled')", "is", $doctor_id, $date);
    $booked_times = array();
    foreach ($rows as $row) {
        if (!empty($row['appointment_time'])) {
            $booked_times[] = date('H:i', strtotime($row['appointment_time']));
        }
    }

    $available_slots = array();
    for ($time = $start; $duration > 0 && ($time + $duration) <= $end; $time += $duration) {
        $slot_24 = date('H:i', $time);
        // استبعاد الأوقات التي مضت والمحجوزة
        if ($time > time() && !in_array($slot_24, $booked_times)) {
            $available_slots[] = ['time_24' => $slot_24, 'time_12' => date('h:i A', $time)];
        }
    }
    if (empty($available_slots)) {
        return ['status' => false, 'message' => "No available slots on this date."];
    }
    return ['status' => true, 'slots' => $available_slots];
}
// حفظ الحجز الذكي للمريض مع منع التكرار
function book_smart_appointment(mysqli $conn, array $data)
{
    $doctor_id = (int)$data['doctor_id'];
    $app_date  = $data['appointment_date'] ?? '';
    $app_time  = substr($data['appointment_time'] ?? '', 0, 5);
    $phone     = trim($data['phone'] ?? '');

    if (!valid_phone($phone)) {
        return ['bool' => false, 'msg' => "Phone must contain digits only (7-15)."];
    }
    try {
        // الوقت المطلوب يجب أن يكون ضمن الأوقات المتاحة (مستقبلي، ضمن الدوام، غير محجوز)
        $slots = get_available_slots($conn, $doctor_id, $app_date);
        if (!$slots['status']) {
            return ['bool' => false, 'msg' => $slots['message']];
        }
        if (!in_array($app_time, array_column($slots['slots'], 'time_24'), true)) {
            return ['bool' => false, 'msg' => "Sorry! This time slot is not available. Please choose another time."];
        }
        [$patient_id, $temp] = find_or_create_patient($conn, $data['full_name'], (int)$data['age'], $phone, $data['gender']);
        db_run($conn, "INSERT INTO clinic_appointments (patient_id, doctor_id, appointment_date, appointment_time, description, status, created_by)
                       VALUES (?, ?, ?, ?, ?, 'pending', 'patient')", "iisss",
            $patient_id, $doctor_id, $app_date, $app_time, $data['description']);
        $msg = "Appointment booked successfully for $app_date at " . date('h:i A', strtotime($app_time)) . "!";
        return ['bool' => true, 'msg' => $msg . temp_password_note($temp)];
    } catch (mysqli_sql_exception $e) {
        return ['bool' => false, 'msg' => db_fail($e)];
    }
}
// حجز الزوار العام
function book_patient_appointment(mysqli $conn, array $data)
{
    $phone    = trim($data['phone'] ?? '');
    $age      = !empty($data['age']) ? (int)$data['age'] : 0;
    $app_date = !empty($data['appointment_date']) ? $data['appointment_date'] : date('Y-m-d');
    $full_description = "[" . $data['clinic_service'] . "] - " . $data['description'];

    if (!is_today_or_later($app_date)) {
        return "Booking failed: the date cannot be in the past.";
    }
    if (!valid_phone($phone)) {
        return "Booking failed: phone must contain digits only (7-15).";
    }
    try {
        [$patient_id, $temp] = find_or_create_patient($conn, $data['full_name'], $age, $phone, $data['gender']);
        db_run($conn, "INSERT INTO clinic_appointments (patient_id, appointment_date, description, status, created_by)
                       VALUES (?, ?, ?, 'pending', 'patient')", "iss", $patient_id, $app_date, $full_description);
        return "Your appointment has been booked successfully! Status: Pending approval." . temp_password_note($temp);
    } catch (mysqli_sql_exception $e) {
        return "Booking failed: " . db_fail($e);
    }
}
// جلب المواعيد للطبيب أو الأدمن مع الفلترة
function find_total_appointments(mysqli $conn, $filtter = 'Total')
{
    $today = date('Y-m-d');
    $conditions = array();
    $types = "";
    $params = array();
    if (isset($_SESSION['role']) && $_SESSION['role'] == 'doctor' && isset($_SESSION['doctor_id'])) {
        $conditions[] = "clinic_appointments.doctor_id = ?";
        $types .= "i";
        $params[] = (int)$_SESSION['doctor_id'];
    }
    if ($filtter == 'Today' || $filtter == 'Upcoming') {
        $conditions[] = "clinic_appointments.appointment_date " . ($filtter == 'Today' ? "=" : ">") . " ?";
        $types .= "s";
        $params[] = $today;
    }
    $where = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";
    return db_result($conn, "SELECT clinic_appointments.*, clinic_patients.full_name, clinic_patients.Age, clinic_patients.Phone,
               clinic_doctors.doctor_name, visits.diagnosis, visits.prescription
        FROM clinic_appointments
        LEFT JOIN clinic_patients ON clinic_appointments.patient_id = clinic_patients.id
        LEFT JOIN clinic_doctors ON clinic_appointments.doctor_id = clinic_doctors.id
        LEFT JOIN visits ON visits.appointment_id = clinic_appointments.id
        $where
        ORDER BY clinic_appointments.id DESC", $types, ...$params);
}
// تحديث حالة الموعد (قبول / رفض)
function update_appointment_status(mysqli $conn, $id, $status)
{
    if ($status !== 'approved' && $status !== 'reject') {
        return "Invalid status!";
    }
    $stmt = db_run($conn, "UPDATE clinic_appointments SET status = ? WHERE id = ? AND status != 'cancelled'", "si", $status, (int)$id);
    if ($stmt->affected_rows > 0) {
        return ($status == 'approved') ? "Appointment approved successfully!" : "Appointment rejected!";
    }
    return "No changes made.";
}
// حفظ التشخيص والوصفة الطبية
function save_visit_notes(mysqli $conn, array $data)
{
    $app_id = (int)$data['appointment_id'];
    $conn->begin_transaction();
    try {
        $app = db_one($conn, "SELECT status FROM clinic_appointments WHERE id = ? FOR UPDATE", "i", $app_id);
        if (!$app || $app['status'] === 'cancelled') {
            $conn->rollback();
            return "Error: Appointment not found or cancelled.";
        }
        db_run($conn, "INSERT INTO visits (appointment_id, diagnosis, prescription) VALUES (?, ?, ?)
                       ON DUPLICATE KEY UPDATE diagnosis = VALUES(diagnosis), prescription = VALUES(prescription)",
            "iss", $app_id, $data['diagnosis'], $data['prescription']);
        db_run($conn, "UPDATE clinic_appointments SET status = 'approved' WHERE id = ?", "i", $app_id);
        $conn->commit();
        return "Visit notes & prescription saved successfully!";
    } catch (mysqli_sql_exception $e) {
        $conn->rollback();
        return db_fail($e);
    }
}
// جلب مواعيد اليوم
function fetch_today_appointment(mysqli $conn)
{
    return db_result($conn, "SELECT clinic_appointments.*, clinic_patients.full_name, clinic_patients.Age, clinic_patients.Phone,
               visits.diagnosis, visits.prescription
        FROM clinic_appointments
        LEFT JOIN clinic_patients ON clinic_appointments.patient_id = clinic_patients.id
        LEFT JOIN visits ON visits.appointment_id = clinic_appointments.id
        WHERE clinic_appointments.appointment_date = ?
        ORDER BY clinic_appointments.id DESC", "s", date('Y-m-d'));
}
// جلب مواعيد مريض محدد أو جميع المواعيد
function fetch_appointment(mysqli $conn, $patient_id = 0)
{
    $sql = "SELECT clinic_appointments.*, clinic_patients.full_name, visits.diagnosis, visits.prescription
            FROM clinic_appointments
            INNER JOIN clinic_patients ON clinic_appointments.patient_id = clinic_patients.id
            LEFT JOIN visits ON visits.appointment_id = clinic_appointments.id";
    if ((int)$patient_id > 0) {
        return db_result($conn, "$sql WHERE clinic_appointments.patient_id = ? ORDER BY clinic_appointments.id DESC", "i", (int)$patient_id);
    }
    return db_result($conn, "$sql ORDER BY clinic_appointments.id DESC");
}
// جلب موعد واحد
function fetch_single_appointment(mysqli $conn, $patient_id = 0)
{
    $from = "FROM clinic_appointments
             INNER JOIN clinic_patients ON clinic_appointments.patient_id = clinic_patients.id
             LEFT JOIN visits ON visits.appointment_id = clinic_appointments.id";
    if ((int)$patient_id > 0) {
        $row = db_one($conn, "SELECT clinic_appointments.*, clinic_patients.*, visits.diagnosis, visits.prescription $from
                              WHERE clinic_appointments.patient_id = ? ORDER BY clinic_appointments.id DESC LIMIT 1", "i", (int)$patient_id);
    } else {
        $row = db_one($conn, "SELECT clinic_appointments.*, clinic_patients.full_name, visits.diagnosis, visits.prescription $from
                              ORDER BY clinic_appointments.id DESC LIMIT 1");
    }
    return $row ? ['bool' => true, 'alldata' => $row] : ['bool' => false];
}

// جلب جميع المرضى
function find_total_pateints(mysqli $conn)
{
    return db_result($conn, "SELECT clinic_patients.*, clinic_appointments.appointment_date
        FROM clinic_patients
        LEFT JOIN clinic_appointments ON clinic_patients.id = clinic_appointments.patient_id");
}
// جلب مواعيد المريض في لوحته مع الطبيب والتشخيص والوصفة
function fetch_patient_dashboard_appointments(mysqli $conn, int $patient_id)
{
    return db_result($conn, "SELECT clinic_appointments.*, clinic_doctors.doctor_name, clinic_services.services_title,
               visits.diagnosis, visits.prescription
        FROM clinic_appointments
        LEFT JOIN clinic_doctors ON clinic_appointments.doctor_id = clinic_doctors.id
        LEFT JOIN clinic_services ON clinic_doctors.service_id = clinic_services.id
        LEFT JOIN visits ON visits.appointment_id = clinic_appointments.id
        WHERE clinic_appointments.patient_id = ?
        ORDER BY clinic_appointments.appointment_date DESC, clinic_appointments.appointment_time DESC", "i", $patient_id);
}

// إضافة تفاصيل العيادة
function add_clinic_detailes(mysqli $conn, array $data, string $clinic_logo, string $about_image)
{
    try {
        db_run($conn, "INSERT INTO clinic_details (clinic_logo, clinic_name, doctor_name, phone, email, address, about_image, about_title, description)
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)", "sssssssss",
            $clinic_logo, $data['clinic_name'], $data['doctor_name'] ?? '', $data['phone'], $data['email'],
            $data['address'], $about_image, $data['about_title'], $data['about_description']);
        return "Data has been inserted successfully!";
    } catch (mysqli_sql_exception $e) {
        return db_fail($e);
    }
}
// جلب أحدث تفاصيل العيادة للواجهة الرئيسية
function fetch_clinic_details(mysqli $conn)
{
    $row = db_one($conn, "SELECT * FROM clinic_details ORDER BY clinic_id DESC LIMIT 1");
    return $row ? ['bool' => true, 'data' => $row] : ['bool' => false];
}
// إضافة سلايدر
function add_slider(mysqli $conn, array $data, string $slider_image)
{
    try {
        db_run($conn, "INSERT INTO clinic_slider (title, doctor_name, time_from, time_to, description, image)
                       VALUES (?, ?, ?, ?, ?, ?)", "ssssss",
            $data['title'], $data['doctor_name'], $data['time_from'], $data['time_to'], $data['description'], $slider_image);
        return "Slider added successfully!";
    } catch (mysqli_sql_exception $e) {
        return db_fail($e);
    }
}
// عرض السلايدر
function fetch_all_sliders(mysqli $conn)
{
    return db_result($conn, "SELECT * FROM clinic_slider ORDER BY id DESC");
}
// حذف السلايدر
function delete_slider(mysqli $conn, $id)
{
    $id = (int)$id;
    $row = db_one($conn, "SELECT image FROM clinic_slider WHERE id = ?", "i", $id);
    if (db_run($conn, "DELETE FROM clinic_slider WHERE id = ?", "i", $id)->affected_rows > 0) {
        remove_image($row['image'] ?? '');
        return "Slider deleted successfully!";
    }
    return "Failed to delete slider.";
}
// إضافة خدمة جديدة
function add_service(mysqli $conn, array $data, string $service_image)
{
    try {
        db_run($conn, "INSERT INTO clinic_services (services_image, services_title, services_description) VALUES (?, ?, ?)",
            "sss", $service_image, $data['services_title'], $data['services_description']);
        return "Service added successfully!";
    } catch (mysqli_sql_exception $e) {
        return db_fail($e);
    }
}
// عرض الخدمات مع الفرز حسب اسم العيادة
function fetch_all_services(mysqli $conn, $filter = 'All')
{
    if ($filter != 'All' && !empty($filter)) {
        return db_result($conn, "SELECT * FROM clinic_services WHERE services_title = ? ORDER BY id DESC", "s", $filter);
    }
    return db_result($conn, "SELECT * FROM clinic_services ORDER BY id DESC");
}
// جلب أسماء العيادات للقائمة المنسدلة للفرز
function fetch_service_titles(mysqli $conn)
{
    return db_all($conn, "SELECT DISTINCT services_title FROM clinic_services ORDER BY services_title ASC");
}
// تحديث الخدمة
function update_service(mysqli $conn, array $data, string $new_image = "")
{
    $id = (int)$data['service_id'];
    try {
        if (!empty($new_image)) {
            $old = db_one($conn, "SELECT services_image FROM clinic_services WHERE id = ?", "i", $id);
            db_run($conn, "UPDATE clinic_services SET services_image = ?, services_title = ?, services_description = ? WHERE id = ?",
                "sssi", $new_image, $data['services_title'], $data['services_description'], $id);
            if ($old && $old['services_image'] !== $new_image) {
                remove_image($old['services_image']);
            }
        } else {
            db_run($conn, "UPDATE clinic_services SET services_title = ?, services_description = ? WHERE id = ?",
                "ssi", $data['services_title'], $data['services_description'], $id);
        }
        return "Service updated successfully!";
    } catch (mysqli_sql_exception $e) {
        return db_fail($e);
    }
}
// حذف الخدمة
function delete_service(mysqli $conn, $id)
{
    $id = (int)$id;
    try {
        $row = db_one($conn, "SELECT services_image FROM clinic_services WHERE id = ?", "i", $id);
        if (db_run($conn, "DELETE FROM clinic_services WHERE id = ?", "i", $id)->affected_rows > 0) {
            remove_image($row['services_image'] ?? '');
            return "Service deleted successfully!";
        }
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1451) {
            return "Cannot delete: there are doctors linked to this service.";
        }
        return db_fail($e);
    }
    return "Failed to delete service.";
}
// ==========================================================
// 6. ADMIN REPORTS & STATISTICS (التقارير والإحصائيات)
// ==========================================================
// جلب الإحصائيات العامة للعيادة
function fetch_clinic_statistics(mysqli $conn)
{
    $count = function (string $sql, string $types = "", ...$params) use ($conn) {
        return db_one($conn, $sql, $types, ...$params)['c'];
    };
    $by_status = "SELECT COUNT(id) as c FROM clinic_appointments WHERE status = ?";

    return [
        'total_patients' => $count("SELECT COUNT(id) as c FROM clinic_patients"),
        'total_doctors'  => $count("SELECT COUNT(id) as c FROM clinic_doctors"),
        'total_services' => $count("SELECT COUNT(id) as c FROM clinic_services"),
        'total_apps'     => $count("SELECT COUNT(id) as c FROM clinic_appointments"),
        'approved_apps'  => $count($by_status, "s", 'approved'),
        'pending_apps'   => $count($by_status, "s", 'pending'),
        'rejected_apps'  => $count($by_status, "s", 'reject'),
    ];
}
// جلب تقرير المواعيد مفصلاً حسب كل طبيب وتخصصه
function fetch_doctors_report(mysqli $conn)
{
    return db_result($conn, "SELECT clinic_doctors.doctor_name, clinic_services.services_title,
COUNT(clinic_appointments.id) as total_doc_apps,
SUM(CASE WHEN clinic_appointments.status = 'approved' THEN 1 ELSE 0 END) as approved_count,
SUM(CASE WHEN clinic_appointments.status = 'pending' THEN 1 ELSE 0 END) as pending_count
FROM clinic_doctors
LEFT JOIN clinic_services ON clinic_doctors.service_id = clinic_services.id
LEFT JOIN clinic_appointments ON clinic_doctors.id = clinic_appointments.doctor_id
GROUP BY clinic_doctors.id
ORDER BY total_doc_apps DESC");
}