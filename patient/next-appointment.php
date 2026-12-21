<?php include("includes/header.php"); ?>

<div class="container-fluid p-0">
    <div class="d-flex">

        <!-- القائمة الجانبية -->
        <?php include("includes/sidebar.php"); ?>

        <!-- محتوى الصفحة الرئيسي -->
        <div class="flex-grow-1 p-4">
            <div class="row justify-content-center mt-4">
              <div class="col-lg-8">

                    <h3 class="text-center mb-4">Next Appointments</h3>

                    <div class="card">
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Appointment Date</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th scope="row">1</th>
                                        <td>06-12-2024</td>
                                        <td><span class="badge text-bg-success">Success</span></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">1</th>
                                        <td>06-12-2024</td>
                                        <td><span class="badge text-bg-danger">fail</span></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">1</th>
                                        <td>06-12-2024</td>
                                        <td><span class="badge text-bg-warning">waiting</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

<?php include("includes/footer.php"); ?>