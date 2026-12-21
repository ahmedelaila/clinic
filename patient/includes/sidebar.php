<div class="sidebar p-3">
    <ul class="nav flex-column gap-2">
        <li class="nav-item">
            <a class="nav-link active text-dark d-flex align-items-center gap-2" aria-current="page" href="index.php">
                <img src="../image/gauge-fill.png" alt="" width="20">
                <h5 class="mb-0">Dashboard</h5>
            </a>
        </li>

        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-dark d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="../image/calendar-fill.png" alt="" width="18">
                <span>Appointments</span>
            </a>
            <ul class="dropdown-menu shadow-sm border-light">
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="total-appointment.php">
                        <img src="../image/dark-calendar-check-fill.png" alt="" width="16">
                        <span>Total Appointments</span>
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="next-appointment.php">
                        <img src="../image/dark-calendar-fill.png" alt="" width="16">
                        <span>Upcoming Appointments</span>
                    </a>
                </li>
            </ul>
        </li>

        <li class="nav-item">
            <a class="nav-link text-dark d-flex align-items-center gap-2" href="patientprofile.php">
                <img src="../image/user-fill.png" alt="" width="20">
                <h5 class="mb-0">Profile</h5>
            </a>
        </li>
    </ul>

    <a href="../doctor/logout.php" class="btn btn-danger mt-3 d-inline-flex align-items-center gap-2">
        <img src="../image/sign-out-fill.png" alt="" width="18">
        <span>Logout</span>
    </a>
</div>