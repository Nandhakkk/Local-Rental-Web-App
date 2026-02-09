<?php     
    $wishlistId = $_GET['wishlistId'];

    $connect = mysqli_connect("localhost", "root", "", "rent_kart");
    $query = "SELECT wishlist.*, products.* FROM `wishlist` 
              INNER JOIN products ON products.productsId = wishlist.ProductId
              WHERE wishlistId = '$wishlistId'";
    $result = mysqli_query($connect, $query);
    $row = mysqli_fetch_array($result);
    if($row['limit']==0)
    { echo "<script>
        alert('product not available');
        window.location.href = 'Wishlist.php';
      </script>";
    }
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    <?php include('sidebar.php'); ?>
</head>
<body>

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

                    <form action="Paymentstoring.php" method="post" id="payment-form">
                        <input type="hidden" name="wishid" value="<?php echo $row['wishlistId']; ?>">

                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Amount (per day)</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" type="text" name="totalAmount" value="<?php echo $row['rentAmount']; ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label" for="days">Days</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" type="number" name="days" id="days" placeholder="Enter number of Days" required min="1">
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label" for="FromDate">From Date</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" type="date" name="FromDate" id="FromDate" required min="<?php echo date('Y-m-d'); ?>">
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label" for="total-amount">Total Amount</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" type="text" name="total_amount" id="total-amount" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Payment Mode</label>
                            <div class="col-sm-12 col-md-10">
                                <select id="place-dropdown" name="Paymentmode" class="custom-select col-12" required>
                                    <option value="" selected>Choose...</option>
                                    <option value="0">Cash</option>
                                    <option value="1">Bank</option>
                                </select>
                            </div>
                        </div>

                        <!-- Bank Payment Details Popup -->
                        <div id="bank-payment-popup" style="display:none; padding: 20px; border: 1px solid #ccc; background-color: #f9f9f9; margin-top: 20px;">
                            <h5>Bank Payment Details</h5>
                            <div class="form-group row">
                                <label class="col-sm-12 col-md-2 col-form-label">Bank Name</label>
                                <div class="col-sm-12 col-md-10">
                                    <input class="form-control" type="text" name="bankName" placeholder="Enter Bank Name">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-12 col-md-2 col-form-label">Transaction ID</label>
                                <div class="col-sm-12 col-md-10">
                                    <input class="form-control" type="text" name="transactionId" placeholder="Enter Transaction ID">
                                </div>
                            </div>

                            <div class="form-group row text-center">
                                <div class="col-sm-12 col-md-10 offset-md-1">
                                    <button type="button" class="btn btn-danger" onclick="closePopup()">Close</button>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row text-center">
                            <div class="col-sm-12 col-md-10 offset-md-1">
                                <input class="form-control btn btn-primary" type="submit" value="Submit">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var rentAmount = <?php echo $row['rentAmount']; ?>;

            document.getElementById("payment-form").addEventListener("submit", function (event) {
                if (!validateAndCalculate()) {
                    event.preventDefault();
                }
            });

            document.getElementById("place-dropdown").addEventListener("change", function () {
                checkPaymentMode();
            });

            document.getElementById("days").addEventListener("input", function () {
                calculateTotal();
            });

            function checkPaymentMode() {
                var paymentMode = document.getElementById("place-dropdown").value;
                var bankPopup = document.getElementById("bank-payment-popup");

                if (paymentMode == "1") {
                    bankPopup.style.display = "block";
                } else {
                    bankPopup.style.display = "none";
                }
            }

            function closePopup() {
                document.getElementById("bank-payment-popup").style.display = "none";
            }

            function calculateTotal() {
                var days = document.getElementById('days').value;
                if (days > 0) {
                    var totalAmount = rentAmount * days;
                    document.getElementById('total-amount').value = totalAmount;
                } else {
                    document.getElementById('total-amount').value = "";
                }
            }

            function validateAndCalculate() {
                var days = document.getElementById("days").value.trim();
                var fromDate = document.getElementById("FromDate").value.trim();
                var paymentMode = document.getElementById("place-dropdown").value;
                var totalAmount = document.getElementById("total-amount").value.trim();
                var transactionId = document.querySelector("input[name='transactionId']").value.trim();
                
                var transactionId = document.querySelector("input[name='bankName']").value.trim();

               
                if (paymentMode == "1" && !transactionId) {
                    alert("Please enter a valid Bank Name And Transaction ID for bank payments.");
                    return false;
                }

                return true;
            }
        });
    </script>
</body>
</html>

