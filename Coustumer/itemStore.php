<?php
session_start();

$user_id = $_SESSION['userId'];

$connect = mysqli_connect("localhost", "root", "", );
mysqli_select_db($connect, "rent_kart");
$ProductId=$_POST['place'];
// $days=$_POST['days'];
// $total_amount=$_POST['total_amount'];
// // $productId=$_POST['district'];
// $FromDate=$_POST['FromDate'];
 
 

$query="INSERT INTO `wishlist`(`ProductId`,`userId`,`days`, `totalAmount`,`FromDate`)
 VALUES ( '$ProductId','$user_id','0','0','0000-00-00')";
$result=mysqli_query($connect,$query);

if ($result == true) {
    echo "<script>
    alert('Wishlist Added successfully');
    window.location.href = 'home.php';
  </script>";
} else {
    echo "<script>
    alert('Error inserting data');
    window.location.href = 'RentingDetails.php';
  </script>";
}
