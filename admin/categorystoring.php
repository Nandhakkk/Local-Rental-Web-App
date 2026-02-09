<?php

$connect = mysqli_connect("localhost", "root", "", );
mysqli_select_db($connect, "rent_kart");
$category =$_POST['category'];
$query= "INSERT INTO `category`(`category`) VALUES ('$category')";
$result=mysqli_query($connect,$query);
if ($result == true) {
    echo "<script>
    alert('category updated successfully');
    window.location.href = 'addcategory.php';
  </script>";
} else {
    echo "<script>
    alert('Error inserting data');
    window.location.href = 'addcategory.php';
  </script>";
}