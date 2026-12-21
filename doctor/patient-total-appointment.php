    <head>
        <title>Patient Dashboard</title>
    </head>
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
                <div class="row justify-content-center mt-4">
                    <div class="col-lg-8">
                        <h3 class="text-center mb-4">Pateint Total Appointments</h3>

                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Patient Name</th>
                                    <th scope="col">Booking Date</th>
                                    <th scope="col">Appointment Date</th>
                                    <th scope="col">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $patient_id = isset($_GET['id']) ? $_GET['id'] : 0;
                                $appointments = fetch_appointment($conn, $patient_id);
                                if ($appointments['bool'] == true) {
                                    $i = 1;
                                    foreach ($appointments['alldata'] as $row) {
                                        // print_r ($appointments['alldata']);
                                ?>
                                        <tr>
                                            <th scope="row"><?php echo $i++; ?></th>
                                            <td><?php echo $row['full_name']; ?></td>
                                            <td><?php echo $row['created_at'] ?? '-'; ?></td>
                                            <td><?php echo $row['appointment_date']; ?></td>
                                            <td>
                                                <?php if ($row['status'] == 'approved') {
                                                    $color = 'success';
                                                } elseif ($row['status'] == 'reject') {
                                                    $color = 'danger';
                                                } else {
                                                    $color = 'warning';
                                                } ?>
                                                <span class="badge text-bg-<?php echo $color; ?>"><?php echo $row['status']; ?></span>
                                            </td>
                                        </tr>
                                <?php
                                    }
                                } else {
                                    echo '<tr><td colspan="5" class="text-center">No appointments found for this patient.</td></tr>';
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