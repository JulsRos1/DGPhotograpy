<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

$toastMessage = "";
$toastType = ""; // success or danger

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $mobnum = $_POST['mobnum'];
    $email = $_POST['email'];
    $msg = $_POST['message'];

    $sql = "INSERT INTO tbluser(Name, MobileNumber, Email, Message) VALUES(:name, :mobnum, :email, :msg)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':name', $name, PDO::PARAM_STR);
    $query->bindParam(':mobnum', $mobnum, PDO::PARAM_STR);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':msg', $msg, PDO::PARAM_STR);
    $query->execute();

    $LastInsertId = $dbh->lastInsertId();
    if ($LastInsertId > 0) {
        $toastMessage = "✅ Your message has been sent. We will contact you soon.";
        $toastType = "success";
    } else {
        $toastMessage = "❌ Something went wrong. Please try again.";
        $toastType = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Contact Me</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="author" content="Jenn Julian Ros">
  <link rel="icon" href="img/logo.png">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Custom CSS -->
  <link rel="stylesheet" href="css/styles.css">

  <style>
    body {
      background-color: #f8f9fa;
    }
    .contact-section {
      padding: 60px 20px;
    }
    .contact-card {
      background: #fff;
      border-radius: 1rem;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      padding: 30px;
      max-width: 700px;
      margin: auto;
    }
    .form-label {
      font-weight: 600;
    }
    .btn-primary {
      background: #4e73df;
      border: none;
    }
    .btn-primary:hover {
      background: #2e59d9;
    }
    .toast-container {
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 2000;
    }
  </style>
</head>
<body id="body">
  <div class="container-fluid p-0">
      <?php include 'includes/navbar.php'; ?>

    <!-- Header -->
    <header class="main-banner-contact">
      <div class="overl"></div>
      <div class="title">
        <h1>Contact Us</h1>
      </div>
    </header>

    <!-- Contact Section -->
    <section class="contact-section">
      <div class="row justify-content-center">  
        <div class="col-lg-8">
          <div class="contact-card">
            <h3 class="text-center mb-4">We’d love to hear from you!</h3>
            <form method="POST">
              <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" class="form-control" name="name" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" class="form-control" name="email" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Mobile Number</label>
                <input type="text" class="form-control" name="mobnum" maxlength="11" pattern="[0-9]+" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Message</label>
                <textarea class="form-control" name="message" rows="4" required></textarea>
              </div>
              <div class="text-center">
                <button type="submit" name="submit" class="btn btn-primary px-5">Send Message</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Contact Info -->
       <h3 class="text-center mt-5">Or Contact: </h3>
      <div class="text-center mt-2 d-flex justify-content-center align-items-center gap-5">
        <p><strong>Email:</strong> bokoyhari@gmail.com</p>
        <p><strong>Phone:</strong> +912 922 6929</p>
        <p><strong>Address:</strong> Los Banos, Laguna</p>
      </div>

      <!-- Map -->
      <div class="mt-4 text-center">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d61898.914636213296!2d121.17797485465496!3d14.154774150200787!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33bd6729cb3dbf77%3A0x80ef3fa25a96f766!2sLos%20Ba%C3%B1os%2C%20Laguna!5e0!3m2!1sen!2sph!4v1682964231781!5m2!1sen!2sph" width="100%" height="400" style="border:0; border-radius: 1rem;" allowfullscreen loading="lazy"></iframe>
      </div>
    </section>

      <?php include 'includes/footer.php'?>
  </div>

  <!-- Toast -->
  <div class="toast-container">
    <?php if ($toastMessage): ?>
    <div class="toast align-items-center text-bg-<?= $toastType ?> border-0 show" role="alert">
      <div class="d-flex">
        <div class="toast-body">
          <?= $toastMessage ?>
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>
    </div>
    <?php endif; ?>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/jquery.min.js"></script>
  <script src="js/app.js"></script>
</body>
</html>
