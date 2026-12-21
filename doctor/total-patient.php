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
        <div class="col-lg-8 p-0">
            <div class="row justify-content-center mt-4">
                <div class="col-lg-11">
                    <h3 class="text-center mb-4">Total Patients</h3>
                    <?php
                    if (isset($_POST['submit'])) {
                        $AddResponse = add_single_appointment($conn, $_POST);
                        echo '<div class="alert alert-info text-center">' . $AddResponse . '</div>';
                    } ?>

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Patient Name</th>
                                <th scope="col">Age</th>
                                <th scope="col">Phone</th>
                                <th scope="col">Email</th>
                                <th scope="col">Appointment Date</th>
                                <th scope="col">Action(view/add)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $patients = find_total_pateints($conn);
                            if ($patients['bool'] == true) {
                                $i = 1;
                                foreach ($patients['alldata'] as $patient) {
                                // print_r($patient);    
                                $appointment = fetch_single_appointment($conn, $patient['appointment_date']);
                                
                                        // print_r ($appointments['alldata']);
                                
                            ?>
                                    <tr>
                                        <th scope="row"><?php echo $i++; ?></th>
                                        <td><?php echo $patient['full_name']; ?></td>
                                        <td><?php echo $patient['Age']; ?></td>
                                        <td><?php echo $patient['Phone']; ?></td>
                                        <td><?php echo $patient['email']; ?></td>
                                        <td><?php echo $patient['appointment_date']; ?></td>
                                        <td>
                                            <a href="patient-total-appointment.php?id=<?php echo $patient['id']; ?>" class="btn btn-primary">
                                                <img src="../image/small-calendar-fill.png" alt="">
                                            </a>

                                            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#exampleModal<?php echo $patient['id']; ?>">
                                                <img src="../image/small-calendar-fill.png" alt="">
                                            </button>
                                        </td>
                                    </tr>
                            <?php
                                }
                                }
                            ?>
                        </tbody>
                    </table>

                    <!-- وضع نوافذ الـ Modal خارج الجدول تماماً -->
                    <?php
                    if ($patients['bool'] == true) {
                        foreach ($patients['alldata'] as $patient) {
                    ?>
                            <div class="modal fade" id="exampleModal<?php echo $patient['id']; ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5">Add Appointment (<?php echo $patient['full_name']; ?>)(<?php echo $patient['id']; ?>)</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="post" action="">
                                                <table class="table table-bordered">
                                                    <tbody>
                                                        <tr>
                                                            <th scope="col">Appointment Date</th>
                                                            <td><input type="date" name="appointment_date" class="form-control" required></td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="col">Description</th>
                                                            <td>
                                                                <textarea class="form-control" name="description" required></textarea>
                                                                <input type="hidden" name="patient_id" value="<?php echo $patient['id']; ?>">
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <button type="submit" name="submit" class="btn btn-primary form-control">Add Appointment</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    <?php
                        }
                    }
                    ?>

                    </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>
 <?php
                            //     }
                            // }
                            ?>
<?php include("includes/footer.php"); ?>