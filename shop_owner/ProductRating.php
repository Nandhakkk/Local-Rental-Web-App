<?php
session_start();

// Ensure shopOwnerId is set in session
if (!isset($_SESSION['shopOwnerId'])) {
    die("Access denied. Please log in as a shop owner.");
}

$so_id = $_SESSION['shopOwnerId'];

// Database connection
$connect = mysqli_connect("localhost", "root", "", "rent_kart");
if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch ratings
$query = "SELECT products.productName, products.productImage, shop.shopDetails, user.name, rating.rating, rating.feedback
          FROM rating
          INNER JOIN products ON rating.productId = products.productsId
          INNER JOIN user ON rating.fkUserId = user.userId 
          INNER JOIN shop ON rating.fkShopId = shop.shopId
          INNER JOIN shopowner ON shopowner.ShopOwnerId = shop.ShopOwnerId
          WHERE shopowner.ShopOwnerId = $so_id";

$result = mysqli_query($connect, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Ratings</title>
    <?php include('sidebar.php'); ?>
    <link rel="stylesheet" href="../vendors/styles/style.css">
</head>
<body>
    <div class="mobile-menu-overlay"></div>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <h4 class="text-blue h4">Product Rating</h4> 
                        </div> 
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th scope="col">Sl No</th>
                                <th scope="col">User Name</th>
                                <th scope="col">Shop Name</th>
                                <th scope="col">Product Name</th>
                                <th scope="col">Rating</th>
                                <th scope="col">Feedback</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if (mysqli_num_rows($result) > 0) {
                                $i = 1;
                                while ($row = mysqli_fetch_assoc($result)) { ?>
                                    <tr>
                                        <th scope="row"><?php echo $i++; ?></th>
                                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['shopDetails']); ?></td>
                                        <td><?php echo htmlspecialchars($row['productName']); ?></td>
                                        <td>
                                            <?php 
                                            $rating = (int)$row['rating']; 
                                            for ($j = 0; $j < $rating; $j++) {
                                                echo '<img src="../vendors/images/ratingstar.png" alt="rating" class="star-rating" width="16px" height="16px">';
                                            }
                                            ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($row['feedback']); ?></td>
                                    </tr>
                                <?php }
                            } else { ?>
                                <tr>
                                    <td colspan="6" class="text-center">There are no ratings available.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- JS Scripts -->
    <script src="../vendors/scripts/core.js"></script>
    <script src="../vendors/scripts/script.min.js"></script>
    <script src="../vendors/scripts/process.js"></script>
    <script src="../vendors/scripts/layout-settings.js"></script>
</body>
</html>
