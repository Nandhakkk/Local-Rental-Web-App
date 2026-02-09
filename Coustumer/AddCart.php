<!DOCTYPE html>
<html>  
<head>
	<?php include 'sidebar.php'; ?>
	<div class="mobile-menu-overlay"></div>

	<div class="main-container">
		<div class="pd-ltr-20 xs-pd-20-10">
			<div class="min-height-200px">
				<div class="pd-20 card-box mb-30">
					<div class="clearfix">
						<div class="pull-left">
							<h4 class="text-blue h4"></h4>
							<p class="mb-30"></p>
						</div>
					</div>
                    <?php
                        $editid = $_GET['editid'];  
						$connect = mysqli_connect('localhost', 'root', '', 'rent_kart');
						$query   = "SELECT products.*, category.category, shop.* FROM `products`
									INNER JOIN category ON products.catId = category.catId
									INNER JOIN shop ON shop.shopId = products.fkShopId
									WHERE products.productsId = '$editid'";
						$result  = mysqli_query($connect, $query);
                        $row = mysqli_fetch_array($result);
					?>
					<form action="itemStore.php" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
						<!-- Hidden rentAmount field -->
						<input type="hidden" id="rentAmount" value="<?php echo $row['rentAmount']; ?>">

						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label" for="category">Category</label>
							<div class="col-sm-12 col-md-10">
								<input class="form-control" type="text" name="category" id="category" value ="<?php echo htmlspecialchars($row['category']); ?>" readonly>
							</div>
						</div>	

						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label" for="productName">Product Details</label>
							<div class="col-sm-12 col-md-10">
								<input class="form-control" type="text" name="productName" id="productName" value="<?php echo htmlspecialchars($row['productName']); ?>" readonly>
                                <input class="form-control" type="hidden" name="place" id="productName" value="<?php echo htmlspecialchars($row['productsId']); ?>" readonly>
                                </div> 
						</div>

						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label" for="amount">Amount</label>
							<div class="col-sm-12 col-md-10">
								<input class="form-control" type="text" name="amount" id="amount" value="<?php echo htmlspecialchars($row['rentAmount']); ?>" readonly>
							</div>
						</div>

						<!-- <div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label" for="days">Days</label>
							<div class="col-sm-12 col-md-10">
								<input class="form-control" type="number" name="days" id="days" placeholder="Enter number of Days" oninput="calculateTotal()" required min="1">
							</div>
						</div>
						
						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label" for="FromDate">From Date</label>
							<div class="col-sm-12 col-md-10">
								<input class="form-control" type="date" name="FromDate" id="FromDate" oninput="calculateTotal()" required min="<?php echo date('Y-m-d'); ?>">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label" for="total-amount">Total Amount</label>
							<div class="col-sm-12 col-md-10">
								<input class="form-control" type="text" name="total_amount" id="total-amount" placeholder="Total Amount" readonly>
							</div>
						</div> -->

						<div class="form-group row text-center">
							<div class="col-sm-12 col-md-10 offset-md-1">
								<input class="form-control btn btn-primary" type="submit" value="Submit">
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>

	<script>
		function calculateTotal() {
			// Get rentAmount from the hidden input
			var rentAmount = parseFloat(document.getElementById('rentAmount').value);
			// Get the number of days
			var days = document.getElementById('days').value;
			if (days && rentAmount) {
				// Calculate the total amount
				var totalAmount = rentAmount * days;
				// Display the total amount
				document.getElementById('total-amount').value = totalAmount;
			}
		}

		// Form validation for required "Product Details" selection
		function validateForm() {
			var placeDropdown = document.getElementById('place-dropdown');
			if (placeDropdown.value == "") {
				alert("Please select a product.");
				return false; // Prevent form submission
			}
			return true; // Allow form submission
		}
	</script>

	<script src="../vendors/scripts/core.js"></script>
	<script src="../vendors/scripts/script.min.js"></script>
	<script src="../vendors/scripts/process.js"></script>
	<script src="../vendors/scripts/layout-settings.js"></script>
</body>
</html>
