<?php
$editid=$_GET['editid'];
$name=$_POST['Productname'];
$shop=$_POST['shop'];
$Category=$_POST['Category'];
$Productname=$_POST['Productname'];
$Rent=$_POST['Rent'];
$Remarks=$_POST['Remarks'];
$target_did="../upload/";
$target_file=$target_did.basename($_FILES['upload']['name']);
move_uploaded_file($_FILES['upload']['tmp_name'],$target_file);



$connect = mysqli_connect("localhost", "root", "", );
mysqli_select_db($connect, "rent_kart");
$query="UPDATE `products` SET `fkShopId`='$shop',`catId`='$Category',`productName`='$name',`productImage`='$target_file',`rentAmount`='$Rent',`remarks`='$Remarks' WHERE `productsId`='$editid'";
$result=mysqli_query($connect,$query);
if ($result == true) {
    echo "<script>
    alert('products Updated successfully');
    window.location.href = 'ViewProduct.php';
  </script>";
  
} else {
    echo "<script>
    alert('Error updating data');
    window.location.href = 'ViewProduct.php';
  </script>";
}