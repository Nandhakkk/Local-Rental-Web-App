<?php
 
$connect = mysqli_connect("localhost", "root", "", "rent_kart");

 
$id = $_GET['id'];
$new_status = $_GET['new_status'];

 
$query = "UPDATE `delivary_boy` SET `status` = '$new_status' WHERE `delivary_boy_Id` = '$id'";
if (mysqli_query($connect, $query)) {
    
    session_start();
    unset($_SESSION["delivaryBoyId"]);


    
    echo "Status updated successfully!"; 
    header("Location: DeliveryBoy.php");
} else {
    echo "Error updating status: " . mysqli_error($connect);
}
?>
