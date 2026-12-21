<?php
require_once('../sql_connect.php');
require_once('../function.php');
include("includes/header.php");
/** @var mysqli $conn */
?>
<div class="container-fluid p-0">
    <div class="d-flex">
        <?php include("includes/sidebar.php"); ?>

        <div class="flex-grow-1 p-4">
            <div class="row justify-content-center mt-4">
                <div class="col-lg-8">
                    <h3 class="text-center mb-4">Add Slider</h3>

                    <?php
                    if (isset($_POST['submit'])) {
                        $slider_image = time() . "_" . $_FILES['slider_image']['name'];
                        $temp_image   = $_FILES['slider_image']['tmp_name'];

                        if (move_uploaded_file($temp_image, "../image/" . $slider_image)) {
                            $msg = add_slider($conn, $_POST, $slider_image);
                            echo '<div class="alert alert-success text-center">' . $msg . '</div>';
                        } else {
                            echo '<div class="alert alert-danger text-center">Failed to upload image!</div>';
                        }
                    }
                    ?>

                    <form method="post" action="" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Slider Image</label>
                            <input type="file" name="slider_image" class="form-control" accept="image/*" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Slider Title</label>
                            <input type="text" name="title" placeholder="Enter Slider Title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Doctor Name</label>
                            <input type="text" name="doctor_name" placeholder="Enter Doctor Name" class="form-control" required>
                        </div>

                        <!-- التوقيت من وإلى فقط -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">From</label>
                                <input type="time" name="time_from" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">To</label>
                                <input type="time" name="time_to" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Slider Description</label>
                            <textarea name="description" placeholder="Enter Description" class="form-control" rows="3" required></textarea>
                        </div>
                        <button type="submit" name="submit" class="btn btn-primary form-control form-control-lg">Add Slider</button>
                    </form>

                </div>

            </div>
        </div>
    </div>
</div>
</div>
<?php include("includes/footer.php"); ?>