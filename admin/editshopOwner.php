<?php
$editid=$_GET['editid'];
$con=mysqli_connect("localhost","root","");
mysqli_select_db($con,"rent_kart");
$select="SELECT * FROM `shopowner` WHERE ShopOwnerId ='$editid'";
$re=mysqli_query($con,$select);
$ro=mysqli_fetch_array($re);

 

?>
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
                        <h4 class="text-blue h4">Shop adding Forms</h4>
                        <p class="mb-30"></p>
                    </div>
                </div>
                

                
					<form action="EditstoringShopOwner.php?editid=<?php echo $ro[0]?>" method="post" enctype="multipart/form-data">
                   
					 
 

                        
						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Name</label>
							<div class="col-sm-12 col-md-10">
								<input class="form-control" type="text" name="name" placeholder="Enter your Name" value="<?php  echo $ro[1];?>" required>
							</div>
						</div>
                        <div class="form-group row">
                             <label class="col-sm-12 col-md-2 col-form-label">Phone Number</label>
                              <div class="col-sm-12 col-md-10">
                                  <input class="form-control" type="tel" name="phonenumber" placeholder="Enter your Phone Number" required pattern="^\d{10}$" inputmode="numeric" title="Please enter a valid 10-digit Phone number" value="<?php echo $ro[3]?>">
                             </div>
                        </div>

                        <div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Address</label>
							<div class="col-sm-12 col-md-10">
								<input class="form-control" type="text" name="address" placeholder="Enter your Address" value=" <?php echo $ro[2]?>" required>
							</div>
						</div>   
                      

							
						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">User Name</label>
							<div class="col-sm-12 col-md-10">
								<input class="form-control" type="text" name= "UserName" placeholder="Enter time of opening and closing" value="<?php echo $ro[4]?>" required>
							</div>
						</div> 
                        <div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Passwod</label>
							<div class="col-sm-12 col-md-10">
								<input class="form-control" type="text" name= "Passwod" placeholder="Enter time of opening and closing" value="<?php echo $ro[5]?>" required>
							</div>
						</div>
                        
                        <div class="form-group row text-center">
    <div class="col-sm-12 col-md-10 offset-md-1">
        <input class="form-control btn btn-primary" type="submit" value="submit">
    </div>
</div>

					</form>
					<div class="collapse collapse-box" id="basic-form1" >
						<div class="code-box">
							<div class="clearfix">
								<a href="javascript:;" class="btn btn-primary btn-sm code-copy pull-left"  data-clipboard-target="#copy-pre"><i class="fa fa-clipboard"></i> Copy Code</a>
								<a href="#basic-form1" class="btn btn-primary btn-sm pull-right" rel="content-y"  data-toggle="collapse" role="button"><i class="fa fa-eye-slash"></i> Hide Code</a>
							</div>
							
<form>
						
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
        xhr.open('GET', 'get_edit_places.php?district_id=' + districtId, true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200) {
                var response = JSON.parse(xhr.responseText);
                var placeDropdown = document.getElementById('place-dropdown');
                placeDropdown.innerHTML = '<option selected="">Choose...</option>'; 

                if (response.length > 0) {
                    response.forEach(function(place) {
                        var option = document.createElement('option');
                        option.value = place.placeid;
                        option.textContent = place.PlaceName;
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
	<!-- js -->
	<script src="../vendors/scripts/core.js"></script>
	<script src="../vendors/scripts/script.min.js"></script>
	<script src="../vendors/scripts/process.js"></script>
	<script src="../vendors/scripts/layout-settings.js"></script>
</body>
</html>