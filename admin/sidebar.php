<?php 
session_start();
if (!isset($_SESSION['adminId'])) { 
    header('location:../login.php'); 
    exit(); 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Basic Page Info -->
    <meta charset="utf-8">
    <title>RentKart</title>

    <!-- Site favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="../vendors/images/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="../vendors/images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../vendors/images/favicon-16x16.png">

    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" type="text/css" href="../vendors/styles/core.css">
    <link rel="stylesheet" type="text/css" href="../vendors/styles/icon-font.min.css">
    <link rel="stylesheet" type="text/css" href="../src/plugins/datatables/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" type="text/css" href="../src/plugins/datatables/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" type="text/css" href="../vendors/styles/style.css">

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-119386393-1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'UA-119386393-1');
    </script>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="header-left">
            <div class="menu-icon dw dw-menu"></div>
            <div class="search-toggle-icon dw dw-search2" data-toggle="header_search"></div>
            <div class="header-search"></div>
        </div>
        <div class="header-right">
            <div class="user-info-dropdown">
                <div class="dropdown">
                    <a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                        <span class="user-icon">
                            <img src="../vendors/images/user_profile.png" alt="">
                        </span>
                        <span class="user-name"><?php

 
if (isset($_SESSION['adminId'])) { 
    echo  $_SESSION['adminName'];
} else {
    echo "User is not logged in.";
}
?>
</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                        <a class="dropdown-item" href="logout.php"><i class="dw dw-logout"></i> Log Out</a>
                    </div>
                </div>
            </div>
            <div class="github-link">
                <a href="https://github.com/dropways/deskapp" target="_blank"><img src="vendors/images/github.svg" alt=""></a>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="left-side-bar">
        <div class="brand-logo">
            <a href="index.html">
            <h4 class="text-end text-primary">RENTKART</h4> ||<h6 class="text-end text-success">Admin </h6>
            </a>
            <div class="close-sidebar" data-toggle="left-sidebar-close">
                <i class="ion-close-round"></i>
            </div>
        </div>
        <div class="menu-block customscroll">
            <div class="sidebar-menu">
                <ul id="accordion-menu">
                    
                    <li>
                        <a href="adminHome.php" class="dropdown-toggle no-arrow">
                            <span class="micon dw dw-house-1"></span><span class="mtext">Home</span>
                        </a>
                    </li>

                    <!-- <li class="dropdown">
                        <a href="javascript:;" class="dropdown-toggle">
                            <span class="micon fa fa-envelope-open"></span><span class="mtext">Order Management</span>
                        </a>
                        <ul class="submenu">
                            <li><a href="orderDetils.php">Order Details</a></li>
                            <li><a href="ExpiryDateUpdating.php">Expiry Date Updating</a></li>
                        </ul>
                    </li> -->
                    <li class="dropdown">
                        <a href="javascript:;" class="dropdown-toggle">
                            <span class="micon fa fa-building"></span><span class="mtext">Shop Details</span>
                        </a>  
                        <ul class="submenu">
                            <li><a href="addShopOwnerForm.php">Add Shop Owner</a></li> 
                            <li><a href="viewshopOwner.php">View Shop Owner</a></li>
                       
                            <li><a href="addShopForm.php">Add Shop</a></li> 
                            <li><a href="viewshop.php">View Shop</a></li>
                        </ul>
                    </li> 
                    <li class="dropdown">
                        <a href="javascript:;" class="dropdown-toggle">
                            <span class="micon fa fa-bars"></span><span class="mtext">Category Details</span>
                        </a>
                        <ul class="submenu"> 
                            <li><a href="addcategory.php">Add Category </a></li> 
                            <li><a href="viewcategory.php">View Category Details</a></li>
                        </ul>
                    </li>
                    <!-- <li class="dropdown">
                        <a href="javascript:;" class="dropdown-toggle">
                            <span class="micon fa fa-cart-arrow-down"></span><span class="mtext">Product Management</span>
                        </a>
                        <ul class="submenu">
                            <li><a href="addProduct.php">Add Product</a></li> 
                            <li><a href="ViewProduct.php">View Product</a></li>
                        </ul>
                    </li> -->
                    <li>
                        <a href="payment.php" class="dropdown-toggle no-arrow">
                            <span class="micon dw dw-invoice"></span><span class="mtext">Payment Details</span>
                        </a>
                    </li>
                    <li>
                        <a href="ViewCustomer.php" class="dropdown-toggle no-arrow">
                            <i class="micon fa fa-user-o" aria-hidden="true"></i><span class="mtext">Customer Details</span>
                        </a>
                    </li>
                    <li>
                        <a href="DeliveryBoy.php" class="dropdown-toggle no-arrow">
                            <i class="micon fa fa-user-circle-o" aria-hidden="true"></i><span class="mtext">Delivery Boy</span>
                        </a>
                    </li>
                    <li>
                        <a href="DeliveryBoyPayment.php" class="dropdown-toggle no-arrow">
                            <i class="micon fa fa-money" aria-hidden="true"></i><span class="mtext">Delivery Boy Payment</span>
                        </a>
                    </li>
                    <!-- <li>
                        <a href="calendar.html" class="dropdown-toggle no-arrow">
                            <i class="micon dw dw-analytics-21" aria-hidden="true"></i><span class="mtext">Promotions</span>
                        </a>
                    </li> -->
                    <li>
                        <a href="ProductRating.php" class="dropdown-toggle no-arrow">
                            <i class="micon fa fa-star-half-o"aria-hidden="true"></i><span class="mtext">Product Rating</span>
                        </a>
                    </li>
                    <li>
                        <a href="Registeredcomplaint.php" class="dropdown-toggle no-arrow"> 
                            <i class="micon fi-book-bookmark" aria-hidden="true"></i><span class="mtext">Registered complaint</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- JavaScript for Active Menu -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Get the current URL
            var currentURL = window.location.href;

            // Find all the menu links
            var menuLinks = document.querySelectorAll('#accordion-menu a');

            // Loop through each link and check if it matches the current URL
            menuLinks.forEach(function(link) {
                if (currentURL.includes(link.getAttribute('href'))) {
                    // Add the 'active' class to the parent <li> of the matching link
                    link.closest('li').classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
