<head>
    <title>Patient Dashboard</title>
</head>
<?php include("includes/header.php"); ?>

<div class="container-fluid p-0">
    <div class="d-flex">

        <!-- القائمة الجانبية -->
        <?php include("includes/sidebar.php"); ?>

        <!-- محتوى الصفحة الرئيسي -->
        <div class="flex-grow-1 p-4">
            <div class="row justify-content-center mt-4">
                <div class="col-lg-8">

                    <h3 class="text-center mb-4">Today Appointments</h3>


                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                               <th scope="col">Patient Name</th>
                                <th scope="col">Age</th>
                                <th scope="col">Phone</th>
                                <th scope="col">Appointment Date</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action(view/delete)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">1</th>
                                <td>Ahmed</td>
                                <td>22</td>
                                <td>123456</td>
                                <td>06-12-2024</td>
                                <td><span class="badge text-bg-success">success</span></td>
                                <td>
                                    <a href="#" class="btn btn-info"><img src="../image/check-fill.png" alt=""></a>
                                    <a href="#" class="btn btn-danger"><img src="../image/x-fill.png" alt=""></a>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">1</th>
                                <td>Ahmed</td>
                                <td>22</td>
                                <td>123456</td>
                                <td>06-12-2024</td>
                                <td><span class="badge text-bg-success">success</span></td>
                                <td>
                                    <a href="#" class="btn btn-info"><img src="../image/check-fill.png" alt=""></a>
                                    <a href="#" class="btn btn-danger"><img src="../image/x-fill.png" alt=""></a>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">1</th>
                                <td>Ahmed</td>
                                <td>22</td>
                                <td>123456</td>
                                <td>06-12-2024</td>
                                <td><span class="badge text-bg-success">success</span></td>
                                <td>
                                    <a href="#" class="btn btn-info"><img src="../image/check-fill.png" alt=""></a>
                                    <a href="#" class="btn btn-danger"><img src="../image/x-fill.png" alt=""></a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include("includes/footer.php"); ?>