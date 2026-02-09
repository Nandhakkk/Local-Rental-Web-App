<?php
$editid=$_GET['editid'];
$connect = mysqli_connect("localhost", "root", "", );
mysqli_select_db($connect, "rent_kart");
$query="DELETE FROM `products` where `productsId`= '$editid'";

$result=mysqli_query($connect,$query);

if ($result == true) {
    echo "<script>
    alert('Products Deleted successfully');
    window.location.href = 'ViewProduct.php';
  </script>";
  
} else {
    echo "<script>
    alert('Error updating data');
    window.location.href = 'ViewProduct.php';
  </script>";
}


?>