<?php
require_once('../sql_connect.php');
require_once('../function.php');
include("includes/header.php");
/** @var mysqli $conn */

// إحصائيات عامة للأدمن
$total_doctors  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM clinic_doctors"))['c'];
$total_services = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM clinic_services"))['c'];
$total_patients = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM clinic_patients"))['c'];
?>
<div class="container-fluid p-0">
    <div class="d-flex">
        <!-- القائمة الجانبية للأدمن -->
        <?php include("includes/sidebar.php"); ?>

        <!-- محتوى الصفحة الرئيسي للأدمن -->
        <div class="flex-grow-1 p-4">
            <h3 class="text-center mb-4">Welcome Admin</h3>

            <!-- بطاقات الإحصائيات الخاصة بالأدمن -->
            <div class="row g-3 mb-5 text-white">
                <div class="col-md-4">
                    <a href="manage-doctors.php" class="text-decoration-none text-white">
                        <div class="card bg-primary shadow-sm p-3">
                            <h5>Total Doctors</h5>
                            <h2><?php echo $total_doctors; ?></h2>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="view-services.php" class="text-decoration-none text-white">
                        <div class="card bg-info shadow-sm p-3">
                            <h5>Clinic Services</h5>
                            <h2><?php echo $total_services; ?></h2>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="reports.php" class="text-decoration-none text-dark">
                        <div class="card bg-warning shadow-sm p-3">
                            <h5>Total Patients</h5>
                            <h2><?php echo $total_patients; ?></h2>
                        </div>
                    </a>
                </div>
            </div>

            <!-- جدول عرض بيانات الأطباء -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Registered Doctors</h4>
                <a href="manage-doctors.php" class="btn btn-primary btn-sm">+ Add / Manage Doctors</a>
            </div>

            <table class="table table-bordered align-middle text-center bg-white shadow-sm">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Photo</th>
                        <th>Doctor Name</th>
                        <th>Specialty</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Bio</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $doctors = fetch_all_doctors($conn);
                    if ($doctors['bool'] == true) {
                        $i = 1;
                        foreach ($doctors['alldata'] as $doc) {
                    ?>
                            <tr>
                                <th><?php echo $i++; ?></th>
                                <td>
                                    <img src="../image/<?php echo $doc['doctor_image']; ?>" width="55" height="55" class="rounded-circle" style="object-fit: cover;" alt="Doctor">
                                </td>
                                <td>Dr. <?php echo $doc['doctor_name']; ?></td>
                                <td><span class="badge bg-info text-dark"><?php echo $doc['services_title'] ?? '-'; ?></span></td>
                                <td><?php echo $doc['phone']; ?></td>
                                <td><?php echo $doc['email']; ?></td>
                                <td><?php echo !empty($doc['bio']) ? $doc['bio'] : '-'; ?></td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo '<tr><td colspan="7" class="text-muted py-4">لا يوجد أطباء مسجلون حالياً.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>

        </div>
    </div>
</div>
<?php include("includes/footer.php"); ?>