<?php
require_once('sql_connect.php');
require_once('function.php');
include('include/header.php');
/** @var mysqli $conn */

$clinic_res = fetch_clinic_details($conn);
$clinic     = ($clinic_res['bool'] == true) ? $clinic_res['data'] : [];
$sliders     = fetch_all_sliders($conn);
$services    = fetch_all_services($conn, 'All');
?>
<!-- landing section -->
<section>
  <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      <?php
      if ($sliders['bool'] == true) {
        $active = true;
        foreach ($sliders['alldata'] as $slide) {
      ?>
          <div class="carousel-item <?php echo $active ? 'active' : ''; ?>">
            <img src="image/<?php echo $slide['image']; ?>" height="500" class="d-block w-100" style="object-fit: cover;" alt="<?php echo $slide['title']; ?>">
            <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
              <h3><?php echo $slide['title']; ?></h3>
              <p class="mb-1"><?php echo $slide['description']; ?></p>
              <?php if (!empty($slide['doctor_name'])) { ?>
                <small>
                  <strong>Dr. <?php echo $slide['doctor_name']; ?></strong>
                  <?php if (!empty($slide['time_from']) && !empty($slide['time_to'])) { ?>
                    | <?php echo date("h:i A", strtotime($slide['time_from'])) . " - " . date("h:i A", strtotime($slide['time_to'])); ?>
                  <?php } ?>
                </small>
              <?php } ?>
            </div>
          </div>
        <?php
          $active = false;
        }
      } else {
        ?>
        <div class="carousel-item active">
          <img src="image/1.jpg" height="500" class="d-block w-100" alt="...">
        </div>
      <?php } ?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
</section>
<!-- about section -->
<section id="about" class="mt-5">
  <div>
    <center>
      <h1>About US</h1>
    </center>
  </div>
  <div class="container mt-5">
    <div class="container px-4 text-center">
      <div class="row gx-5">
        <div class="col">
          <div class="p-3"><img src="image/<?php echo !empty($clinic['about_image']) ? $clinic['about_image'] : '2.jpg'; ?>" width="360" height="240" alt=""></div>
        </div>
        <div class="col">
          <div class="p-3">
            <h3><?php echo !empty($clinic['about_title']) ? $clinic['about_title'] : 'About clinic'; ?></h3>
            <p><?php echo !empty($clinic['description']) ? $clinic['description'] : 'Lorem ipsum dolor, sit amet consectetur adipisicing elit. Corrupti qui odio pariatur quasi ea illum dignissimos maxime, velit, facere enim veniam accusantium doloremque quaerat aliquid hic autem similique aliquam quisquam.'; ?></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Services -->
<section id="Services" class="Services">
  <div class="p-5">
    <center>
      <h1>Our Services</h1>
    </center>
  </div>
  <div class="container mt-5">
    <div class="row">
      <?php
      if ($services['bool'] == true) {
        foreach ($services['alldata'] as $srv) {
      ?>
          <div class="col-lg-3">
            <div class="card mb-3">
              <div class="card-body" id="hover">
                <h5 class="card-title">
                  <center><img src="image/<?php echo $srv['services_image']; ?>" width="50" height="50" alt=""></center>
                  <center><?php echo $srv['services_title']; ?></center>
                </h5>
                <p class="card-text"><?php echo $srv['services_description']; ?></p>
              </div>
            </div>
          </div>
      <?php
        }
      }
      ?>
    </div>
  </div>
