<?php
$editid=$_GET['editid'];
$con=mysqli_connect("localhost","root","");
mysqli_select_db($con,"rent_kart");
$select="SELECT products.productName,products.productsId, products.productImage, products.rentAmount, products.remarks, category.category,category.catId, shop.shopDetails,shop.shopId,shop.address
          FROM products
          INNER JOIN shop ON products.fkShopId = shop.shopId
          INNER JOIN category ON products.catId = category.catId WHERE products.productsId ='$editid'";
$re=mysqli_query($con,$select);
$ro=mysqli_fetch_array($re);

 

?><!DOCTYPE html>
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
							<h4 class="text-blue h4">Edit Product Forms</h4>
							<p class="mb-30"></p>
						</div>
					</div>
					<form action="EditstoringProduct.php?editid=<?php echo $ro['productsId']?>" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
					<label class="col-sm-12 col-md-2 col-form-label">Shop</label>
<div class="col-sm-12 col-md-10">
    <select name="shop" id="district" class="custom-select col-12"required >
        <?php 
        $connect = mysqli_connect('localhost', 'root', '', 'rent_kart');
        $query = "SELECT * FROM `shop` ";
        $result = mysqli_query($connect, $query);
        ?>
        <option selected="" value="<?php echo $ro['shopId'];?>" hidden> <?php echo $ro['shopDetails'];  ?> - <?php  echo $ro['address'];?></option>
        <?php while($row = mysqli_fetch_array($result)) { ?>
            <option value="<?php echo $row[0]; ?>"><?php echo $row[6];  ?> - <?php  echo $row[1];  ?></option>
        <?php } ?>
    </select>
</div>
</div>


<div class="form-group row">
					<label class="col-sm-12 col-md-2 col-form-label">Category</label>
<div class="col-sm-12 col-md-10">
    <select name="Category" id="district" class="custom-select col-12" required>
        <?php 
        $connect = mysqli_connect('localhost', 'root', '', 'rent_kart');
        $query = "SELECT * FROM `category`";
        $result = mysqli_query($connect, $query);
        ?>
        <option selected="" value="<?php echo $ro['catId'];?>" hidden> <?php echo $ro['category'];  ?></option>
        
        <?php while($row = mysqli_fetch_array($result)) { ?>
            <option value="<?php echo $row[0]; ?>"><?php echo $row[1];  ?></option>
        <?php } ?>
    </select>
</div>
</div>             
						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Product Name</label>
							<div class="col-sm-12 col-md-10">
                            <input class="form-control" type="text" name="Productname" value ="<?php echo $ro['productName']; ?>" required>
                            </div>
						</div>
                        <div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Image</label>
							<div class="col-sm-12 col-md-10">
								<input class="form-control" type="file" name="upload" placeholder=""   >
							</div>
						</div>
                        <div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Rent Amount</label>
							<div class="col-sm-12 col-md-10">
								<input class="form-control" type="number" name= "Rent" value="<?php echo $ro['rentAmount']?>" required>
							</div>
						</div>
                        <div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Remarks</label>
							<div class="col-sm-12 col-md-10">
								<input class="form-control" type="text" name="Remarks" value="<?php echo $ro['remarks']?>" required>
							</div>
						</div>   
                        <div class="form-group row">
							
							<div class="col-sm-12 col-md-10">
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