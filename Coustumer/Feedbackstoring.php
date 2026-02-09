<?php
session_start();

$connect = mysqli_connect("localhost", "root", "", );

mysqli_select_db($connect, "rent_kart");
$category =$_POST['Feedback'];
$userid = $_SESSION['userId'];
$query= "INSERT INTO `feedback`(`feedback`, `userId`, `type`, `delivary_boy_Id`) VALUES ('$category ','$userid','0','0')";
$result=mysqli_query($connect,$query);
if ($result == true) {
    echo "<script>
    alert('Complaint Registred successfully');
    window.location.href = 'feedback.php';
  </script>";
} else {
    echo "<script>
    alert('Error inserting data');
    window.location.href = 'feedback.php';
  </script>";
}