</section>
<!-- appointment -->
<section id="appointment">
  <div class="container mt-5">
    <div class="row align-items-center">
      <div class="col-lg-5 text-center">
        <img src="image/2.jpg" width="380" height="420" class="rounded shadow" alt="">
      </div>
      <div class="col-lg-7">
        <div class="p-4">
          <div class="card shadow-sm">
            <div class="card-header bg-primary text-white text-center">
              <h3 class="mb-0">Booking an Appointment</h3>
            </div>
            <div class="card-body">

              <?php
              if (isset($_POST['confirm_booking'])) {
                  $book_res = book_smart_appointment($conn, $_POST);
                  $alert_type = $book_res['bool'] ? 'alert-success' : 'alert-danger';
                  echo '<div class="alert ' . $alert_type . ' text-center">' . $book_res['msg'] . '</div>';
              }
              $all_doctors   = fetch_all_doctors($conn);
              $selected_doc  = isset($_POST['doctor_id']) ? (int)$_POST['doctor_id'] : 0;
              $selected_date = isset($_POST['appointment_date']) ? $_POST['appointment_date'] : '';
              ?>

              <form method="post" action="#appointment">
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">1. Choose Doctor</label>
                    <select name="doctor_id" class="form-select" required>
                      <option value="">Select Doctor...</option>
                      <?php
                      if ($all_doctors['bool'] == true) {
                        foreach ($all_doctors['alldata'] as $doc) {
                          $sel = ($selected_doc == $doc['id']) ? 'selected' : '';
                          echo '<option value="' . $doc['id'] . '" ' . $sel . '>Dr. ' . $doc['doctor_name'] . ' (' . $doc['services_title'] . ')</option>';
                        }
                      }
                      ?>
                    </select>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">2. Choose Date</label>
                    <input type="date" name="appointment_date" value="<?php echo $selected_date; ?>" min="<?php echo date('Y-m-d'); ?>" class="form-control" required>
                  </div>
                </div>
                <button type="submit" name="check_slots" class="btn btn-outline-primary w-100 mb-3">
                  Show Available Times
                </button>
              </form>

              <?php
              if (isset($_POST['check_slots']) && $selected_doc > 0 && !empty($selected_date)) {
                  $slots_res = get_available_slots($conn, $selected_doc, $selected_date);

                  if ($slots_res['status'] == true) {
              ?>
                    <hr>
                    <form method="post" action="#appointment">
                      <input type="hidden" name="doctor_id" value="<?php echo $selected_doc; ?>">
                      <input type="hidden" name="appointment_date" value="<?php echo $selected_date; ?>">

                      <div class="mb-3">
                        <label class="form-label fw-bold text-success">3. Select Available Time: </label>
                        <div class="d-flex flex-wrap gap-2">
                          <?php foreach ($slots_res['slots'] as $idx => $slot) { ?>
                            <input type="radio" class="btn-check" name="appointment_time" id="slot_<?php echo $idx; ?>" value="<?php echo $slot['time_24']; ?>" required>
                            <label class="btn btn-outline-success btn-sm" for="slot_<?php echo $idx; ?>"><?php echo $slot['time_12']; ?></label>
                          <?php } ?>
                        </div>
                      </div>

                      <div class="row">
                        <div class="col-md-6 mb-3">
                          <label class="form-label">Full Name</label>
                          <input type="text" name="full_name" value="ahmed" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                          <label class="form-label">Phone</label>
                          <input type="number" name="phone" value="120" class="form-control" required>
                        </div>
                      </div>

                      <div class="row">
                        <div class="col-md-6 mb-3">
                          <label class="form-label">Age</label>
                          <input type="number" name="age" value="25" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                          <label class="form-label">Gender</label>
                          <select name="gender" class="form-select" required>
                            <option value="">Choose...</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                          </select>
                        </div>
                      </div>

                      <div class="mb-3">
                        <label class="form-label">Your Problem</label>
                        <textarea name="description" class="form-control" rows="2" required>heart</textarea>
                      </div>

                      <button type="submit" name="confirm_booking" class="btn btn-primary w-100 btn-lg">Confirm Booking</button>
                    </form>
              <?php
                  } else {
                      echo '<div class="alert alert-warning text-center mt-2">' . $slots_res['message'] . '</div>';
                  }
              }
              ?>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- Contact -->
<section id="contact" class="contact mt-5">
  <div class="container p-5">
    <div>
      <center>
        <h1>Contact</h1>
      </center>
    </div>
    <div class="row">
      <div class="col-lg-5">
        <div class="card">
          <div class="card-body" id="hover">
            <h5 class="card-title">Contact details</h5>
            <p class="card-text">Phone No: <?php echo !empty($clinic['phone']) ? $clinic['phone'] : '123456789'; ?></p>
            <p class="card-text">Email: <?php echo !empty($clinic['email']) ? $clinic['email'] : 'clinic@email.com'; ?></p>
            <p class="card-text">Address: <?php echo !empty($clinic['address']) ? $clinic['address'] : 'Gaza-Palestine'; ?></p>
          </div>
        </div>
      </div>
      <div class="col-lg-7">
        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d788.6288198015429!2d34.443756063950374!3d31.523535748268547!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e1!3m2!1sar!2s!4v1797667480002!5m2!1sar!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
      </div>
    </div>
  </div>
</section>
<?php include('include/footer.php'); ?>