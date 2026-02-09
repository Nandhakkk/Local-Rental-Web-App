<!DOCTYPE html>
<html lang="en">
<head>
    <?php include('sidebar.php'); ?>
</head>
<body>
    <div class="mobile-menu-overlay"></div>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <h4 class="text-blue h4">Available Products</h4>
                        </div>
                    </div>

                    <?php 
                        // Connect to the database
                        $connect = mysqli_connect("localhost", "root", "", "rent_kart");
                        $query = "SELECT products.productsId, products.productName, products.limit, 
                                         products.productImage, products.rentAmount, products.remarks, 
                                         category.category, shop.shopDetails, shop.address, shop.PhNo, shop.opcl
                                  FROM products
                                  INNER JOIN shop ON products.fkShopId = shop.shopId
                                  INNER JOIN category ON products.catId = category.catId";
                        $result = mysqli_query($connect, $query);
                    ?>

                    <div class="row">
                        <?php if(mysqli_num_rows($result) > 0) { 
                            while($row = mysqli_fetch_array($result)) { ?>
                                <div class="col-md-4 mb-4 d-flex">
                                    <div class="card h-100 d-flex flex-column">
                                        <img src="<?php echo $row['productImage']; ?>" 
                                             class="card-img-top" 
                                             alt="Product Image" 
                                             style="object-fit: cover; width: 100%; height: 200px;">
                                        
                                        <div class="card-body flex-grow-1">
                                            <h5 class="card-title"><?php echo $row['productName']; ?></h5>
                                            <p class="card-text"><strong>Shop:</strong> <?php echo $row['shopDetails']; ?> - <?php echo $row['address']; ?></p>
                                            <p class="card-text"><strong>Phone:</strong> <?php echo $row['PhNo']; ?></p>
                                            <p class="card-text"><strong>Time:</strong> <?php echo $row['opcl']; ?></p>
                                            <p class="card-text"><strong>Rent:</strong> <?php echo $row['rentAmount']; ?>/Day</p>
                                            <p class="card-text text-danger"><strong>Only </strong> <?php echo $row['limit']; ?> <strong>Stock Left!</strong></p>
                                        </div>
                                        <div class="text-center mb-3">
                                            <a href="AddCart.php?editid=<?php echo $row['productsId']; ?>" class="btn btn-success">Add Cart</a>
                                        </div>
                                        
                                        <div class="text-center mb-3">
                                            <a href="viewProductRating.php?editid=<?php echo $row['productsId']; ?>" class="btn btn-info">View Rating</a>
                                        </div>
                                        
                                    </div>
                                </div>
                        <?php } 
                        } else { ?>
                            <div class="col-12 text-center">
                                <p>No Products Available.</p>
                            </div>
                        <?php } ?>
                    </div> <!-- End of row -->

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
