<?php
require_once('../sql_connect.php');
require_once('../function.php');
include("includes/header.php");
/** @var mysqli $conn */
?>
<div class="container-fluid p-0">
    <div class="d-flex">
        <!-- القائمة الجانبية -->
        <?php include("includes/sidebar.php"); ?>

        <!-- محتوى الصفحة الرئيسي -->
        <div class="flex-grow-1 p-4">
            <div class="row justify-content-center mt-3">
                <div class="col-lg-10">
                    <h3 class="text-center mb-4">Doctor Schedules</h3>

                    <?php
                    if (isset($_POST['save_schedule'])) {
                        $msg = add_doctor_schedule($conn, $_POST);
                        $alert = (strpos($msg, 'Error') !== false) ? 'alert-danger' : 'alert-success';
                        echo '<div class="alert ' . $alert . ' text-center">' . $msg . '</div>';
                    }
                    $doctors = fetch_all_doctors($conn);
                    ?>

                    <!-- فورم إضافة / تحديث وقت دوام -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">Set Working Hours</div>
                        <div class="card-body">
                            <form method="post" action="">
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Select Doctor</label>
                                        <select name="doctor_id" class="form-select" required>
                                            <option value="">Choose Doctor...</option>
                                            <?php
                                            if ($doctors['bool'] == true) {
                                                foreach ($doctors['alldata'] as $doc) {
                                                    echo '<option value="' . $doc['id'] . '">' . $doc['doctor_name'] . ' (' . $doc['services_title'] . ')</option>';
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Day of Week</label>
                                        <select name="day_of_week" class="form-select" required>
                                            <option value="Saturday">Saturday</option>
                                            <option value="Sunday">Sunday</option>
                                            <option value="Monday">Monday</option>
                                            <option value="Tuesday">Tuesday</option>
                                            <option value="Wednesday">Wednesday</option>
                                            <option value="Thursday">Thursday</option>
                                            <option value="Friday">Friday</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">From</label>
                                        <input type="time" name="start_time" class="form-control" required>
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">To</label>
                                        <input type="time" name="end_time" class="form-control" required>
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">Duration (Min)</label>
                                        <input type="number" name="slot_duration" min="5" max="120" value="20" class="form-control" required>
                                    </div>
                                </div>
                                <button type="submit" name="save_schedule" class="btn btn-primary">Save Schedule</button>
                            </form>
                        </div>
                    </div>

                    <table class="table table-bordered align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Doctor Name</th>
                                <th>Day</th>
                                <th>Working Hours</th>
                                <th>Slot Duration</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $schedules = fetch_doctor_schedules($conn);
                            if ($schedules['bool'] == true) {
                                $i = 1;
                                foreach ($schedules['alldata'] as $sch) {
                            ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo $sch['doctor_name']; ?></td>
                                        <td><span class="badge bg-secondary"><?php echo $sch['day_of_week']; ?></span></td>
                                        <td>
                                            <?php echo date("h:i A", strtotime($sch['start_time'])) . " - " . date("h:i A", strtotime($sch['end_time'])); ?>
                                        </td>
                                        <td><?php echo $sch['slot_duration']; ?> mins</td>
                                    </tr>
                            <?php
                                }
                            } else {
                                echo '<tr><td colspan="5">No schedules set yet.</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>
<?php include("includes/footer.php"); ?>