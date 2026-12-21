<?php
require_once(__DIR__ . '/../sql_connect.php');
require_once(__DIR__ . '/../function.php');
/** @var mysqli $conn */

// جلب بيانات العيادة (الاسم والشعار) تلقائياً
$header_clinic_res = fetch_clinic_details($conn);
$header_clinic     = ($header_clinic_res['bool'] == true) ? $header_clinic_res['data'] : [];
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo !empty($header_clinic['clinic_name']) ? $header_clinic['clinic_name'] : 'CLINIC'; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
  <link rel="stylesheet" href="css/style.css">
</head>

<body>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <?php if (!empty($header_clinic['clinic_logo'])) { ?>
        <img src="image/<?php echo $header_clinic['clinic_logo']; ?>" alt="Logo" width="45" height="45" class="me-2 rounded-circle" style="object-fit: cover;">
      <?php } ?>
      <h2 class="mb-0"><?php echo !empty($header_clinic['clinic_name']) ? $header_clinic['clinic_name'] : 'Clinic'; ?></h2>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item">
          <a class="nav-link active" href="index.php#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php#about">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php#Services">Services</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php#appointment">Appointment</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php#contact">Contact</a>
        </li>
      </ul>
      <a href="login.php" class="btn btn-primary">Login</a>
    </div>
  </div>
</nav>
