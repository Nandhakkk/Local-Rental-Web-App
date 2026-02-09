<?php 
 
$orderId = $_GET['editid']; 
$connect = mysqli_connect("localhost", "root", "", "");
mysqli_select_db($connect, "rent_kart");

 
$query = "SELECT wishlist.totalAmount, products.productName, ordermaster.orderId, ordermaster.paymentMode, ordermaster.OrderStatus, user.name, user.address, user.ph_no, wishlist.FromDate, wishlist.days
          FROM wishlist
          INNER JOIN products ON products.productsId = wishlist.ProductId
          INNER JOIN ordermaster ON ordermaster.wishlistId = wishlist.wishlistId
          INNER JOIN user on user.userId = wishlist.userId
          WHERE ordermaster.orderId = '$orderId'";

 
$result = mysqli_query($connect, $query);
$row = mysqli_fetch_array($result);
 
$fromDate = $row['FromDate'];
$days = $row['days'];


$fromDateObj = new DateTime($fromDate);

 
$fromDateObj->add(new DateInterval("P" . $days . "D"));

 
$toDate = $fromDateObj->format('Y-m-d');  

?>
<!DOCTYPE html>
<html>
<head>
    <?php include('sidebar.php')?>
    <div class="mobile-menu-overlay"></div>

    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <div class="page-header">
                    <div class="row">
                        <!-- Optional page header content -->
                    </div>
                </div>
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <h4 class="text-blue h4">Approve</h4>
                            <p class="mb-30"></p>
                        </div>
                    </div>
                    <form action="Approve.php?approveId=<?php echo $row['orderId'];?>" method="post">

                        <!-- Order Number -->
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Order Number:</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" type="text" name="ordernumber" value="<?php echo $row['orderId']; ?>" readonly>
                            </div>
                        </div>

                        <!-- From Date -->
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">From Date:</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" type="text" name="date" value="<?php echo $row['FromDate']; ?>" readonly>
                            </div>
                        </div>

                        <!-- Days -->
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Days:</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" type="text" name="days" value="<?php echo $row['days']; ?>" readonly>
                            </div>
                        </div>

                        <!-- To Date (Calculated) -->
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">To Date:</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" type="text" name="date" value="<?php echo $toDate; ?>" readonly>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="form-group row">
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control btn btn-success" type="submit" value="Approve">
                            </div>
                            
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript files -->
    <script src="../vendors/scripts/core.js"></script>
    <script src="../vendors/scripts/script.min.js"></script>
    <script src="../vendors/scripts/process.js"></script>
    <script src="../vendors/scripts/layout-settings.js"></script>
</body>
</html>
