<!DOCTYPE html>
<html lang="en">
<head>
    <?php include('sidebar.php'); ?>
    <div class="mobile-menu-overlay"></div>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <p class="mb-30"></p>
                        </div>
                    </div>

                    <div class="pd-20 card-box mb-30">
                        <div class="clearfix mb-20">
                            <div class="pull-left">
                                <h4 class="text-blue h4">DeliveryBoy</h4>
                            </div>
                        </div>

                        <?php 
    // Connect to the database
    $connect = mysqli_connect("localhost", "root", "", "rent_kart");
    $query = "SELECT * FROM `delivary_boy`";
    $result = mysqli_query($connect, $query);
    $i = 1;
?>
<div class="row">
    <?php 
    if(mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_array($result)) {
    ?>
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="../<?php echo $row['image'];?>" class="card-img-top" alt="Delivery Boy Image" height="200">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $row[1]; ?></h5>
                    <p class="card-text"><strong>Address:</strong> <?php echo $row[2]; ?></p>
                    <p class="card-text"><strong>Phone Number:</strong> <?php echo $row[5]; ?></p>
                    <p class="card-text"><strong>Email:</strong> <?php echo $row[6]; ?></p>
                    <form action="Deactivate.php" method="get">
                        <input type="hidden" name="id" value="<?php echo $row[0]; ?>">
                        <input type="hidden" name="new_status" value="<?php echo $row['status'] == 1 ? 0 : 1; ?>">
                        <button type="submit" class="btn <?php echo $row['status'] == 1 ? 'btn-success' : 'btn-danger'; ?>">
                            <?php echo $row['status'] == 1 ? 'Active' : 'Deactive'; ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    <?php 
        }
    } else {
    ?>
        <div class="col-12 text-center">
            <p>There are no delivery boys added.</p>
        </div>
    <?php } ?>
</div>

                    </div> <!-- End of card-box -->
                </div> <!-- End of card-box -->
            </div> <!-- End of min-height-200px -->
        </div> <!-- End of pd-ltr-20 -->
    </div> <!-- End of main-container -->

    <!-- JS Scripts -->
    <script src="../vendors/scripts/core.js"></script>
    <script src="../vendors/scripts/script.min.js"></script>
    <script src="../vendors/scripts/process.js"></script>
    <script src="../vendors/scripts/layout-settings.js"></script>
</body>
</html>
