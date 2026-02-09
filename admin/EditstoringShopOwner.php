<?php
$editid = $_GET['editid'];

// Get form data
$name = $_POST['name'];
$phonenumber = $_POST['phonenumber'];
$address = $_POST['address'];
$UserName = $_POST['UserName'];
$Passwod = $_POST['Passwod']; 
 
 
$connect = mysqli_connect("localhost", "root", "", "rent_kart");
if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}

 
 
$query = "UPDATE `shopowner` SET 
          `shopOwnername` = '$name', 
          `phnone_no` = '$phonenumber', 
          `shopOwnerAddress` = '$address', 
          `UserName` = '$UserName', 
          `password` = '$Passwod'
          WHERE `ShopOwnerId` = '$editid'";

$result = mysqli_query($connect, $query);

if ($result) {
    echo "<script>
    alert('shop Updated successfully');
    window.location.href = 'viewshopOwner.php';
    </script>";
} else {
    echo "<script>
    alert('Error updating data');
    window.location.href = 'viewshopOwner.php';
    </script>";
}

// Close the database connection
mysqli_close($connect);
?>
