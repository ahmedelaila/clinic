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

                    <h3 class="text-center mb-4">Add Services</h3>

                    <?php
                    if (isset($_POST['submit'])) {
                        $service_image = time() . "_" . basename($_FILES['services_image']['name']);
                        $temp_image    = $_FILES['services_image']['tmp_name'];

                        if (move_uploaded_file($temp_image, "../image/" . $service_image)) {
                            $msg = add_service($conn, $_POST, $service_image);
                            echo '<div class="alert alert-success text-center">' . $msg . '</div>';
                        } else {
                            echo '<div class="alert alert-danger text-center">Failed to upload image!</div>';
                        }
                    }
                    ?>

                    <form method="post" action="" enctype="multipart/form-data">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th>Service Image</th>
                                    <td><input type="file" name="services_image" class="form-control" accept="image/*" required></td>
                                </tr>
                                <tr>
                                    <th>Service Title</th>
                                    <td><input type="text" name="services_title" placeholder="e.g. Eye Care, Dental Care" class="form-control" required></td>
                                </tr>
                                <tr>
                                    <th>Service Description</th>
                                    <td><textarea name="services_description" class="form-control" rows="3" required>Service Description</textarea></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="mb-3">
                            <button type="submit" name="submit" class="btn btn-primary form-control form-control-lg">Submit</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
<?php include("includes/footer.php"); ?>
