<!DOCTYPE html>
<html lang="en">
<head>
  <title>Portfolio</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="css/simpleLightbox.css">
  <link rel="stylesheet" href="css/styles.css">
  <link rel="icon" href="img/logo.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body id="body">
  <div class="container-fluid p-0">
   <?php include 'includes/navbar.php'?>

    <header class="main-banner-pot">
       <div class="overl"></div>
       <div class="title">
         <h1>Portfolio</h1>
       </div>
    </header>
    <div id="about"></div><br>
    <section class="main-section-pot">
        <div id="portfolio"></div><br>
        <h5 class="title-txt">Our Works <hr></h5>
        <p class="p-desc">
          Here are some of our latest works.
          Click on the images to make them bigger
        </p>

       <div class="portfolio">
           <ul class="portfolio-filter">
             <li class="pot-filter active-pf">Photos</li>
           </ul>

          <div class="gallery" id="galleryOne">
          </div>
          
         <button class="button-see-more" id="seeMore1">See More</button>
       </div><br>

    </section>
    <?php include 'includes/footer.php'?>
  </div>
  <script src="js/jquery.min.js"></script>
  <script src="js/simpleLightbox.min.js"></script>
  <script src="js/app.js"></script>
  <script src="js/data.js"></script>
  <script src="js/gallary.js"></script>
</body>
</html>