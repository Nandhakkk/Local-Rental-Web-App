<?php 
session_start();
$id = $_GET['editid'];

 

$connect = mysqli_connect("localhost", "root", "", );
mysqli_select_db($connect, "rent_kart");
  
$Did = $_SESSION["delivaryBoyId"];
 

$query="UPDATE `ordermaster` SET `OrderStatus`='2',`delivary_boy_Id`='$Did' WHERE `orderId`='$id' ";
$result=mysqli_query($connect,$query);

if ($result == true) {
    echo "<script>
    alert('Delivary Duty Accepted');
    window.location.href = 'OrderDetails.php';
  </script>";
} else {
    echo "<script>
    alert('Error inserting data');
    window.location.href = 'OrderDetails.php';
  </script>";
}
