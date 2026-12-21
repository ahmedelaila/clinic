<head>
    <title>Doctor Dashboard</title>
</head>
<?php
require_once('../sql_connect.php');
require_once('../function.php');
include("includes/header.php");

/** @var mysqli $conn */
?>
<section>
    <div class="container-fluid">
        <div class="row">
            <?php include("includes/sidebar.php"); ?>
            <div class="col-lg-8">
                <div class="row mt-4">
                    <!-- البطاقة الأولى -->
                    <div class="col-lg-4 mb-3">
                        <a href="total-patient.php" class="text-decoration-none">
                            <div class="card text-bg-primary h-100">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-8">
                                            <h6 class="card-title mb-1">Total Patients</h6>
                                            <h1 class="card-text">10</h1>
                                        </div>
                                        <div class="col-4 text-end">
                                            <img src="../image/wheelchair-fill.png" alt="Icon" class="img-fluid">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- البطاقة الثانية -->
                    <div class="col-lg-4 mb-3">
                        <a href="daily-appointment.php" class="text-decoration-none">
                            <div class="card text-bg-info h-100">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-8">
                                            <h6 class="card-title mb-1">Today Appointment</h6>
                                            <h1 class="card-text">10</h1>
                                        </div>
                                        <div class="col-4 text-end">
                                            <img src="../image/calendar-check-fill.png" alt="Icon" class="img-fluid">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- البطاقة الثالثة -->
                    <div class="col-lg-4 mb-3">
                        <a href="add-appointment.php" class="text-decoration-none">
                            <div class="card text-bg-warning h-100">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-8">
                                            <h4 class="card-title mb-1">Add Appointment</h4>
                                        </div>
                                        <div class="col-4 text-end">
                                            <img src="../image/calendar-plus-fill.png" alt="Icon" class="img-fluid">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">

                        <h3 class="text-center mb-4">Today Appointments</h3>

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
                            $appointments = fetch_today_appointment($conn);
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
                                            <?php if ($appoint['status'] == 'pending') {

                                            ?>
                                                <a href="#" class="btn btn-info"><img src="../image/check-fill.png" alt=""></a>
                                                <a href="#" class="btn btn-danger"><img src="../image/x-fill.png" alt=""></a>
                                            <?php
                                            } elseif ($appoint['status'] == 'approved') {
                                            ?>
                                                <a href="#" class="btn btn-success"><img src="../image/check-fill.png" alt=""></a>
                                            <?php
                                            } else {
                                            ?>
                                                <a href="#" class="btn btn-danger"><img src="../image/x-fill.png" alt=""></a>
                                            <?php } ?>
                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal2">
                                                <img src="../image/printer-fill.png" alt="">
                                            </button>
                                        </td>

                                    </tr>
                                    <span class="badge text-bg -<?php echo $color; ?>">
                                <?php
                                }
                            }
                                ?>
                        </tbody>
                    </table>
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
                        <!-- <table class="table table-bordered">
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
                                <tr>
                                    <th scope="row">1</th>
                                    <td>Ahmed</td>
                                    <td>22</td>
                                    <td>123456</td>
                                    <td>06-12-2024</td>
                                    <td><span class="badge text-bg-success">success</span></td>
                                    <td>
                                        <a href="#" class="btn btn-info"><img src="../image/check-fill.png" alt=""></a>
                                        <a href="#" class="btn btn-danger"><img src="../image/x-fill.png" alt=""></a>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">2</th>
                                    <td>Ahmed</td>
                                    <td>22</td>
                                    <td>123456</td>
                                    <td>06-12-2024</td>
                                    <td><span class="badge text-bg-success">success</span></td>
                                    <td>
                                        <a href="#" class="btn btn-info"><img src="../image/check-fill.png" alt=""></a>
                                        <a href="#" class="btn btn-danger"><img src="../image/x-fill.png" alt=""></a>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">3</th>
                                    <td>Ahmed</td>
                                    <td>22</td>
                                    <td>123456</td>
                                    <td>06-12-2024</td>
                                    <td><span class="badge text-bg-success">success</span></td>
                                    <td>
                                        <a href="#" class="btn btn-info"><img src="../image/check-fill.png" alt=""></a>
                                        <a href="#" class="btn btn-danger"><img src="../image/x-fill.png" alt=""></a>
                                    </td>
                                </tr>
                            </tbody>
                        </table> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<?php include("includes/footer.php"); ?>