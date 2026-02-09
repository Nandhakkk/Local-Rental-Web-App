<?php

$connect = mysqli_connect("localhost", "root", "", );
mysqli_select_db($connect, "rent_kart");
$amount=$_POST['amount'];
$bid=$_GET['boyid']; 
$date=$_POST['date'];

$query="INSERT INTO `payment`(`delivery_boy_id`, `amount`,`date`)
 VALUES ('$bid','$amount','$date')";

 $result=mysqli_query($connect,$query);
if ($result == true) {


   $qry="UPDATE `delivaryandreturn` SET `payment`='1' WHERE `delivaryBoyId`='$bid'";
   $re=mysqli_query($connect,$qry);
   
   echo $re;
     echo "<script>
     alert('Paid successfully');
     window.location.href = 'DeliveryBoyPayment.php';
   </script>";
 } 
else {
     echo "<script>
     alert('Error inserting data');
     window.location.href = 'DeliveryBoyPayment.php';
   </script>";
 }
