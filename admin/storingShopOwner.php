<?php
$connect = mysqli_connect("localhost", "root", "", "rent_kart");

if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}

$name = mysqli_real_escape_string($connect, $_POST['name']);
$address = mysqli_real_escape_string($connect, $_POST['address']);
$phno = mysqli_real_escape_string($connect, $_POST['phonenumber']);
$UserName = mysqli_real_escape_string($connect, $_POST['UserName']);
$PassWord = mysqli_real_escape_string($connect, $_POST['PassWord']);
 
$check_query = "SELECT * FROM `shopowner` WHERE `UserName` = '$UserName'";
$check_result = mysqli_query($connect, $check_query);

if (mysqli_num_rows($check_result) > 0) {
 
    echo "<script>
    alert('Error: Username already exists. Please choose a different username.');
    window.location.href = 'addShopOwnerForm.php';
    </script>";
} else { 
    
    $query = "INSERT INTO `shopowner` (`shopOwnername`, `shopOwnerAddress`, `phnone_no`, `UserName`, `password`) 
              VALUES ('$name', '$address', '$phno', '$UserName', '$PassWord')";

    $result = mysqli_query($connect, $query);

    if ($result) {
        echo "<script>
        alert('Shop Owner inserted successfully');
        window.location.href = 'addShopOwnerForm.php';
        </script>";
    } else {
        echo "<script>
        alert('Error inserting data: " . mysqli_error($connect) . "');
        window.location.href = 'addShopOwnerForm.php';
        </script>";
    }
}

mysqli_close($connect);
?>
