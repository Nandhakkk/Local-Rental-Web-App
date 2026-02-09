<?php
    $connect = mysqli_connect("localhost", "root", "", );
    mysqli_select_db($connect, "rent_kart");
    $id = $_GET['editid'];

    $qry = "SELECT * FROM `delivaryandreturn` where delivaryBoyId='$id' ";
    
    $re = mysqli_query($connect, $qry);
    $rowcount = mysqli_num_rows($re);
  if($rowcount > 0){

    $query = "SELECT delivaryandreturn.*,delivary_boy.delivary_boy_Name, delivary_boy.delivary_boy_Id FROM `delivaryandreturn`

INNER JOIN delivary_boy on delivaryandreturn.delivaryBoyId = delivary_boy.delivary_boy_Id

WHERE delivaryBoyId =$id and payment =0";


    $result = mysqli_query($connect, $query);
    $row    = mysqli_fetch_array($result);

    $rowcount = mysqli_num_rows($result);

// The user is logged in, you can continue with the rest of the code
?><!DOCTYPE html>
<html>
<head>
	<?php include 'sidebar.php'?>
	<div class="mobile-menu-overlay"></div>

	<div class="main-container">
		<div class="pd-ltr-20 xs-pd-20-10">
			<div class="min-height-200px">

                <div class="pd-20 card-box mb-30">
					<div class="clearfix">
						<div class="pull-left">
							<h4 class="text-blue h4">Payment</h4>
							<p class="mb-30"></p>
						</div>
					</div>
					<form action="delivaryboyPayment.php?boyid=<?php echo $row['delivary_boy_Id'] ?>" method="post" >

                       <div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Name</label>
							<div class="col-sm-12 col-md-10">
								<input class="form-control" type="text" name= "category"placeholder="Enter the category" value="<?php echo $row['delivary_boy_Name'] ?>" readonly >
							</div>
						</div>
                        <div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">tnumber of delivery/return</label>
							<div class="col-sm-12 col-md-10">
								<input class="form-control" type="text" name= "category"placeholder="Enter the category" value ="<?php echo $rowcount; ?>" readonly>
							</div>
						</div>
                        <div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Date</label>
							<div class="col-sm-12 col-md-10">
								<input class="form-control" type="Date" name= "date"placeholder="Enter the amount">
							</div>
						</div>
                        <div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Payment</label>
							<div class="col-sm-12 col-md-10">
								<input class="form-control" type="text" name= "amount"placeholder="Enter the amount">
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
	<!-- js -->
	<script src="../vendors/scripts/core.js"></script>
	<script src="../vendors/scripts/script.min.js"></script>
	<script src="../vendors/scripts/process.js"></script>
	<script src="../vendors/scripts/layout-settings.js"></script>
</body>
</html>
  <?php } else{?>
    <!DOCTYPE html>
<html>
<head>
	<?php include 'sidebar.php'?>
	<div class="mobile-menu-overlay"></div>

	<div class="main-container">
		<div class="pd-ltr-20 xs-pd-20-10">
			<div class="min-height-200px">

                <div class="pd-20 card-box mb-30">
					<div class="clearfix">
						<div class="pull-left">
							<h4 class="text-blue h4">Payment</h4>
							<p class="mb-30"></p>
						</div>
					</div>
					<form action="delivaryboyPayment.php " method="post" >

                    <p>There is no delivery Done</p>
                       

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
	<!-- js -->
	<script src="../vendors/scripts/core.js"></script>
	<script src="../vendors/scripts/script.min.js"></script>
	<script src="../vendors/scripts/process.js"></script>
	<script src="../vendors/scripts/layout-settings.js"></script>
</body>
</html><?php }?>