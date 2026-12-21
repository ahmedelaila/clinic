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
                <div class="col-lg-11">
                    <h3 class="text-center mb-4">View Sliders</h3>

                    <?php
                    if (isset($_GET['del_id'])) {
                        $del_msg = delete_slider($conn, $_GET['del_id']);
                        echo '<div class="alert alert-warning text-center">' . $del_msg . '</div>';
                    }
                    ?>


                    <table class="table table-bordered align-middle text-center">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Doctor Name</th>
                                <th>Working Hours</th>
                                <th>Description</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sliders = fetch_all_sliders($conn);
                            if ($sliders['bool'] == true) {
                                $i = 1;
                                foreach ($sliders['alldata'] as $slider) {
                            ?>
                                    <tr>
                                        <th><?php echo $i++; ?></th>
                                        <td>
                                            <img src="../image/<?php echo $slider['image']; ?>" width="120" class="rounded" alt="Slider">
                                        </td>
                                        <td><?php echo $slider['title']; ?></td>
                                        <td><?php echo $slider['doctor_name']; ?></td>
                                        <td>
                                            <?php
                                            if (!empty($slider['time_from']) && !empty($slider['time_to'])) {
                                                echo date("h:i A", strtotime($slider['time_from'])) . " - " . date("h:i A", strtotime($slider['time_to']));
                                            } else {
                                                echo "-";
                                            }
                                            ?>
                                        </td>
                                        <td><?php echo $slider['description']; ?></td>
                                        <td>
                                            <a href="view-slider.php?del_id=<?php echo $slider['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                                        </td>

                                    </tr>
                            <?php
                                }
                            } else {
                                echo '<tr><td colspan="7">No sliders found.</td></tr>';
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