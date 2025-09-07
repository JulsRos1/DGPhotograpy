<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

// ✅ Capture service & date
$bid = isset($_GET['bookid']) ? $_GET['bookid'] : '';
$date = isset($_GET['date']) ? $_GET['date'] : '';

$toastMessage = "";
$toastType = ""; // success or error

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $mobnum = $_POST['mobnum'];
    $email = $_POST['email'];
    $edate = $_POST['edate']; 
    $est = $_POST['est'];
    $vaddress = $_POST['vaddress'];
    $addinfo = $_POST['addinfo'];
    $bookingid = mt_rand(100000000, 999999999);

    $sql = "INSERT INTO tblbooking(BookingID, ServiceID, Name, MobileNumber, Email, EventDate, EventStartingtime, VenueAddress, AdditionalInformation) 
            VALUES(:bookingid, :bid, :name, :mobnum, :email, :edate, :est, :vaddress, :addinfo)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':bookingid', $bookingid, PDO::PARAM_STR);
    $query->bindParam(':bid', $bid, PDO::PARAM_STR);
    $query->bindParam(':name', $name, PDO::PARAM_STR);
    $query->bindParam(':mobnum', $mobnum, PDO::PARAM_STR);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':edate', $edate, PDO::PARAM_STR);
    $query->bindParam(':est', $est, PDO::PARAM_STR);
    $query->bindParam(':vaddress', $vaddress, PDO::PARAM_STR);
    $query->bindParam(':addinfo', $addinfo, PDO::PARAM_STR);

    $query->execute();
    $LastInsertId = $dbh->lastInsertId();
    if ($LastInsertId > 0) {
        $toastMessage = "✅ Your booking request has been sent! We will contact you for further details.";
        $toastType = "success";
    } else {
        $toastMessage = "❌ Something went wrong. Please try again.";
        $toastType = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>DGPhotography | Book Services</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    html, body {
      height: 100%;
    }
    body {
      display: flex;
      flex-direction: column;
      background: #f8f9fa;
    }
    main {
      flex-grow: 0; /* prevent stretching */
    }
    footer {
      margin-top: auto; /* pushes footer down only if page is short */
    }
    .booking-card {
      max-width: 700px;
      width: 100%;
      padding: 30px;
      background: #fff;
      border-radius: 1rem;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      margin: 30px auto;
    }
    .form-label {
      font-weight: 600;
    }
    .btn-primary {
      background: #4e73df;
      border: none;
      transition: background 0.3s;
    }
    .btn-primary:hover {
      background: #2e59d9;
    }
    /* ✅ Toast container position */
    #toast-container {
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 1100;
    }
  </style>
</head>
<body>

<?php include_once('includes/header.php'); ?>

<main>
  <div class="container">
    <!-- ✅ Breadcrumb -->
    <nav aria-label="breadcrumb" class="mt-4">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item"><a href="services.php?date=<?php echo urlencode($date); ?>">Services</a></li>
        <li class="breadcrumb-item active" aria-current="page">Book Services</li>
      </ol>
    </nav>

    <!-- ✅ Booking Card -->
    <div class="booking-card">
      <h3 class="mb-4 text-center">Book Your Event</h3>
      <form method="post">
        
        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" class="form-control" name="name" required>
        </div>
        
        <div class="mb-3">
          <label class="form-label">Mobile Number</label>
          <input type="text" class="form-control" name="mobnum" required maxlength="11" pattern="[0-9]+">
        </div>
        
        <div class="mb-3">
          <label class="form-label">Email Address</label>
          <input type="email" class="form-control" name="email" required>
        </div>
        
        <div class="mb-3">
          <label class="form-label">Event Date</label>
          <input type="date" class="form-control" name="edate" value="<?php echo htmlentities($date); ?>" readonly required>
        </div>
        
        <div class="mb-3">
          <label class="form-label">Event Starting Time</label>
          <select class="form-select" name="est" required>
            <option value="">Select Time</option>
            <option value="7 a.m">7 AM</option>
            <option value="8 a.m">8 AM</option>
            <option value="9 a.m">9 AM</option>
            <option value="10 a.m">10 AM</option>
            <option value="11 a.m">11 AM</option>
            <option value="12 p.m">12 PM</option>
            <option value="1 p.m">1 PM</option>
            <option value="2 p.m">2 PM</option>
            <option value="3 p.m">3 PM</option>
            <option value="4 p.m">4 PM</option>
            <option value="5 p.m">5 PM</option>
            <option value="6 p.m">6 PM</option>
          </select>
        </div>
        
        <div class="mb-3">
          <label class="form-label">Venue Address</label>
          <textarea class="form-control" name="vaddress" rows="3" required></textarea>
        </div>
        
        <div class="mb-3">
          <label class="form-label">Additional Information</label>
          <textarea class="form-control" name="addinfo" rows="3"></textarea>
        </div>
        
        <div class="text-center">
          <button type="submit" name="submit" class="btn btn-primary px-5">Book Now</button>
        </div>
      </form>
    </div>
  </div>
</main>

<?php include_once('includes/footer.php'); ?>

<!-- ✅ Toast -->
<div id="toast-container">
  <div id="liveToast" class="toast align-items-center text-bg-<?php echo ($toastType == 'success') ? 'success' : (($toastType == 'error') ? 'danger' : ''); ?> border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">
        <?php echo $toastMessage; ?>
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
  var toastEl = document.getElementById("liveToast");
  if (toastEl && "<?php echo $toastMessage; ?>" !== "") {
    var toast = new bootstrap.Toast(toastEl, { delay: 4000 });
    toast.show();

    <?php if ($toastType == "success") { ?>
      setTimeout(function(){
        window.location.href = "index.php";
      }, 2000);
    <?php } ?>
  }
});
</script>

</body>
</html>
