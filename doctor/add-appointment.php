<?php 
require_once('../sql_connect.php');
require_once('../function.php');
include("includes/header.php"); 

/** @var mysqli $conn */
?>

<div class="container-fluid p-0">
  <div class="d-flex">
    <?php include("includes/sidebar.php"); ?>
    <div class="flex-grow-1 p-4">
      <div class="row justify-content-center mt-4">
        <div class="col-lg-8">
          <h3 class="text-center mb-4">Add Appointments</h3>
          
          <?php
          if (isset($_POST['submit'])) {
              $addres = add_appointment($conn, $_POST);
              if ($addres == 'data inserted') {
                  echo '<div class="alert alert-success">Data inserted successfully!</div>';
              } else {
                  echo '<div class="alert alert-danger">' . $addres . '</div>';
              }
          }
          ?>

          <form method="POST" action="">
            <div class="mb-3">
              <input type="text" value="ahmed" placeholder="Full Name" class="form-control" name="full_name" required>
            </div>
            <div class="mb-3">
              <input type="number" value="24" placeholder="Age" class="form-control" name="age" required>
            </div>
            <div class="mb-3">
              <input type="tel" value="123456789" placeholder="Phone" class="form-control" name="phone" required>
            </div>
            <div class="mb-3">
              <input type="email" value="ahmed@gmail.com" placeholder="Email" class="form-control" name="email">
            </div>
            <div class="mb-3">
              <select class="form-select" value = "male" name="gender" required>
                <option value="" selected disabled>Gender</option>
                <option value="male">male</option>
                <option value="female">female</option>
              </select>
            </div>
            <div class="mb-3">
              <input type="date" value="10/12/2025" name="date" class="form-control" required>
            </div>
            <div class="mb-3">
              <textarea class="form-control" placeholder="description" name="description" rows="3"></textarea>
            </div>
            <div class="mb-3">
              <button type="submit" name="submit" class="btn btn-primary form-control form-control-lg">Booking Appointment</button>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

<?php include("includes/footer.php"); ?>
