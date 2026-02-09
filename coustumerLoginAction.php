<?php

session_start();
$connect = mysqli_connect("localhost", "root", "", );
mysqli_select_db($connect, "rent_kart");
$pass  = $_POST['password'];
$email = $_POST['email'];



$query = "SELECT * FROM `user` WHERE `Email`='$email' and `Password`='$pass'";

$result = mysqli_query($connect, $query);
$row    = mysqli_fetch_array($result);

$rowcount = mysqli_num_rows($result);
if ($rowcount == 1) {

    $_SESSION["userId"]   = "$row[0]";
    $_SESSION["userName"] = "$row[1]"; 

    header('location:Coustumer/Home.php');

} else {

    echo "<script>
    alert('Please signup');
    window.location.href = 'Coustumer.php';
  </script>";
}
