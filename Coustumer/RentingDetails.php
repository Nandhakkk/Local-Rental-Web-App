<!DOCTYPE html>
<html>  
<head>
	<?php include 'sidebar.php' ?>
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
					<form action="itemStore.php" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label" for="district">Category</label>
							<div class="col-sm-12 col-md-10">
								<select name="district" id="district" class="custom-select col-12" onchange="viewplace()" required>
									<option value="" selected disabled>Choose...</option>
									<?php
									$connect = mysqli_connect('localhost', 'root', '', 'rent_kart');
									$query   = "SELECT * FROM `category`";
									$result  = mysqli_query($connect, $query);
									?>
									<?php while ($row = mysqli_fetch_array($result)) { ?>
										<option value="<?php echo $row[0]; ?>"><?php echo $row[1]; ?></option>
									<?php } ?>
								</select>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label" for="place-dropdown">Product Details</label>
							<div class="col-sm-12 col-md-10">
								<select id="place-dropdown" name="place" class="custom-select col-12" required>
									<option value="" selected disabled>Choose...</option>
								</select>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label" for="amount">Amount</label>
							<div class="col-sm-12 col-md-10">
								<input class="form-control" type="text" name="name" id="amount" placeholder="Enter your Amount" readonly>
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
								<input class="form-control" type="date" name="FromDate" id="FromDate" oninput="calculateTotal()" required  min="<?php echo date('Y-m-d'); ?>">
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
        <input class="form-control btn btn-primary" type="submit" value="submit">
    </div>
</div>
					</form>

				</div>
			</div>
		</div>
	</div>

	<script>
		var rentAmount = 0;  

		function viewplace() {
			var districtId = document.getElementById('district').value;
			if (districtId) {
				var xhr = new XMLHttpRequest();
				xhr.open('GET', 'get_shop.php?district_id=' + districtId, true);
				xhr.onreadystatechange = function() {
					if (xhr.readyState == 4 && xhr.status == 200) {
						var response = JSON.parse(xhr.responseText);
						var placeDropdown = document.getElementById('place-dropdown');
						placeDropdown.innerHTML = '<option value="" selected disabled>Choose...</option>';

						if (response.length > 0) {
							response.forEach(function(place) {
								var option = document.createElement('option');
								option.value = place.productsId;
								option.textContent =place.productName+ " (" + place.shopDetails + " - " + place.address+ " - " +  place.DistrictName + " - " + place.placeName + ")";
								placeDropdown.appendChild(option);
							});
						} else {
							placeDropdown.innerHTML += '<option>No places available</option>';
						}

						placeDropdown.addEventListener('change', function() {
							var selectedPlace = placeDropdown.options[placeDropdown.selectedIndex];
							var selectedData = response.find(place => place.productsId == selectedPlace.value);
							rentAmount = selectedData.rentAmount;
							document.getElementById('amount').value = rentAmount;
							calculateTotal();
						});
					}
				};
				xhr.send();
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

		function calculateTotal() {
			var days = document.getElementById('days').value;
			if (days && rentAmount) {
				var totalAmount = rentAmount * days;
				document.getElementById('total-amount').value = totalAmount;
			}
		}
	</script>

	<!-- js -->
	<script src="../vendors/scripts/core.js"></script>
	<script src="../vendors/scripts/script.min.js"></script>
	<script src="../vendors/scripts/process.js"></script>
	<script src="../vendors/scripts/layout-settings.js"></script>
</body>
</html>
