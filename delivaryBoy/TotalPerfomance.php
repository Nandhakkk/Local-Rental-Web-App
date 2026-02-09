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
							<h4 class="text-blue h4">Delivery details</h4> 
						</div> 
                    </div>
					<table class="table">
						<thead>
							<tr>
								<th scope="col">sl no</th>
								 
								<th scope="col">Order Number</th>
                                <th scope="col">Delivary Date</th>  
                                <th scope="col">Status</th> 
                              
							</tr>
						</thead>
                        <?php 

                                $did = $_SESSION["delivaryBoyId"];

                        $connect = mysqli_connect("localhost", "root", "", );
                        mysqli_select_db($connect, "rent_kart");
                        $query="SELECT ordermaster.toDate,delivaryandreturn.deliverdOrReturn,delivaryandreturn.orderId,wishlist.FromDate 
                        FROM delivaryandreturn 
                        INNER JOIN ordermaster ON ordermaster.orderId = delivaryandreturn.orderId
                        INNER JOIN wishlist ON wishlist.wishlistId = ordermaster.wishlistId 
                            WHERE delivaryandreturn.delivaryBoyId= $did";
                 $result=mysqli_query($connect,$query);
                        $i=1?>
                      <tbody>
    <?php 
    if(mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_array($result)) {
    ?>
            <tr>
                <th scope="row"><?php echo $i++ ?></th>
				<td><?php echo $row['orderId'] ?></td>
				<td><?php if ($row['deliverdOrReturn']==2)
                {
                 echo $row['toDate'];
                }
                elseif ($row['deliverdOrReturn']==1)
                {
                    echo $row['FromDate'];
                }
                  ?></td> 
               
<?php if ($row['deliverdOrReturn']==1) {     ?>    
<td>
     
        <button class="btn btn-success" type="button">Deliverd</button>
    
</td>

<?php } elseif ($row['deliverdOrReturn']==2) {     ?>    
<td>
        <button class="btn btn-secondary" type="button">Return</button>
   
</td>
<?php }?>

 
                        </tr>
    <?php 
        }
    } else {
    ?>
        <tr>
            <td colspan="8" class="text-center">There is no Delivery Happend</td>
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