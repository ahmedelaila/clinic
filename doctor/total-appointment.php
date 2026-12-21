<?php
require_once('../sql_connect.php');
require_once('../function.php');
include("includes/header.php");

/** @var mysqli $conn */
if (isset($_POST['save_notes'])) {
    $notes_msg = save_visit_notes($conn, $_POST);
    echo '<div class="alert alert-success text-center">' . $notes_msg . '</div>';
}
?>
<div class="container-fluid p-0">
    <div class="d-flex">
        <?php include("includes/sidebar.php"); ?>

        <!-- محتوى الصفحة الرئيسي -->
        <div class="flex-grow-1 p-4">
            <div class="row justify-content-center mt-4">
                <div class="col-lg-10">

                    <h3 class="text-center mb-4">Total Appointments</h3>
                    <?php
                    // القبول والرفض للحالة
                    if (isset($_GET['app_id']) && isset($_GET['status'])) {
                        $status_msg = update_appointment_status($conn, $_GET['app_id'], $_GET['status']);
                        echo '<div class="alert alert-info text-center">' . $status_msg . '</div>';
                    }
                    ?>

                    <div class="row">
                        <div class="col-lg-4 p-2">
                            <?php
                            $filtter = "Total";
                            if (isset($_GET['filtter'])) {
                                $filtter = $_GET['filtter'];
                                echo $filtter;
                            } ?>
                            <form action="">
                                <div class="d-flex flex-row mb-3">
                                    <div class="p-2">
                                        <select name="filtter" class="form-select">
                                            <option value="Total" <?php if ($filtter == 'Total') echo 'selected'; ?>>Total</option>
                                            <option value="Today" <?php if ($filtter == 'Today') echo 'selected'; ?>>Today</option>
                                            <option value="Upcoming" <?php if ($filtter == 'Upcoming') echo 'selected'; ?>>Upcoming</option>
                                        </select>

                                    </div>
                                    <div class="p-2">
                                        <button type="submit" class="btn btn-primary" class="btn btn-primary">Apply</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Patient Name</th>
                                <th scope="col">Age</th>
                                <th scope="col">Phone</th>
                                <th scope="col">Appointment Date</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action(view/delete)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $appointments = find_total_appointments($conn, $filtter);
                            if ($appointments['bool'] == true) {
                                $i = 1;
                                foreach ($appointments['alldata'] as $appoint) {
                            ?>
                                    <tr>
                                        <th scope="row"><?php echo $i++; ?></th>
                                        <td><?php echo $appoint['full_name']; ?></td>
                                        <td><?php echo $appoint['Age']; ?></td>
                                        <td><?php echo $appoint['Phone']; ?></td>
                                        <td><?php echo $appoint['appointment_date']; ?></td>
                                        <td>
                                            <?php if ($appoint['status'] == 'approved') {
                                                $color = 'success';
                                            } elseif ($appoint['status'] == 'reject') {
                                                $color = 'danger';
                                            } else {
                                                $color = 'warning';
                                            } ?>
                                            <span class="badge bg-<?php echo $color; ?>">
                                                <?php echo $appoint['status']; ?></span>
                                        </td>
                                        <td>
                                            <?php if ($appoint['status'] == 'pending') { ?>
                                                <!-- زر القبول -->
                                                <a href="total-appointment.php?app_id=<?php echo $appoint['id']; ?>&status=approved&filtter=<?php echo $filtter; ?>"
                                                    class="btn btn-info" title="Approve" onclick="return confirm('Approve this appointment?');">
                                                    <img src="../image/check-fill.png" alt="">
                                                </a>
                                                <!-- زر الرفض -->
                                                <a href="total-appointment.php?app_id=<?php echo $appoint['id']; ?>&status=reject&filtter=<?php echo $filtter; ?>"
                                                    class="btn btn-danger" title="Reject" onclick="return confirm('Reject this appointment?');">
                                                    <img src="../image/x-fill.png" alt="">
                                                </a>
                                            <?php } elseif ($appoint['status'] == 'approved') { ?>
                                                <span class="btn btn-success disabled"><img src="../image/check-fill.png" alt=""></span>
                                                <!-- خيار للتراجع والرفض إذا لزم الأمر -->
                                                <a href="total-appointment.php?app_id=<?php echo $appoint['id']; ?>&status=reject&filtter=<?php echo $filtter; ?>"
                                                    class="btn btn-danger btn-sm" title="Cancel/Reject" onclick="return confirm('Reject this appointment?');">
                                                    <img src="../image/x-fill.png" alt="">
                                                </a>
                                            <?php } else { ?>
                                                <span class="btn btn-danger disabled"><img src="../image/x-fill.png" alt=""></span>
                                                <!-- خيار لإعادة القبول إذا لزم الأمر -->
                                                <a href="total-appointment.php?app_id=<?php echo $appoint['id']; ?>&status=approved&filtter=<?php echo $filtter; ?>"
                                                    class="btn btn-success btn-sm" title="Approve" onclick="return confirm('Approve this appointment?');">
                                                    <img src="../image/check-fill.png" alt="">
                                                </a>
                                            <?php } ?>

                                            <!-- زر فتح نافذة التشخيص والوصفة الطبية -->
                                            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#notesModal<?php echo $appoint['id']; ?>" title="Diagnosis & Prescription">
                                                <img src="../image/pill.png" alt="">
                                            </button>

                                            <!-- زر الطباعة -->
                                            <!-- الزر الأزرق لفتح نافذة الطباعة -->
                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#printModal<?php echo $appoint['id']; ?>" title="Print Report">
                                                <img src="../image/printer-fill.png" alt="">
                                            </button>

                                        </td>
                                    </tr>
                            <?php
                                }
                            }
                            ?>
                        </tbody>
                    </table>

                    <!-- نوافذ إدخال وحفظ التشخيص والوصفة الطبية لكل موعد -->
                    <?php
                    if (isset($appointments['bool']) && $appointments['bool'] == true) {
                        foreach ($appointments['alldata'] as $appoint) {
                    ?>
                            <div class="modal fade" id="notesModal<?php echo $appoint['id']; ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title">Visit Notes & Prescription - <?php echo $appoint['full_name']; ?></h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body text-start">
                                            <form method="post" action="">
                                                <input type="hidden" name="appointment_id" value="<?php echo $appoint['id']; ?>">
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Diagnosis</label>
                                                    <textarea name="diagnosis" class="form-control" rows="3" required><?php echo $appoint['diagnosis'] ?? ''; ?></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Prescription</label>
                                                    <textarea name="prescription" class="form-control" rows="4" required><?php echo $appoint['prescription'] ?? ''; ?></textarea>
                                                </div>
                                                <button type="submit" name="save_notes" class="btn btn-primary w-100">Save & Send to Patient</button>
                                            </form>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                                                        <!-- نافذة الطباعة -->
                            <div class="modal fade" id="printModal<?php echo $appoint['id']; ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title">Medical Report - <?php echo $appoint['full_name']; ?></h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-4 text-start printable-area">
                                            <div class="row bg-light p-3 rounded mb-3">
                                                <div class="col-6">
                                                    <p class="mb-1"><strong>Patient:</strong> <?php echo $appoint['full_name']; ?></p>
                                                    <p class="mb-0"><strong>Age / Phone:</strong> <?php echo $appoint['Age']; ?> | <?php echo $appoint['Phone']; ?></p>
                                                </div>
                                                <div class="col-6 text-end">
                                                    <p class="mb-1"><strong>Date:</strong> <?php echo $appoint['appointment_date']; ?></p>
                                                    <p class="mb-0"><strong>Status:</strong> <?php echo $appoint['status']; ?></p>
                                                </div>
                                            </div>
                                            <h6 class="text-secondary border-bottom pb-1">Complaint:</h6>
                                            <p><?php echo nl2br(htmlspecialchars($appoint['description'])); ?></p>
                                            <h6 class="text-primary border-bottom pb-1">Diagnosis:</h6>
                                            <p><?php echo !empty($appoint['diagnosis']) ? nl2br(htmlspecialchars($appoint['diagnosis'])) : 'No diagnosis recorded.'; ?></p>
                                            <h6 class="text-success border-bottom pb-1">Prescription:</h6>
                                            <p class="fs-5"><?php echo !empty($appoint['prescription']) ? nl2br(htmlspecialchars($appoint['prescription'])) : 'No prescription recorded.'; ?></p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="button" onclick="window.print()" class="btn btn-primary">Print Now</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                    <?php
                        }
                    }
                    ?>

                    <div class="modal fade" id="exampleModal2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Total Appointment</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th scope="col">Appointment Date</th>
                                                    <td><input type="date" class="form-control"></td>
                                                </tr>
                                            </thead>
                                        </table>
                                        <button class="btn btn-primary form-control">Add Apointment</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>