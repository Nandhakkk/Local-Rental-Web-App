<?php
$editid=$_GET['editid'];

$cat=$_POST['category'];

$connect = mysqli_connect("localhost", "root", "", );
mysqli_select_db($connect, "rent_kart");
$query="UPDATE `category` SET `category`='$cat' WHERE `catId`='$editid'";
$result=mysqli_query($connect,$query);
if ($result == true) {
    echo "<script>
    alert('category Updated successfully');
    window.location.href = 'viewcategory.php';
  </script>";
  
} else {
    echo "<script>
    alert('Error updating data');
    window.location.href = 'viewcategory.php';
  </script>";
}