<?php
session_start();

$user_id = $_SESSION['userId'];

$connect = mysqli_connect("localhost", "root", "", );
mysqli_select_db($connect, "rent_kart");
$date=$_POST['date'];
$Category=$_POST['place'];
$shop=$_POST['place'];
$productId=$_POST['district'];
$rating=$_POST['rating']; 
$feedback=$_POST['feedback']; 
$query="INSERT INTO `rating`(`date`, `fkUserId`, `fkShopId`, `productId`, `rating`, `feedback`)
 VALUES ('$date','$user_id','$shop','$productId','$rating','$feedback')";
$result=mysqli_query($connect,$query);

if ($result == true) {
    echo "<script>
    alert('Rated successfully');
    window.location.href = 'Rating.php';
  </script>";
} else {
    echo "<script>
    alert('Error inserting data');
    window.location.href = 'Rating.php';
  </script>";
}
