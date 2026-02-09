<!DOCTYPE html>
<html>
<head>
	<?php include('sidebar.php')?>
    <!-- sidebar end -->
	<div class="mobile-menu-overlay"></div>

	<div class="main-container">
		<div class="pd-ltr-20">
		 
			<div class="card-box pd-20 height-100-p mb-30">
				<div class="row align-items-center">
					<div class="col-md-4">
						<img src="../vendors/images/banner-img.png" alt="">
					</div>
					<div class="col-md-8">
						<h4 class="font-20 weight-500 mb-10 text-capitalize">
							Welcome back <div class="weight-600 font-30 text-blue"><?php  echo  $_SESSION['shopOwnerName']; ?></div>
						</h4>
						<p class="font-18 max-width-600">Your Dream Shop, Just a Click Away!</p>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-xl-3 mb-30">
					<div class="card-box height-100-p widget-style1">
						<div class="d-flex flex-wrap align-items-center">
							<div class="progress-data">
								<div id="chart"></div>
							</div>
							<?php 
							$SO_ID =$_SESSION['shopOwnerId'];
                        $connect = mysqli_connect("localhost", "root", "", );
                        mysqli_select_db($connect, "rent_kart");
                        $query="SELECT * FROM `products`
INNER JOIN shop ON shop.shopId = products.fkShopId
INNER JOIN shopowner ON shopowner.ShopOwnerId = shop.ShopOwnerId
WHERE shopowner.ShopOwnerId = $SO_ID";
                        $result=mysqli_query($connect,$query);
                        $row=mysqli_num_rows($result)  ?>
							<div class="widget-data">
								<div class="h4 mb-0"><?php echo $row ?></div>
								<div class="weight-600 font-14">Total Products</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 mb-30">
					<div class="card-box height-100-p widget-style1">
						<div class="d-flex flex-wrap align-items-center">
							<div class="progress-data">
								<div id="chart2"></div>
							</div>
							<?php  
                        $query1="SELECT * FROM `delivaryandreturn`
INNER JOIN ordermaster ON delivaryandreturn.orderId = ordermaster.orderId
INNER JOIN wishlist ON wishlist.wishlistId = ordermaster.wishlistId
INNER JOIN products ON products.productsId =wishlist.wishlistId
INNER JOIN shop ON shop.shopId = products.fkShopId
INNER JOIN shopowner ON shopowner.ShopOwnerId = shop.ShopOwnerId
WHERE shopowner.ShopOwnerId =$SO_ID";
                        $result1=mysqli_query($connect,$query1);
                        $row1=mysqli_num_rows($result1)  ?>
							<div class="widget-data">
								<div class="h4 mb-0"><?php echo $row1 ?></div>
								<div class="weight-600 font-14">Deals</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 mb-30">
					<div class="card-box height-100-p widget-style1">
						<div class="d-flex flex-wrap align-items-center">
							<div class="progress-data">
								<div id="chart3"></div>
							</div>
							<?php  
                        $query2 = "SELECT SUM(ordermaster.totalAmount) AS totalAmountSum
FROM ordermaster
INNER JOIN wishlist ON wishlist.wishlistId = ordermaster.wishlistId
INNER JOIN products ON products.productsId = wishlist.ProductId
INNER JOIN shop ON shop.shopId = products.fkShopId
INNER JOIN shopowner ON shopowner.ShopOwnerId = shop.ShopOwnerId
WHERE shopowner.ShopOwnerId  =$SO_ID";
						$result2 = mysqli_query($connect, $query2);
						
						if ($result1) {
							$row = mysqli_fetch_assoc($result2);
							$totalAmountSum = $row['totalAmountSum'];
							 
						} else {
							echo "Error: " . mysqli_error($connect);
						}
						
                        ?>
							<div class="widget-data">
								<div class="h4 mb-0"><?php echo $totalAmountSum ?> </div>
								<div class="weight-600 font-14">Total Amount</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 mb-30">
					<div class="card-box height-100-p widget-style1">
						<div class="d-flex flex-wrap align-items-center">
							<div class="progress-data">
								<div id="chart4"></div>
							</div>
							<?php  
                        $query4="SELECT 
    user.userId, 
    user.name,user.address,user.ph_no,user.Email,
    ordermaster.totalAmount, 
    ordermaster.paymentMode, 
    ordermaster.orderId
FROM ordermaster
INNER JOIN wishlist ON wishlist.wishlistId = ordermaster.wishlistId
INNER JOIN products ON products.productsId = wishlist.ProductId
INNER JOIN shop ON products.fkShopId = shop.shopId
INNER JOIN shopowner ON shopowner.ShopOwnerId = shop.ShopOwnerId
INNER JOIN user ON wishlist.userId = user.userId
WHERE shopowner.ShopOwnerId = $SO_ID";
                        $result4=mysqli_query($connect,$query4);
                        $row4=mysqli_num_rows($result4)  ?>
							<div class="widget-data">
								<div class="h4 mb-0"><?php echo $row4 ?></div>
								<div class="weight-600 font-14">Total Customers</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- js -->
	<script src="../vendors/scripts/core.js"></script>
	<script src="../vendors/scripts/script.min.js"></script>
	<script src="../vendors/scripts/process.js"></script>
	<script src="../vendors/scripts/layout-settings.js"></script>
	<script src="../src/plugins/apexcharts/apexcharts.min.js"></script>
	<script src="../src/plugins/datatables/js/jquery.dataTables.min.js"></script>
	<script src="../src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
	<script src="../src/plugins/datatables/js/dataTables.responsive.min.js"></script>
	<script src="../src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
	<script src="../vendors/scripts/dashboard.js"></script>
</body>
</html>
