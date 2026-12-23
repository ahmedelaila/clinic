<?php
session_start();
require_once('sql_connect.php');
require_once('function.php');
include('include/header.php');
/** @var mysqli $conn */
?>
<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">Patient Register</h4>
                </div>
                <div class="card-body p-4">

                    <?php
                    if (isset($_POST['register'])) {
                        $res = register_patient($conn, $_POST);
                        $alert = $res['bool'] ? 'alert-success' : 'alert-danger';
                        echo '<div class="alert ' . $alert . ' text-center">' . $res['msg'] . '</div>';
                    }
                    ?>

                    <form method="post" action="">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone (Digits Only)</label>
                                <input type="tel" name="phone" pattern="[0-9]+" title="أرقام فقط" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Age</label>
                                <input type="number" name="age" min="1" max="120" class="form-control" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Gender</label>
                                <select name="gender" class="form-select" required>
                                    <option value="">Choose...</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password (Min 8 characters)</label>
                            <input type="password" name="password" minlength="8" class="form-control" required>
                        </div>
                        <button type="submit" name="register" class="btn btn-primary w-100 btn-lg">Create</button>
                    </form>

                    <div class="text-center mt-3">
                        Have an Account? <a href="login.php">Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include('include/footer.php'); ?>
