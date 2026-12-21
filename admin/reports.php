<?php
require_once('../sql_connect.php');
require_once('../function.php');
include("includes/header.php");
/** @var mysqli $conn */
$stats      = fetch_clinic_statistics($conn);
$doc_report = fetch_doctors_report($conn);
?>


<div class="container-fluid p-0">
    <div class="d-flex">
        <!-- القائمة الجانبية للأدمن -->
        <?php include("includes/sidebar.php"); ?>

        <div class="flex-grow-1 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="mb-0">Clinic Reports & Statistics</h3>
                <button onclick="window.print()" class="btn btn-primary no-print">
                    <img src="../image/printer-fill.png" width="16" class="me-1" alt=""> Print Report
                </button>
            </div>
            <div class="row g-3 mb-4 text-center">
                <div class="col-md-3">
                    <div class="card bg-primary text-white shadow-sm p-3">
                        <h6>Total Patients</h6>
                        <h2 class="mb-0"><?php echo $stats['total_patients']; ?></h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-dark shadow-sm p-3">
                        <h6>Total Doctors</h6>
                        <h2 class="mb-0"><?php echo $stats['total_doctors']; ?></h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-secondary text-white shadow-sm p-3">
                        <h6>Clinic Services</h6>
                        <h2 class="mb-0"><?php echo $stats['total_services']; ?></h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-dark text-white shadow-sm p-3">
                        <h6>Total Appointments</h6>
                        <h2 class="mb-0"><?php echo $stats['total_apps']; ?></h2>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-5 text-center">
                <div class="col-md-4">
                    <div class="card border-success shadow-sm p-3">
                        <h6 class="text-success">Approved Appointments</h6>
                        <h3 class="text-success mb-0"><?php echo $stats['approved_apps']; ?></h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-warning shadow-sm p-3">
                        <h6 class="text-warning">Pending Appointments</h6>
                        <h3 class="text-warning mb-0"><?php echo $stats['pending_apps']; ?></h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-danger shadow-sm p-3">
                        <h6 class="text-danger">Rejected Appointments</h6>
                        <h3 class="text-danger mb-0"><?php echo $stats['rejected_apps']; ?></h3>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white fw-bold py-3">
                    Appointments Breakdown by Doctor
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-hover text-center align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Doctor Name</th>
                                <th>Specialty</th>
                                <th>Total Appointments</th>
                                <th>Approved</th>
                                <th>Pending</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($doc_report['bool'] == true) {
                                $i = 1;
                                foreach ($doc_report['alldata'] as $row) {
                            ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td>Dr. <?php echo $row['doctor_name']; ?></td>
                                        <td><span class="badge bg-info text-dark"><?php echo $row['services_title'] ?? '-'; ?></span></td>
                                        <td><span class="badge bg-primary fs-6"><?php echo $row['total_doc_apps']; ?></span></td>
                                        <td><span class="badge bg-success"><?php echo $row['approved_count'] ?? 0; ?></span></td>
                                        <td><span class="badge bg-warning text-dark"><?php echo $row['pending_count'] ?? 0; ?></span></td>
                                    </tr>
                            <?php
                                }
                            } else {
                                echo '<tr><td colspan="6" class="text-muted py-3">No doctors or appointments data available.</td></tr>';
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
