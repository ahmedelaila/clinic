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
                    <h3 class="text-center mb-4">Manage Doctors</h3>

                    <?php
                    if (isset($_POST['add_doctor'])) {
                        $doc_img = time() . "_" . basename($_FILES['doctor_image']['name']);
                        if (move_uploaded_file($_FILES['doctor_image']['tmp_name'], "../image/" . $doc_img)) {
                            $msg = add_doctor($conn, $_POST, $doc_img);
                            echo '<div class="alert alert-success text-center">' . $msg . '</div>';
                        } else {
                            echo '<div class="alert alert-danger text-center">Failed to upload image!</div>';
                        }
                    }
                    $services = fetch_all_services($conn, 'All');
                    ?>

                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">Add New Doctor</div>
                        <div class="card-body">
                            <form method="post" action="" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Doctor Name</label>
                                        <input type="text" name="doctor_name" class="form-control" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Specialty</label>
                                        <select name="service_id" class="form-select" required>
                                            <option value="">Choose Specialty...</option>
                                            <?php
                                            if ($services['bool'] == true) {
                                                foreach ($services['alldata'] as $srv) {
                                                    echo '<option value="' . $srv['id'] . '">' . $srv['services_title'] . '</option>';
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Password</label>
                                        <input type="password" name="password" class="form-control" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Phone</label>
                                        <input type="text" name="phone" class="form-control" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Doctor Photo</label>
                                        <input type="file" name="doctor_image" class="form-control" accept="image/*" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Short Bio</label>
                                        <input type="text" name="bio" class="form-control">
                                    </div>
                                </div>
                                <button type="submit" name="add_doctor" class="btn btn-primary">Save Doctor</button>
                            </form>
                        </div>
                    </div>

                    <!-- جدول الأطباء المسجلين -->
                    <table class="table table-bordered align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Photo</th>
                                <th>Doctor Name</th>
                                <th>Specialty</th>
                                <th>Phone</th>
                                <th>Email</th>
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
                                        <td><?php echo $i++; ?></td>
                                        <td><img src="../image/<?php echo $doc['doctor_image']; ?>" width="60" height="60" class="rounded-circle" style="object-fit:cover;"></td>
                                        <td><?php echo $doc['doctor_name']; ?></td>
                                        <td><span class="badge bg-info text-dark"><?php echo $doc['services_title']; ?></span></td>
                                        <td><?php echo $doc['phone']; ?></td>
                                        <td><?php echo $doc['email']; ?></td>
                                    </tr>
                            <?php
                                }
                            } else {
                                echo '<tr><td colspan="6">No doctors added yet.</td></tr>';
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
