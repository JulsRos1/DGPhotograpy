
<!DOCTYPE html>
<html lang="en">
<head>
  <title>DigitalPhotography</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="author" content="Jenn Julian Ros">
  <link rel="stylesheet" href="css/styles.css">
  <link rel="icon" href="img/logo.png">
  <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body id="body">
  <div class="container-fluid p-0">
   <?php include 'includes/navbar.php'; ?>


    <header class="main-banner-about">
       <div class="overl"></div>
       <div class="title d-flex flex-column align-items-center justify-content-center">
          <h1>DigitalPhotography</h1><hr class="hr">
          <h2>Welcome</h2>
          <a href="calendar.php" class="cta-bookservices w-10" style="z-index: 999;">Book Services</a>
       </div>
    </header>
    <!--card start-->
    <h1 class="cardesc">Our Offers</h1>
    <section class="articles">
      <article>
        <div class="article-wrapper">
          <figure>
            <img src="images/w7.jpg" alt="" />
          </figure>
          <div class="article-body">
            <h2>Wedding Package 1</h2>
            <p>
              2 Professional Videographer, 1 Professional Photographer, 1 Assistant, 20 Pages Magnetic Leather Album, Unlimited Photo, 1 Copy of All USB Type, 
              1 8x10 Picture Frame, Pre-Nup Pictorial, Highlights Video, Full Cover Video
            </p>
          </div>
        </div>
      </article>
      <article>
    
        <div class="article-wrapper">
          <figure>
            <img src="images/w5.jpg" alt="" />
          </figure>
          <div class="article-body">
            <h2>Wedding Package 2</h2>
            <p>
             3 Professional Videographer, 1 Professional Photographer, 1 Assistant, 30 Pages Magnetic Leather Album, Unlimited Photo, 1 Copy of All USB Type, One 8x10 Picture Frame, One 12x18 Picture Frame, 10 Pages Guest Book, Pre-Nup Pictorial, Same Day Edit
            </p>
          </div>
        </div>
      </article>
      <article>
        <div class="article-wrapper">
          <figure>
            <img src="images/d3.jpg" alt="" />
          </figure>
          <div class="article-body">
            <h2>Debut Package 1</h2>
            <p>
              2 Professional Videographer, 1 Professional Photographer, 1 Assistant, 20 Page Magnetic Leather Album, Unlimited Photo, One 8x10 Picture Frame, Pre-Debut Pictorial, Highlights Video, Full Cover Video.
            </p>
          </div>
        </div>
      </article>
      <article>
        <div class="article-wrapper">
          <figure>
            <img src="images/d1.jpg" alt="" />
          </figure>
          <div class="article-body">
            <h2>Debut Package 2</h2>
            <p>
              3 Professional Videographer, 1 Professional Photographer, 30 Page Magnetic Leather Album, Unlimited Photo, 1, Assistant, 1 Copy Of All Files Usb Types, One 8x10 Picture Frame, One 12x18 Picture Frame, 10 Page Guest Book, Pre-Debut Pictorial, Same Day Edit
            </p>
          </div>
        </div>
      </article>
      
    </section>

    <div id="about"></div><br>
    <section class="main-section-about">
      <div class="about-me">
          <div class="info">
              <div class="about-info">
                <div class="my-image"></div>
                <img src="images/w4.jpg" alt="Me" class="me">
              </div>
              <h1>Visit</h1>
              <div class="social">
                  <a href="https://www.facebook.com/12z4423s" target="_blank">
                    <img src="img/social/facebook.png">
                  </a>
                    <a href="">
                    <img src="img/social/twitter.png">
                  </a>
                  <a href="">
                    <img src="img/social/pinterest.png">
                    </a>
                  <a href="">
                    <img src="img/social/instagram.png">
                  </a>
              </div>
              <p>Every moment, big or small, in infinitely precious and deserves to be captured. Because photos are memories - and what could be better than memories?</p>
           </div>
        </div><br><br><br>

        <div class="list-two">
          <div class="list-item">
            <h4>Photography</h4>
          </div>

          <div class="list-item">
            <h4>Videography</h4>
          </div>

          <div class="list-item">
            <h4>Wedding</h4>
          </div>

          <div class="list-item">
            <h4>Debut</h4>
          </div>
       </div>
    </section>
    <div class="some-margin"></div>
   
    <?php include 'includes/footer.php'?>
  </div>
  <script src="js/jquery.min.js"></script>
  <script src="js/app.js"></script>
</body>
</html>
