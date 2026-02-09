<?php
session_start();

$user_id = $_SESSION['userId'];

$wishid= $_POST['wishid'];



$connect = mysqli_connect("localhost", "root", "", );
mysqli_select_db($connect, "rent_kart");
$totalAmount =$_POST['total_amount'];
$Paymentmode=$_POST['Paymentmode'];
$days=$_POST['days'];
$FromDate=$_POST['FromDate'];


$query="INSERT INTO `ordermaster`(`orderNo`, `totalAmount`, `paymentMode`, `OrderStatus`, `toDate`,`wishlistId`) 
VALUES ('','$totalAmount','$Paymentmode','0','0000-00-00','$wishid')";
$result=mysqli_query($connect,$query);

if ($result == true) {


    $qry =" UPDATE `wishlist` SET  `days`='$days',`totalAmount`='$totalAmount',`FromDate`='$FromDate',`status`='1' WHERE  `wishlistId` ='$wishid' ";
    $result=mysqli_query($connect,$qry);

    
    
    echo "<script>
    alert('Ordered successfully');
    window.location.href = 'Wishlist.php';
  </script>";
} else {
    echo "<script>
    alert('Error inserting data');
    window.location.href = 'Wishlist.php';
  </script>";
}
