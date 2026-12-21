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
                <div class="col-lg-10">
                    <h3 class="text-center mb-4">View Services</h3>

                    <?php
                    // 1. استقبال طلب التعديل (Update)
                    if (isset($_POST['update_service'])) {
                        $new_img = "";
                        if (!empty($_FILES['services_image']['name'])) {
                            $new_img = time() . "_" . basename($_FILES['services_image']['name']);
                            move_uploaded_file($_FILES['services_image']['tmp_name'], "../image/" . $new_img);
                        }
                        $upd_msg = update_service($conn, $_POST, $new_img);
                        echo '<div class="alert alert-success text-center">' . $upd_msg . '</div>';
                    }

                    // 2. استقبال طلب الحذف (Delete)
                    if (isset($_GET['del_id'])) {
                        $del_msg = delete_service($conn, $_GET['del_id']);
                        echo '<div class="alert alert-warning text-center">' . $del_msg . '</div>';
                    }

                    // 3. استقبال خيار الفرز حسب اسم العيادة
                    $filter = isset($_GET['filter']) ? $_GET['filter'] : 'All';
                    $service_titles = fetch_service_titles($conn);
                    ?>

                    <!-- قائمة الفرز فوق الجدول حسب اسم العيادة -->
                    <div class="row">
                        <div class="col-lg-5 p-2">
                            <form method="get" action="">
                                <div class="d-flex flex-row mb-3">
                                    <div class="p-2 flex-grow-1">
                                        <select name="filter" class="form-select">
                                            <option value="All" <?php if ($filter == 'All') echo 'selected'; ?>>All Clinics</option>
                                            <?php foreach ($service_titles as $item) { ?>
                                                <option value="<?php echo $item['services_title']; ?>" <?php if ($filter == $item['services_title']) echo 'selected'; ?>>
                                                    <?php echo $item['services_title']; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="p-2">
                                        <button type="submit" class="btn btn-primary">Apply</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Services Image</th>
                                <th scope="col">Services Title</th>
                                <th scope="col">Services Description</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $services = fetch_all_services($conn, $filter);
                            if ($services['bool'] == true) {
                                $i = 1;
                                foreach ($services['alldata'] as $service) {
                            ?>
                                    <tr>
                                        <th scope="row"><?php echo $i++; ?></th>
                                        <td>
                                            <img src="../image/<?php echo $service['services_image']; ?>" alt="" width="100" class="rounded">
                                        </td>
                                        <td><?php echo $service['services_title']; ?></td>
                                        <td><?php echo $service['services_description']; ?></td>
                                        <td>
                                            <!-- زر التعديل مرتبط برقم الخدمة -->
                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $service['id']; ?>">
                                                <img src="../image/pencil-simple.png" alt="">
                                            </button>
                                            <!-- زر الحذف مع رسالة تأكيد -->
                                            <a href="view-services.php?del_id=<?php echo $service['id']; ?>" class="btn btn-danger px-3" onclick="return confirm('Are you sure you want to delete this service?');">
                                                <img src="../image/trash-fill.png" alt="" width="20">
                                            </a>
                                        </td>
                                    </tr>
                            <?php
                                }
                            } else {
                                echo '<tr><td colspan="5" class="text-center">No services found.</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>

                    <!-- نوافذ التعديل (Modals) خارج الجدول لتعمل لكل خدمة على حدة -->
                    <?php
                    if ($services['bool'] == true) {
                        foreach ($services['alldata'] as $service) {
                    ?>
                            <div class="modal fade" id="editModal<?php echo $service['id']; ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5">Edit Service (#<?php echo $service['id']; ?>)</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="post" action="" enctype="multipart/form-data">
                                                <input type="hidden" name="service_id" value="<?php echo $service['id']; ?>">
                                                <table class="table table-bordered">
                                                    <tbody>
                                                        <tr>
                                                            <th>Service Image</th>
                                                            <td>
                                                                <img src="../image/<?php echo $service['services_image']; ?>" width="80" class="mb-2 rounded d-block">
                                                                <input type="file" name="services_image" class="form-control" accept="image/*">
                                                                <small class="text-muted">اتركه فارغاً للإبقاء على الصورة الحالية</small>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Service Title</th>
                                                            <td><input type="text" name="services_title" value="<?php echo $service['services_title']; ?>" class="form-control" required></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Service Description</th>
                                                            <td><textarea name="services_description" class="form-control" rows="3" required><?php echo $service['services_description']; ?></textarea></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <div class="mb-3">
                                                    <button type="submit" name="update_service" class="btn btn-primary form-control form-control-lg">Update Service</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    <?php
                        }
                    }
                    ?>

                </div>
            </div>
        </div>
    </div>
</div>
<?php include("includes/footer.php"); ?>