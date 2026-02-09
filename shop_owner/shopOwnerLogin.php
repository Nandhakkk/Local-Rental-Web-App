<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Admin Login</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">
  <style>
    /* Container for the form */
    #hero .col-lg-5 {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh; /* Centers the form vertically */
    }

    form {
      color: white;
      background-color: rgba(0, 0, 0, 0.7); /* Transparent black background */
      padding: 30px;
      border-radius: 10px;
      width: 100%;
      max-width: 500px; /* Increased form width */
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.54);
    }

    /* Form inputs and labels */
    form label {
      display: block;
      margin-bottom: 8px;
      color: white;
      font-size: 14px;
    }

    form input[type="email"],
    form input[type="password"] {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: 2px solid white;
      border-radius: 5px;
      background-color: rgba(255, 255, 255, 0.8);
      color: black;
    }

    form input[type="email"]:focus,
    form input[type="password"]:focus {
      border-color: #007bff;
      outline: none;
    }

    .form-button {
      width: 100%;
      padding: 12px;
      background-color: #007bff;
      border: none;
      color: white;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
    }
  </style>
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">
      <a href="index.html" class="logo d-flex align-items-center me-auto">
        <h1 class="sitename">RentKart</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="RentkartHome.php" class="active">Home</a></li>
          <li><b><a href="Coustumer.php" class="active">Sign in</a></b></li> 
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
    </div>
  </header>

  <main class="main">
    <section id="hero" class="hero section dark-background">
      <img src="assets/img/world-dotted-map.png" alt="" class="hero-bg" data-aos="fade-in">

      <div class="container">
        <div class="row gy-4 d-flex justify-content-between">
          <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center">
            <h2 data-aos="fade-up">Find your perfect space, effortlessly</h2>
            <p data-aos="fade-up" data-aos-delay="100">
              Finding your next rental shouldn’t be complicated. With our easy-to-use platform, you can browse listings, compare options, and secure your perfect space—all in just a few clicks.
            </p>
          </div>

          <div class="col-lg-5 order-1 order-lg-2 transparent-black-background" data-aos="zoom-out">
            <form method="POST" action="loginaction.php" style="background-color: rgba(0, 0, 0, 0.5);">
             &nbsp <center>
                <h3><strong>Admin Login</strong></h3>
              </center>

              <label for="email"><strong>Email</strong></label>
              <input type="email" placeholder="Enter your Email" name="email" id="email" required>

              <label for="password"><strong>Password</strong></label>
              <input type="password" placeholder="Enter Your Password" name="password" id="password" required>

              <input type="submit" class="form-button" value="Sign In">

              <div class="text-center mt-3">
  <p>
    If you are a customer, <a href="Coustumer.php" style="color: yellow;">click here</a>.<br>
    
    If you are a Shop Owner, <a href="shopOwnerLogin.php" style="color: yellow;">click here</a>.<br>
 
    If you are a Delivery Partner, <a href="delivaryBoyLogin.php" style="color: yellow;">click here</a>.
  </p>
</div>

            </form>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer>
    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">Logis</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
      </div>
    </div>
  </footer>

  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/js/main.js"></script>

</body>
</html>
