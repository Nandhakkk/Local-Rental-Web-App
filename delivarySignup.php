<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Index - Logis Bootstrap Template</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <!-- Custom CSS for input fields -->
  <style>
    /* Container for the form to ensure it is centered */
    #hero .col-lg-5 {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh; /* Ensures the form is vertically centered */
    }

    form {
      color: white; /* Text color */
      background-color: rgba(0, 0, 0, 0.7); /* Transparent black background */
      padding: 10px;
      border-radius: 10px;
      width: 100%;
      max-width: 400px; /* Limits the form width */
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.54); /* Adds a shadow for emphasis */
    }

    /* Form inputs and labels for better spacing and alignment */
    form label {
      display: block;
      margin-bottom: 4px;
      color: white;
      font-size: 12px;
    }
    form input[type="email"],
    form input[type="text"],
    form input[type="number"],
    form input[type="password"] {
      width: 100%;
      height: 10%;
      padding: 12px;
      margin-bottom: 15px;
      border: 2px solid white;
      border-radius: 5px;
      background-color: rgba(255, 255, 255, 0.8); /* Slightly transparent white background */
      color: black;
    }
    form input[type="email"],
    form input[type="text"]:focus,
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

    form .social {
      display: flex;
      justify-content: space-between;
      margin-top: 15px;
    }

    form .social div {
      width: 48%;
      text-align: center;
      padding: 8px;
      cursor: pointer;
      color: white;
      border-radius: 5px;
    }

    form .social .go {
      background-color: #db4437; /* Google Red */
    }

    form .social .fb {
      background-color: #3b5998; /* Facebook Blue */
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
          
        <li><a href="RentkartHome.php" class="active">Home<br></a></li>
         </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

    </div>
  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">

      <img src="assets/img/world-dotted-map.png" alt="" class="hero-bg" data-aos="fade-in">

      <div class="container">
        <div class="row gy-4 d-flex justify-content-between">
          <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center">
            <h2 data-aos="fade-up">Welcome Our Delivery Partner</h2>
            <p data-aos="fade-up" data-aos-delay="100">Finding your next rental shouldn’t be complicated. With our easy-to-use platform, you can browse listings, compare options, and secure your perfect space—all in just a few clicks. Start your journey to a new home today.</p>

            <div class="row gy-4" data-aos="fade-up" data-aos-delay="300">

              <div class="col-lg-3 col-6">
                <div class="stats-item text-center w-100 h-100">
                  <span data-purecounter-start="0" data-purecounter-end="232" data-purecounter-duration="0" class="purecounter">232</span>
                  <p>Clients</p>
                </div>
              </div>

              <div class="col-lg-3 col-6">
                <div class="stats-item text-center w-100 h-100">
                  <span data-purecounter-start="0" data-purecounter-end="521" data-purecounter-duration="0" class="purecounter">521</span>
                  <p>Projects</p>
                </div>
              </div>

              <div class="col-lg-3 col-6">
                <div class="stats-item text-center w-100 h-100">
                  <span data-purecounter-start="0" data-purecounter-end="32" data-purecounter-duration="0" class="purecounter">32</span>
                  <p>Workers</p>
                </div>
              </div>

            </div>

          </div>

          <div class="col-lg-4 order-1 order-lg-6 transparent-black-background" data-aos="zoom-out">
         
          <form style="background-color: rgba(0, 0, 0, 0.5); padding: 30px; border-radius: 10px;" method="post" action="delivaryBoyRegister.php" enctype="multipart/form-data">
  <center><h4><b><u>Delivary Boy Signup</b></u></h4></center>
   
  <label for="username">Name</label>
  <input type="text" placeholder=" Enter  your Name" name="Name" id="username" required pattern="^[A-Za-z\s]+$" title="Please enter a valid name (letters and spaces only)">
  
  <label for="username">Address</label>
  <input type="text" placeholder=" Enter  your Address" name="Address" id="username" required>
  <label for="username">Aadhar Number</label>
<input type="text" placeholder=" Enter  your Aadhar" name="Aadhar" id="username" required pattern="^\d{12}$" inputmode="numeric" title="Please enter a valid 12-digit Aadhar number">


  <label >Phone Number</label>
  <input type="text" placeholder=" Enter  your Phone" name="Phone" id="username" required pattern="^\d{10}$" inputmode="numeric" title="Please enter a valid 10-digit Phone number">
  
  <label for="username">Image</label>
  <input type="file" placeholder=" Enter  your Phone" name="upload" id="username" required>

  <label for="username">Email</label>
  <input type="email" placeholder=" Enter  your Email" name="email" id="username" required>
  
  <label for="password">Password</label>
  <input type="password" placeholder="Enter Your Password" name="password" id="password" required>
  
  <input type="submit" class="form-button" value="Sign Up">
  
  <!-- Add Sign Up Button -->
  <p style="text-align: center; color: white;">  have an account? <a href="delivaryBoyLogin.php" style="color: #007bff; text-decoration: none;">Sign In</a></p>
</form>

          </div>

        </div>
      </div>

    </section>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">Logis</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>
