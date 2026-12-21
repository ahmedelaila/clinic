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

        <!-- Total Patients -->
        <li class="nav-item">
            <a class="nav-link text-dark d-flex align-items-center gap-2 px-2" href="total-patient.php">
                <img src="../image/wheelchair-fill.png" alt="" width="18">
                <span>Total Patients</span>
            </a>
        </li>

        <!--  Appointments -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-dark d-flex align-items-center gap-2 px-2" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="../image/calendar-check-fill.png" alt="" width="18">
                <span>Appointments</span>
            </a>
            <ul class="dropdown-menu shadow-sm border-light">
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="total-appointment.php">
                        <img src="../image/dark-calendar-fill.png" alt="" width="16">
                        <span>Total Appointments</span>
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="patient-total-appointment.php">
                        <img src="../image/dark-calendar-fill.png" alt="" width="16">
                        <span>Patient Total Appointments</span>
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="add-appointment.php">
                        <img src="../image/calendar-dots-fill.png" alt="" width="16">
                        <span>Add Appointments</span>
                    </a>
                </li>
            </ul>
        </li>
    </ul>

    <a href="../logout.php" class="btn btn-danger mt-3 d-inline-flex align-items-center gap-2">
        <img src="../image/sign-out-fill.png" alt="" width="18">
        <span>Logout</span>
    </a>
</div>