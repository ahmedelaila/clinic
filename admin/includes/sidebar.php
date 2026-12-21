<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/style.css?v=2">
</head>

<div class="sidebar p-3 vh-100">
    <ul class="nav flex-column gap-2">
        <!-- Dashboard -->
        <li class="nav-item">
            <a class="nav-link active text-dark d-flex align-items-center gap-2 px-2" aria-current="page" href="index.php">
                <img src="../image/gauge-fill.png" alt="" width="20">
                <h5 class="mb-0 fw-semibold">Dashboard</h5>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-dark d-flex align-items-center gap-2 px-2" href="clinic-details.php">
                <img src="../image/list-fill.png" alt="" width="18">
                <span>Clinic Details</span>
            </a>
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-dark d-flex align-items-center gap-2 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="../image/sliders-fill.png" alt="" width="18">
                <span>Clinic Slider</span>
            </a>
            <ul class="dropdown-menu">
                <li class="nav-item">
                    <a class="nav-link text-dark d-flex align-items-center gap-2 px-2" href="add-slider.php">
                        <img src="../image/bsliders-fill.png" alt="" width="18">
                        <span>Add Slider</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark d-flex align-items-center gap-2 px-2" href="view-slider.php">
                        <img src="../image/bsliders-fill.png" alt="" width="18">
                        <span>View Slider</span>
                    </a>
                </li>
            </ul>
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-dark d-flex align-items-center gap-2 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="../image/sliders-fill.png" alt="" width="18">
                <span>Clinic Services</span>
            </a>
            <ul class="dropdown-menu">
                <li class="nav-item">
                    <a class="nav-link text-dark d-flex align-items-center gap-2 px-2" href="add-services.php">
                        <img src="../image/bsliders-fill.png" alt="" width="18">
                        <span>Add Services</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark d-flex align-items-center gap-2 px-2" href="view-services.php">
                        <img src="../image/bsliders-fill.png" alt="" width="18">
                        <span>View Services</span>
                    </a>
                </li>
            </ul>
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-dark d-flex align-items-center gap-2 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="../image/sliders-fill.png" alt="" width="18">
                <span>Doctor Setting</span>
            </a>
            <ul class="dropdown-menu">
                <li class="nav-item">
                    <a class="nav-link text-dark" href="manage-doctors.php">
                        <img src="../image/gear.png" alt="" width="16">
                        <span>Manage Doctors</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="doctor-schedules.php">
                        <img src="../image/calendar-blank.png" alt="" width="16">
                        <span>Doctor Schedules</span></a>
                </li>


            </ul>
        </li>
    </ul>
    <a href="../logout.php" class="btn btn-danger mt-3 d-inline-flex align-items-center gap-2">
        <img src="../image/sign-out-fill.png" alt="" width="18">
        <span>Logout</span>
    </a>
</div>