<?php include("includes/header.php"); ?>

<div class="container-fluid p-0">
    <div class="d-flex">

        <!-- القائمة الجانبية -->
        <?php include("includes/sidebar.php"); ?>

        <!-- محتوى الصفحة الرئيسي -->
        <div class="flex-grow-1 p-4">
            <div class="row justify-content-center mt-4">
                <div class="col-lg-8">

                    <h3 class="text-center mb-4">Profile Management</h3>

                    <form action="" method="POST">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th scope="row">Full Name</th>
                                    <td><input type="text" name="full_name" class="form-control"></td>
                                </tr>
                                <tr>
                                    <th scope="row">Age</th>
                                    <td><input type="number" name="age" class="form-control"></td>
                                </tr>
                                <tr>
                                    <th scope="row">Phone Number</th>
                                    <td><input type="tel" name="phone" class="form-control"></td>
                                </tr>
                                <tr>
                                    <th scope="row">Email</th>
                                    <td><input type="email" name="email" class="form-control"></td>
                                </tr>
                                <tr>
                                    <th scope="row">Gender</th>
                                    <td><select class="form-select" aria-label="Default select example">
                                            <option selected>select</option>
                                            <option value="1">male</option>
                                            <option value="2">female</option>
                                        </select>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                        <button type="submit" name="update_profile" class="btn btn-primary w-100">
                            Submit
                        </button>
                    </form>

                </div>
            </div>
        </div>

    </div>
</div>

<?php include("includes/footer.php"); ?>