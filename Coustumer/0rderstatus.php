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
							<h4 class="text-blue h4">Order details</h4> 
						</div> 
                    </div>
					<table class="table">
						<thead>
							<tr>
								<th scope="col">sl no</th>
								<th scope="col">Product Name</th>
								<th scope="col">Order Number</th>
								<th scope="col">Total Amount</th>
								<th scope="col">Payment Mode</th>
                                <th scope="col">Order Status</th> 
                                <th scope="col">Cancel Order</th> 
                              
							</tr>
						</thead>
                        <?php 
                        $user_id = $_SESSION['userId'];
                        $connect = mysqli_connect("localhost", "root", "", );
                        mysqli_select_db($connect, "rent_kart");
                        $query="SELECT wishlist.totalAmount, products.productName,ordermaster.orderId,ordermaster.paymentMode,ordermaster.OrderStatus
                            FROM wishlist
                            INNER JOIN products ON products.productsId = wishlist.ProductId
                            INNER JOIN ordermaster ON ordermaster.wishlistId = wishlist.wishlistId
                            WHERE wishlist.userId = '$user_id' AND wishlist.status = 1";
                        $result=mysqli_query($connect,$query);
                        $i=1?>
                      <tbody>
    <?php 
    if(mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_array($result)) {
    ?>
            <tr>
                <th scope="row"><?php echo $i++ ?></th>
                <td><?php echo $row['productName'] ?></td>
                <td><?php echo $row['orderId'] ?></td>
                <td><?php echo $row['totalAmount'] ?></td>
                <td>
    <?php if ($row['paymentMode'] == 0) { ?>
        Cash
    <?php } elseif ($row['paymentMode'] == 1) { ?>
        Bank
    <?php } else { ?>
        Other
    <?php } ?>
</td>


            <?php if ($row['OrderStatus']==0) { ?>

                <td>
				 <button class="btn btn-info" >Order Placed</td>
				<td><a href="deleteOrder.php?editid=<?php echo $row['orderId']?>"><button class="btn btn-danger" >Cancel</button></a>
				</td>
                <?php  } elseif ($row['OrderStatus']==1){?>
                    <td><button class="btn btn-warning">Waiting fo delivary </button></td>
					<td><a href="deleteOrder.php?editid=<?php echo $row['orderId']?>"><button class="btn btn-danger" >Cancel</button></a>
					</td>
                    <?php  } elseif ($row['OrderStatus']==2){?>
                    <td ><button class="btn btn-secondary">Ready To delivary </button></td>
					<td><a href="deleteOrder.php?editid=<?php echo $row['orderId']?>"><button class="btn btn-danger" >Cancel</button></a>
					</td>
					<?php  } elseif ($row['OrderStatus']==3){?>
						
						<td ><button  class="btn btn-success">delivared  </button></td>
						<td>Not available</td>
						<?php  } elseif ($row['OrderStatus']==4){?>
						
						<td ><button  class="btn btn-danger">Prepare to returned</button></td>
						<td>Not available</td>
						<?php  } elseif ($row['OrderStatus']==5){?>
						
						<td ><button  class="btn btn-secondary">Product returned</button></td>
						<td>Not available</td>
						<?php  } elseif ($row['OrderStatus']==6){?>
						
						<td ><button  class="btn btn-secondary">Product returned</button></td>
						<td>Not available</td>
                    <?php } ?>
               
          
           
                        </tr>
    <?php 
        }
    } else {
    ?>
        <tr>
            <td colspan="8" class="text-center">There is no Order done</td>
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