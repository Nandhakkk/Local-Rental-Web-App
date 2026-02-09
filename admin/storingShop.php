<?php

$connect = mysqli_connect("localhost", "root", "", );
mysqli_select_db($connect, "rent_kart");
$name=$_POST['name'];
$place=$_POST['place'];
$address=$_POST['address'];
$phno=$_POST['phonenumber'];$Opening = $_POST['Opening'];
$Closing = $_POST['Closing'];
 
$opcl = $Opening . ' to ' . $Closing;

$district=$_POST['district'];
$shopowner=$_POST['shopowner'];
$target_did="../upload/";
$target_file=$target_did.basename($_FILES['upload']['name']);
move_uploaded_file($_FILES['upload']['tmp_name'],$target_file);

$query="INSERT INTO `shop`( `ShopDetails`, `PhNo`, `address`, `opcl`, `placeId`,`image`,`ShopOwnerId`) VALUES ('$name','$phno','$address','$opcl','$place','$target_file','$shopowner')";
$result=mysqli_query($connect,$query);
if ($result == true) {
    echo "<script>
    alert('shop inserted successfully');
    window.location.href = 'addShopForm.php';
  </script>";
} else {
    echo "<script>
    alert('Error inserting data');
    window.location.href = 'addShopForm.php';
  </script>";
}
