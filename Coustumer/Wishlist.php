<!DOCTYPE html>
<html lang="en">
<head>
    <?php include('sidebar.php'); ?>
    <div class="mobile-menu-overlay"></div>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <p class="mb-30"></p>
                        </div>
                    </div>

                    <div class="pd-20 card-box mb-30">
                        <div class="clearfix mb-20">
                            <div class="pull-left">
                                <h4 class="text-blue h4">Cart </h4>
                            </div>
                        </div>

                        <?php 
                        

                        $user_id = $_SESSION['userId'];
    // Connect to the database
    $connect = mysqli_connect("localhost", "root", "", "rent_kart");
    $query=" SELECT products.productsId,products.productName, products.productImage, products.rentAmount, products.remarks, category.category, 
    shop.shopDetails,shop.address,shop.PhNo,shop.opcl,wishlist.days,wishlist.totalAmount,wishlist.wishlistId,wishlist.FromDate
    FROM wishlist
    INNER JOIN products ON products.productsId = wishlist.ProductId
    INNER JOIN category ON products.catId = category.catId 
    INNER JOIN shop ON products.fkShopId = shop.shopId
    where wishlist.userId = '$user_id' and wishlist.status='0'";
    $result = mysqli_query($connect, $query);
    $i = 1;
?>
<div class="row">
    <?php 
    if(mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_array($result)) {
    ?>
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="<?php echo $row['productImage']; ?>" class="card-img-top" alt="Product Image" height="200">
                <div class="card-body">
                    <h5 class="card-title">Product: <?php echo $row['productName']; ?></h5> 
                    <p class="card-text"><strong>Amount:</strong> <?php echo $row['rentAmount']; ?></p>
                    
                    <a href="payment_page.php?wishlistId=<?php echo $row['wishlistId']; ?>" class="btn btn-primary">Proceed to Payment</a>
                </div>
            </div>
        </div>
    <?php 
        }
    } else {
    ?>
        <div class="col-12 text-center">
            <p>There are no products in your cart.</p>
        </div>
    <?php } ?>
</div>

                    </div> <!-- End of card-box -->
                </div> <!-- End of card-box -->
            </div> <!-- End of min-height-200px -->
        </div> <!-- End of pd-ltr-20 -->
    </div> <!-- End of main-container -->

    <!-- JS Scripts -->
    <script src="../vendors/scripts/core.js"></script>
    <script src="../vendors/scripts/script.min.js"></script>
    <script src="../vendors/scripts/process.js"></script>
    <script src="../vendors/scripts/layout-settings.js"></script>
</body>
</html>
