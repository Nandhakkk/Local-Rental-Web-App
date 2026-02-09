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
					</div><!-- basic table  Start -->
				<div class="pd-20 card-box mb-30">
					<div class="clearfix mb-20">
						<div class="pull-left">
							<h4 class="text-blue h4">shop details</h4> 
						</div> 
                    </div>
					<table class="table">
						<thead>
							<tr>
								<th scope="col">sl no</th>
								<th scope="col">Shop Owner Name</th>
								<th scope="col">PhoneNumber</th>
								<th scope="col">Address</th>  
                                <th scope="col">UserName</th>
								<th scope="col">Password</th> 
                                <th scope="col">action</th>
							</tr>
						</thead>
                        <?php 
                        $connect = mysqli_connect("localhost", "root", "", );
                        mysqli_select_db($connect, "rent_kart");
                        $query="SELECT * FROM `shopowner`";
                        $result=mysqli_query($connect,$query);
                        $i=1?>
                      <tbody>
    <?php 
    if(mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_array($result)) {
    ?>
            <tr>
                <th scope="row"><?php echo $i++ ?></th>
                <td><?php echo $row['shopOwnername'] ?></td>
                <td><?php echo $row['phnone_no'] ?></td>
                <td><?php echo $row['shopOwnerAddress'] ?></td>
                <td><?php echo $row['UserName'] ?></td>
                <td><?php echo $row['password'] ?></td>
                 <td>
                    <a href="editshopOwner.php?editid=<?php echo $row['ShopOwnerId']; ?>"><button class="btn btn-primary">Edit</button></a>
                    <a href="deleteshop.php?editid=<?php echo $row['ShopOwnerId']; ?>"><button class="btn btn-danger">Delete</button></a>
                </td>
            </tr>
    <?php 
        }
    } else {
    ?>
        <tr>
            <td colspan="8" class="text-center">There is no shop added</td>
        </tr>
    <?php } ?>
</tbody>

					</table>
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