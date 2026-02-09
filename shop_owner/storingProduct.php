<?php

$connect = mysqli_connect("localhost", "root", "", );
mysqli_select_db($connect, "rent_kart");
$shop=$_POST['shop'];
$Category=$_POST['Category'];
$Productname=$_POST['Productname'];
$Rent=$_POST['Rent'];
$Remarks=$_POST['Remarks'];
$limit=$_POST['limit'];
$target_did="../upload/";
$target_file=$target_did.basename($_FILES['upload']['name']);
move_uploaded_file($_FILES['upload']['tmp_name'],$target_file);

$query="INSERT INTO `products`(`fkShopId`, `catId`, `productName`, `productImage`, `rentAmount`, `remarks`, `limit`) VALUES ('$shop','$Category','$Productname','$target_file','$Rent','$Remarks','$limit')";
$result=mysqli_query($connect,$query);
if ($result == true) {
    echo "<script>
    alert('products inserted successfully');
    window.location.href = 'addProduct.php';
  </script>";
} else {
    echo "<script>
    alert('Error inserting data');
    window.location.href = 'addProduct.php';
  </script>";
}
