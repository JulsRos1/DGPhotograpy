<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

// ✅ Capture date from calendar
$date = isset($_GET['date']) ? $_GET['date'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>DGPhotography | Services</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    html, body {
      height: 100%;
    }
    body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      background: #f8f9fa;
    }
    main {
      flex: 1;
	  padding-bottom: 10rem;
    }
    .service-card {
      border-radius: 0.75rem;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      transition: transform 0.2s;
    }
    .service-card:hover {
      transform: translateY(-5px);
    }
    .price {
      font-size: 1.25rem;
      font-weight: 600;
      color: #4e73df;
    }
    .btn-book {
      background: #4e73df;
      border: none;
    }
    .btn-book:hover {
      background: #2e59d9;
    }
  </style>
</head>
<body>

<?php include_once('includes/header.php'); ?>

<main>
  <div class="container mt-4">

    <!-- ✅ Breadcrumb -->
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Services</li>
      </ol>
    </nav>

    <h2 class="mb-4 text-center">Our Services</h2>

    <div class="row g-4">
      <?php
      $sql="SELECT * from tblservice";
      $query = $dbh -> prepare($sql);
      $query->execute();
      $results=$query->fetchAll(PDO::FETCH_OBJ);
      if($query->rowCount() > 0) {
        foreach($results as $row) { ?> 

          <div class="col-md-6 col-lg-4">
            <div class="card service-card h-100">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title"><?php echo htmlentities($row->ServiceName);?></h5>
                <p class="card-text text-muted flex-grow-1"><?php echo htmlentities($row->SerDes);?></p>
                <div class="d-flex justify-content-between align-items-center mt-3">
                  <span class="price">₱ <?php echo htmlentities($row->ServicePrice);?></span>
                  <a href="book-services.php?bookid=<?php echo $row->ID;?>&date=<?php echo urlencode($date);?>" class="btn btn-book text-white">
                    Book Now
                  </a>
                </div>
              </div>
            </div>
          </div>

      <?php }} ?>
    </div>
  </div>
</main>

<?php include_once('includes/footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
