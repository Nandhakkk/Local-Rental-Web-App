<?php
$editid=$_GET['deleteid'];
$connect = mysqli_connect("localhost", "root", "", );
mysqli_select_db($connect, "rent_kart");
$query="DELETE FROM `category`  where `catId` ='$editid'";
$result=mysqli_query($connect,$query);

if ($result == true) {
    echo "<script>
    alert('category deleted successfully');
    window.location.href = 'viewcategory.php';
  </script>";
  
} else {
    echo "<script>
    alert('Error updating data');
    window.location.href = 'viewcategory.php';
  </script>";
}


?>