<?php
session_start();

$connect = mysqli_connect("localhost", "root", "", );

mysqli_select_db($connect, "rent_kart");
$category =$_POST['Feedback'];
$userid =$_SESSION["delivaryBoyId"];
$query= "INSERT INTO `feedback`(`feedback`, `userId`, `type`, `delivary_boy_Id`) VALUES ('$category ','0','1','$userid')";
$result=mysqli_query($connect,$query);
if ($result == true) {
    echo "<script>
    alert('Complaint registred successfully');
    window.location.href = 'ComplaintRegistration.php';
  </script>";
} else {
    echo "<script>
    alert('Error inserting data');
    window.location.href = 'ComplaintRegistration.php';
  </script>";
}