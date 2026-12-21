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
                    <h3 class="text-center mb-4">Clinic Detailes</h3>
                    <?php
                    $imgResponse = "";
                    $addResponse = "";
                    if (isset($_POST['submit'])) {
                        $clinic_logo = time() . "_" . $_FILES['clinic_logo']['name'];
                        $temp_logo   = $_FILES['clinic_logo']['tmp_name'];
                        if (move_uploaded_file($temp_logo, "../image/" . $clinic_logo)) {
                            $imgResponse = "Image Uploaded";
                        } else {
                            $imgResponse = "Image Not Uploaded";
                        }
                        $about_image = time() . "_" . $_FILES['about_image']['name'];
                        $temp_about  = $_FILES['about_image']['tmp_name'];
                        move_uploaded_file($temp_about, "../image/" . $about_image);
                        $addResponse = add_clinic_detailes($conn, $_POST, $clinic_logo, $about_image);
                        echo '<div class="alert alert-info">' . $addResponse . '</div>';
                    }
                    ?>
                    <form method="post" action="" enctype="multipart/form-data">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th scope="mb-3">Clinic Logo</th>
                                    <td><input type="file" name="clinic_logo" class="form-control"></td>
                                </tr>
                                <tr>
                                    <th scope="mb-3">Clinic Name</th>
                                    <td><input type="text" name="clinic_name" value="Al-Shifa Clinic" class="form-control"></td>
                                </tr>
                                <tr>
                                    <th scope="mb-3">Phone No:</th>
                                    <td><input type="tel" name="phone" value="1234568790" class="form-control"></td>
                                </tr>
                                <tr>
                                    <th scope="mb-3">Email</th>
                                    <td><input type="email" name="email" placeholder="info@email.com" class="form-control"></td>
                                </tr>
                                <tr>
                                    <th scope="mb-3">Address</th>
                                    <td>
                                        <textarea type="address" name="address" class="form-control"></textarea>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="mb-3">About Image</th>
                                    <td><input type="file" name="about_image" class="form-control"></td>
                                </tr>
                                <tr>
                                    <th scope="mb-3">About Title</th>
                                    <td><input type="text" name="about_title" class="form-control"></td>
                                </tr>
                                <tr>
                                    <th scope="mb-3">About Description</th>
                                    <td>
                                        <textarea type="text" name="about_description" class="form-control">Description</textarea>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="mb-3">
                            <button type="submit" name="submit" class="btn btn-primary form-control form-control-lg">Submit</button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include("includes/footer.php"); ?>