<!DOCTYPE html>
<html>
<head>
    <?php include('sidebar.php') ?>
    <div class="mobile-menu-overlay"></div>

    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">

                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <p class="mb-30"></p>
                        </div>
                    </div><!-- basic table Start -->
                    <div class="pd-20 card-box mb-30">
                        <div class="clearfix mb-20">
                            <div class="pull-left">
                                <h4 class="text-blue h4">Payment Details</h4>
                            </div>
                        </div>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Sl no</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Address</th>
                                    <th scope="col">Phone</th>
                                    <th>Payment</th>
                                </tr>
                            </thead>
                            <?php
                            $connect = mysqli_connect("localhost", "root", "", "");
                            mysqli_select_db($connect, "rent_kart");
                            $query = "SELECT * FROM `delivary_boy` where `status` = 1 ";
                            $result = mysqli_query($connect, $query);
                            $i = 1;
                            ?>

                            <tbody>
                                <?php
                                if (mysqli_num_rows($result) > 0) {
                                    $row_counter = 0; // to keep track of the row number
                                    while ($row = mysqli_fetch_array($result)) {
                                        $row_counter++;
                                ?>
                                        <tr>
                                            <th scope="row"><?php echo $i++; ?></th>
                                            <td><?php echo $row[1]; ?></td>
                                            <td><?php echo $row[2]; ?></td>
                                            <td><?php echo $row[5]; ?></td>

											<?php
$qry = "SELECT * FROM `delivaryandreturn` WHERE delivaryBoyId = '$row[0]' AND payment = 1";
$res = mysqli_query($connect, $qry);
$ro = mysqli_fetch_array($res);

$qry1 = "SELECT * FROM `delivaryandreturn` WHERE delivaryBoyId = '$row[0]' AND payment = 0";
$res1 = mysqli_query($connect, $qry1);
$ro1 = mysqli_fetch_array($res1);
 
if ($ro1) {
    ?>
	 <td><a href="deliveryBoyPay.php?editid=<?php echo $row[0]; ?>"><button class="btn btn-success">Pay</button></a></td>
   
    <?php
} elseif ($ro) { 
    ?>
	<td><button class="btn btn-secondary">Paid</button></td>
    
    <?php
} else { 
    ?>
    <td>No orders</td>
    <?php
}
?>

                                        </tr>
                                <?php
                                    }
                                } else {
                                ?>
                                    <tr>
                                        <td colspan="5" class="text-center">There are no payments done</td>
                                    </tr>
                                <?php } ?>

                            </tbody>
                        </table>
                        <div class="collapse collapse-box" id="basic-table">
                            <div class="code-box">
                                <div class="clearfix">
                                    <a href="javascript:;" class="btn btn-primary btn-sm code-copy pull-left" data-clipboard-target="#basic-table-code"><i class="fa fa-clipboard"></i> Copy Code</a>
                                    <a href="#basic-table" class="btn btn-primary btn-sm pull-right" rel="content-y" data-toggle="collapse" role="button"><i class="fa fa-eye-slash"></i> Hide Code</a>
                                </div>
                                <pre><code class="xml copy-pre" id="basic-table-code">

                                </code></pre>
                            </div>
                        </div>
                    </div>
                    <!-- basic table End -->

                    <div class="collapse collapse-box" id="basic-form1">
                        <div class="code-box">
                            <div class="clearfix">
                                <a href="javascript:;" class="btn btn-primary btn-sm code-copy pull-left" data-clipboard-target="#copy-pre"><i class="fa fa-clipboard"></i> Copy Code</a>
                                <a href="#basic-form1" class="btn btn-primary btn-sm pull-right" rel="content-y" data-toggle="collapse" role="button"><i class="fa fa-eye-slash"></i> Hide Code</a>
                            </div>

                            <form>

                            </form>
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
