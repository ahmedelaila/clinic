<?php
session_start();
require_once('sql_connect.php');
require_once('function.php');

$error_msg = "";

if (isset($_POST['login'])) {
    $login_res = unified_login($conn, $_POST['login_id'], $_POST['password']);
    if ($login_res['bool'] == true) {
        header("Location: " . $login_res['redirect']);
        exit();
    } else {
        $error_msg = $login_res['msg'];
    }
}

include('include/header.php');
?>
<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">Login</h4>
                </div>
                <div class="card-body p-4">

                    <?php if (!empty($error_msg)) { ?>
                        <div class="alert alert-danger text-center"><?php echo $error_msg; ?></div>
                    <?php } ?>

                    <form method="post" action="">
                        <div class="mb-3">
                            <label class="form-label">User name</label>
                            <input type="text" name="login_id" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-primary w-100 btn-lg">submit</button>
                    </form>

                    <div class="text-center mt-3">
                        New Pateint? <a href="regester.php">SignUP</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include('include/footer.php'); ?>
