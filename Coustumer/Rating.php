<!DOCTYPE html>
<html lang="en">
<head>
    <?php include('sidebar.php') ?>
    <div class="mobile-menu-overlay"></div>

    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <h4 class="text-blue h4">Rating Products Forms</h4>
                            <p class="mb-30"></p>
                        </div>
                    </div>
                    <form action="storingRating.php" method="post" enctype="multipart/form-data">
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Date</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" type="text" name="date" id="date-input" min="<?php echo date('Y-m-d'); ?>" readonly>
                            </div>
                        </div>

                        <script>
                            // Get the current date
                            var currentDate = new Date().toISOString().split('T')[0]; // Formats date as YYYY-MM-DD
                            
                            // Set the value of the input field to the current date
                            document.getElementById('date-input').value = currentDate;
                        </script>

                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Product</label>
                            <div class="col-sm-12 col-md-10">
                                <select name="district" id="district" class="custom-select col-12" onchange="viewplace()" required>
                                    <?php 
                                    $id = $_SESSION['userId'];
                                    $connect = mysqli_connect('localhost', 'root', '', 'rent_kart');
                                    $query = "SELECT products.productName, products.productsId, shop.shopId, shop.shopDetails 
                                              FROM `ordermaster`
                                              INNER JOIN wishlist ON wishlist.wishlistId = ordermaster.wishlistId
                                              INNER JOIN products ON products.productsId = wishlist.ProductId
                                              INNER JOIN user ON user.userId = wishlist.userId
                                              INNER JOIN shop ON shop.shopId = products.fkShopId
                                              WHERE user.userId = '$id' AND ordermaster.OrderStatus = 3 OR ordermaster.OrderStatus = 6";
                                    $result = mysqli_query($connect, $query);
                                    ?>
                                    <option value="" selected="">Choose...</option>
                                    <?php while($row = mysqli_fetch_array($result)) { ?>
                                        <option value="<?php echo $row['productsId']; ?>"><?php echo $row['productName']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Shop Details</label>
                            <div class="col-sm-12 col-md-10">
                                <select id="place-dropdown" name="place" class="custom-select col-12" required>
                                    <option value="" selected="">Choose...</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Feedback</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" type="text" name="feedback" placeholder="Enter the Feedback" required>
                            </div>
                        </div>
                        <div class="form-group row">
    <label class="col-sm-12 col-md-2 col-form-label">Rating</label>
    <div class="col-sm-12 col-md-10">
        <div class="rating-options" style="display: flex; flex-direction: column; align-items: flex-start; gap: 10px;">
            <label>
                <input type="radio" name="rating" value="1" required>
                <img src="ratingstar.png" alt="1 Star" class="star-rating">
            </label>
            <label>
                <input type="radio" name="rating" value="2" required>
                <img src="ratingstar.png" alt="2 Stars" class="star-rating">
                <img src="ratingstar.png" alt="2 Stars" class="star-rating">
            </label>
            <label>
                <input type="radio" name="rating" value="3" required>
                <img src="ratingstar.png" alt="3 Stars" class="star-rating">
                <img src="ratingstar.png" alt="3 Stars" class="star-rating">
                <img src="ratingstar.png" alt="3 Stars" class="star-rating">
            </label>
            <label>
                <input type="radio" name="rating" value="4" required>
                <img src="ratingstar.png" alt="4 Stars" class="star-rating">
                <img src="ratingstar.png" alt="4 Stars" class="star-rating">
                <img src="ratingstar.png" alt="4 Stars" class="star-rating">
                <img src="ratingstar.png" alt="4 Stars" class="star-rating">
            </label>
            <label>
                <input type="radio" name="rating" value="5" required>
                <img src="ratingstar.png" alt="5 Stars" class="star-rating">
                <img src="ratingstar.png" alt="5 Stars" class="star-rating">
                <img src="ratingstar.png" alt="5 Stars" class="star-rating">
                <img src="ratingstar.png" alt="5 Stars" class="star-rating">
                <img src="ratingstar.png" alt="5 Stars" class="star-rating">
            </label>
        </div>
    </div>
</div>


                        <div class="form-group row text-center">
                            <div class="col-sm-12 col-md-10 offset-md-1">
                                <input class="form-control btn btn-primary" type="submit" value="Submit">
                            </div>
                        </div>
                    </form>

                    <div class="collapse collapse-box" id="basic-form1">
                        <div class="code-box">
                            <div class="clearfix">
                                <a href="javascript:;" class="btn btn-primary btn-sm code-copy pull-left" data-clipboard-target="#copy-pre">
                                    <i class="fa fa-clipboard"></i> Copy Code
                                </a>
                                <a href="#basic-form1" class="btn btn-primary btn-sm pull-right" rel="content-y" data-toggle="collapse" role="button">
                                    <i class="fa fa-eye-slash"></i> Hide Code
                                </a>
                            </div>
                            <form></form>
                        </div>
                    </div>
                </div>
                <!-- Input Validation End -->
            </div>
        </div>
    </div>

    <script>
        function viewplace() {
            var districtId = document.getElementById('district').value;
            if (districtId) {
                var xhr = new XMLHttpRequest();
                xhr.open('GET', 'get_places.php?district_id=' + districtId, true);
                xhr.onreadystatechange = function() {
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        var response = JSON.parse(xhr.responseText);
                        var placeDropdown = document.getElementById('place-dropdown');
                        placeDropdown.innerHTML = '<option selected="">Choose...</option>';

                        if (response.length > 0) {
                            response.forEach(function(place) {
                                var option = document.createElement('option');
                                option.value = place.shopId;
                                option.textContent = place.shopDetails;
                                placeDropdown.appendChild(option);
                            });
                        } else {
                            placeDropdown.innerHTML += '<option>No places available</option>';
                        }
                    }
                };
                xhr.send();
            }
        }
    </script>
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
    <!-- js -->
    <script src="../vendors/scripts/core.js"></script>
    <script src="../vendors/scripts/script.min.js"></script>
    <script src="../vendors/scripts/process.js"></script>
    <script src="../vendors/scripts/layout-settings.js"></script>
</body>
</html>
