
<!DOCTYPE html>
<html>
<head>
	<?php include('sidebar.php');

    $delivaryb=$_SESSION['delivaryBoyId'];
     
     $connect = mysqli_connect("localhost", "root", "", );
     mysqli_select_db($connect, "rent_kart");
     $query="SELECT * FROM `delivary_boy` WHERE delivary_boy_Id ='$delivaryb'";
     $result=mysqli_query($connect,$query);
     $row = mysqli_fetch_array($result);
   
    
    
    ?>
	<div class="mobile-menu-overlay"></div>


	<div class="main-container">
    <div class="row">
					<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 mb-30">
						<div class="pd-20 card-box height-100-p">
							<div class="profile-photo"> 
                                <img src="../<?php echo $row['image'] ?>" alt=" " height="160" width="160" class="avatar-photo">
								<div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
									<div class="modal-dialog modal-dialog-centered" role="document">
										<div class="modal-content">
											<div class="modal-body pd-5">
												<div class="img-container">
													<img id="image" src="vendors/images/photo2.jpg" alt="Picture">
												</div>
											</div>
											<div class="modal-footer">
												<input type="submit" value="Update" class="btn btn-primary">
												<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
											</div>
										</div>
									</div>
								</div>
							</div>
							<h5 class="text-center h5 mb-0"><?php echo $row[1];?></h5>
							
							<div class="profile-info">
								<h5 class="mb-20 h5 text-blue">My Details</h5>
								<ul>
									<li>
										<span>Email Address:</span>
										 <?php echo $row[6];?>
									</li>
									<li>
										<span>Phone Number:</span>
										<?php echo $row[5];?>
									</li>
									<li>
										<span>State:</span>
										Kerala
									</li>
									<li>
										<span>Address:</span>
										<?php echo $row[2];?>
									</li>
								</ul>
							</div>
						 
						</div>
					</div>
					 
				</div>
					<div class="collapse collapse-box" id="basic-table" >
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
				<!-- basic table  End -->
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
	<!-- js -->
	<script src="../vendors/scripts/core.js"></script>
	<script src="../vendors/scripts/script.min.js"></script>
	<script src="../vendors/scripts/process.js"></script>
	<script src="../vendors/scripts/layout-settings.js"></script>
</body>
</html>

<style>
    .row {
    background-image: url('../images/images.jpg'); /* Replace with your image path */
    background-size: cover; /* Ensures the image covers the whole page */
    background-position: center; /* Centers the image */
    background-repeat: no-repeat; /* Prevents repeating */
}
</style>