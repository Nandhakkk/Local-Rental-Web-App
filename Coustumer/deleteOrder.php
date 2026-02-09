<?php
$editid=$_GET['editid'];
$connect = mysqli_connect("localhost", "root", "", );
mysqli_select_db($connect, "rent_kart");

$query="DELETE FROM `ordermaster` WHERE `orderId`= '$editid'";

$result=mysqli_query($connect,$query);

if ($result == true) {
    echo "<script>
    alert('Order canceled successfully');
    window.location.href = '0rderstatus.php';
  </script>";
  
} else {
    echo "<script>
    alert('Error updating data');
    window.location.href = '0rderstatus.php';
  </script>";
}


?>