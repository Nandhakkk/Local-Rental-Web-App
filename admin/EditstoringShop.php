<?php
$editid = $_GET['editid'];

// Get form data
$name = $_POST['name'];
$phonenumber = $_POST['phonenumber'];
$address = $_POST['address'];
$place = $_POST['place'];
$opcl = $_POST['opcl'];
$district = $_POST['district'];  
 
$target_did = "../upload/";
 
$connect = mysqli_connect("localhost", "root", "", "rent_kart");
if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}

 
$target_file = isset($_FILES['upload']['name']) ? $target_did . basename($_FILES['upload']['name']) : null;

 
if ($target_file && $_FILES['upload']['error'] == 0) {
    if (move_uploaded_file($_FILES['upload']['tmp_name'], $target_file)) {
 
        $imagePath = $target_file;
    } else {
        echo "Error uploading file.";
        exit;
    }
} else {
     
    $imagePath = $_POST['current_image'];
}
 
$query = "UPDATE `shop` SET 
          `ShopDetails` = '$name', 
          `PhNo` = '$phonenumber', 
          `address` = '$address', 
          `opcl` = '$opcl', 
          `placeId` = '$place', 
          `image` = '$imagePath' 
          WHERE `shopId` = '$editid'";

$result = mysqli_query($connect, $query);

if ($result) {
    echo "<script>
    alert('shop Updated successfully');
    window.location.href = 'viewshop.php';
    </script>";
} else {
    echo "<script>
    alert('Error updating data');
    window.location.href = 'viewshop.php';
    </script>";
}

// Close the database connection
mysqli_close($connect);
?>
