<!DOCTYPE html>
<html>
<head>
    <?php include('sidebar.php')?>
    <div class="mobile-menu-overlay"></div>

    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                             <p class="mb-30"></p>
                        </div>
                    </div><!-- basic table Start -->
                    <div class="pd-20 card-box mb-30">
                        <div class="clearfix mb-20">
                            <div class="pull-left">
                                <h4 class="text-blue h4">Product Rating</h4> 
                            </div> 
                        </div>

                        <?php 
                        $product_id = $_GET['editid'];
                        $connect = mysqli_connect("localhost", "root", "", "rent_kart");
                        $query = "SELECT products.productName, products.productImage, shop.shopDetails, user.name, rating.rating, rating.feedback
                                  FROM rating
                                  INNER JOIN products ON rating.productId = products.productsId
                                  INNER JOIN user ON rating.fkUserId = user.userId 
                                  INNER JOIN shop ON rating.fkShopId = shop.shopId
                                  WHERE products.productsId = '$product_id'";
                        $result = mysqli_query($connect, $query);
                        ?>

                        <tbody>
                            <?php 
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_array($result)) {
                            ?>
                            <div class="col-md-4 mb-4">
                                <div class="card rating-card">
                                    <div class="card-body">
                                        <div class="rating-info">
                                            <p class="card-text"><strong>Rating:</strong> 
                                                <?php 
                                                    $rating = $row['rating'];
                                                    for ($i = 0; $i < $rating; $i++) {
                                                        echo '<img src="../vendors/images/ratingstar.png" alt="rating" class="star-rating">';
                                                    }
                                                ?>
                                            </p>
                                            <p class="card-text"><strong>Username:</strong> <?php echo $row['name']; ?></p>
                                            <p class="card-text"><strong>Feedback:</strong> <?php echo $row['feedback']; ?></p>
                                        </div>
                                    </div>
                                   
                                </div>
                            </div>
                            <?php }
                            } else { ?>
                                <tr>
                                    <td colspan="5" class="text-center">There are no ratings done</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                     <a href="home.php">  <button class ="btn btn-success">Back</button></a>

                    </div>
                    <!-- basic table End -->

                    <div class="collapse collapse-box" id="basic-table">
                        <div class="code-box">
                            <div class="clearfix">
                                <a href="javascript:;" class="btn btn-primary btn-sm code-copy pull-left"  data-clipboard-target="#basic-table-code"><i class="fa fa-clipboard"></i> Copy Code</a>
                                <a href="#basic-table" class="btn btn-primary btn-sm pull-right" rel="content-y"  data-toggle="collapse" role="button"><i class="fa fa-eye-slash"></i> Hide Code</a>
                            </div>
                            <pre><code class="xml copy-pre" id="basic-table-code">
                            </code></pre>
                        </div>
                    </div>
                </div>
                <!-- Input Validation End -->
            </div>
        </div>
    </div>
    <!-- js -->
    <script src="../vendors/scripts/core.js"></script>
    <script src="../vendors/scripts/script.min.js"></script>
    <script src="../vendors/scripts/process.js"></script>
    <script src="../vendors/scripts/layout-settings.js"></script>
</body>
</html>

<!-- Add this CSS code to make the rating card look more attractive -->
<style>
    .rating-card {
        border-radius: 12px;
        border: 1px solid #ddd;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: transform 0.3s ease;
    }

    .rating-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    .rating-card .card-body {
        padding: 20px;
        background-color: #f9f9f9;
    }

    .rating-info p {
        margin-bottom: 10px;
        font-size: 16px;
        color: #333;
    }

    .rating-info strong {
        color: #007bff;
    }

    .star-rating {
        height: 18px;
        width: 18px;
        margin-left: 5px;
        vertical-align: middle;
    }

    .card-text {
        color: #555;
        font-size: 14px;
    }
</style>
