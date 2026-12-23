<?php
session_start();
require_once('../sql_connect.php');
require_once('../function.php');
/** @var mysqli $conn */

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header("Location: ../login.php");
    exit();
}

include('includes/header.php');

$patient_id   = (int)$_SESSION['patient_id'];
$patient_name = $_SESSION['patient_name'];
$clinic_res   = fetch_clinic_details($conn);
$clinic       = ($clinic_res['bool'] == true) ? $clinic_res['data'] : [];

// الإلغاء عبر POST مع رمز حماية
$cancel_alert = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_id'])) {
    if (hash_equals(csrf_token(), (string)($_POST['csrf'] ?? ''))) {
        $cancel_res = cancel_appointment($conn, (int)$_POST['cancel_id'], $patient_id);
    } else {
        $cancel_res = ['bool' => false, 'msg' => 'طلب غير صالح، حدّث الصفحة وحاول مرة أخرى.'];
    }
    $alert_cls  = $cancel_res['bool'] ? 'alert-success' : 'alert-danger';
    $cancel_alert = '<div class="alert ' . $alert_cls . ' text-center">' . $cancel_res['msg'] . '</div>';
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../index.php">
            <?php echo htmlspecialchars($clinic['clinic_name'] ?? 'Clinic Portal'); ?>
        </a>
        <div class="d-flex align-items-center text-white gap-3">
            <span>Hello <strong><?php echo htmlspecialchars($patient_name); ?></strong></span>
            <a href="../index.php#appointment" class="btn btn-light btn-sm">Booking New Appointment</a>
            <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <?php echo $cancel_alert; ?>
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h4 class="mb-0 text-primary">My Appointments</h4>
            <a href="../index.php#appointment" class="btn btn-primary btn-sm">Booking</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Doctor</th>
                            <th>Specialty</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Prescription</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $my_apps = fetch_patient_dashboard_appointments($conn, $patient_id);
                        if ($my_apps['bool'] == true) {
                            $i = 1;
                            foreach ($my_apps['alldata'] as $app) {
                                $badge = 'warning';
                                if ($app['status'] == 'approved') $badge = 'success';
                                elseif ($app['status'] == 'reject' || $app['status'] == 'cancelled') $badge = 'danger';

                                $can_cancel = can_cancel_appointment($app);
                        ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo !empty($app['doctor_name']) ? 'Dr. ' . htmlspecialchars($app['doctor_name']) : '-'; ?></td>
                                    <td><?php echo !empty($app['services_title']) ? htmlspecialchars($app['services_title']) : '-'; ?></td>
                                    <td><?php echo $app['appointment_date']; ?></td>
                                    <td>
                                        <?php echo !empty($app['appointment_time']) ? date("h:i A", strtotime($app['appointment_time'])) : '-'; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo $badge; ?>"><?php echo $app['status']; ?></span>
                                    </td>
                                    <td>
                                        <?php if (!empty($app['diagnosis']) || !empty($app['prescription'])) { ?>
                                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#rxModal<?php echo $app['id']; ?>">
                                                Show Med
                                            </button>
                                        <?php } else { ?>
                                            <span class="text-muted small">No Notice</span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <?php if ($can_cancel) { ?>
                                            <form method="post" action="index.php" onsubmit="return confirm('Are you sure you want to cancel this appointment?');">
                                                <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
                                                <input type="hidden" name="cancel_id" value="<?php echo (int)$app['id']; ?>">
                                                <button type="submit" class="btn btn-outline-danger btn-sm">Cancel</button>
                                            </form>
                                        <?php } elseif (!in_array($app['status'], ['reject', 'cancelled'])) { ?>
                                            <span class="text-muted small">Locked (&lt;24h)</span>
                                        <?php } else { ?>
                                            <span class="text-muted small">-</span>
                                        <?php } ?>
                                    </td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo '<tr><td colspan="8" class="text-muted py-4">No Appointment.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
if (isset($my_apps['bool']) && $my_apps['bool'] == true) {
    foreach ($my_apps['alldata'] as $app) {
        if (!empty($app['diagnosis']) || !empty($app['prescription'])) {
?>
            <div class="modal fade" id="rxModal<?php echo $app['id']; ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">Reports - <?php echo $app['appointment_date']; ?></h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body text-start">
                            <p><strong>الطبيب المعالج:</strong> Dr. <?php echo htmlspecialchars($app['doctor_name'] ?? '-'); ?></p>
                            <hr>
                            <h6 class="text-primary">Diagnosis:</h6>
                            <p class="bg-light p-2 rounded"><?php echo nl2br(htmlspecialchars($app['diagnosis'] ?? '')); ?></p>
                            <h6 class="text-success">Prescription:</h6>
                            <p class="bg-light p-2 rounded"><?php echo nl2br(htmlspecialchars($app['prescription'] ?? '')); ?></p>
                        </div>
                    </div>
                </div>
            </div>
<?php
        }
    }
}
include('includes/footer.php');
?>