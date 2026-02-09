<?php 
session_start();
$id = $_GET['editid'];

 

$connect = mysqli_connect("localhost", "root", "", );
mysqli_select_db($connect, "rent_kart");
  
$Did = $_SESSION["delivaryBoyId"];
 

$query="UPDATE `ordermaster` SET `OrderStatus`='3',`delivary_boy_Id`='$Did' WHERE `orderId`='$id' ";
$result=mysqli_query($connect,$query);

if ($result == true) {

   $qry = "INSERT INTO `delivaryandreturn`( `delivaryBoyId`, `deliverdOrReturn`, `orderId`)
    VALUES ('$Did','1','$id')";
   
   
    $result=mysqli_query($connect,$qry);

    echo "<script>
    alert('Order Deliverd successfully');
    window.location.href = 'DeliveryDetails.php';
  </script>";
} else {
    echo "<script>
    alert('Error inserting data');
    window.location.href = 'DeliveryDetails.php';
  </script>";
}
