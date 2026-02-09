<?php

session_start();
$connect = mysqli_connect("localhost", "root", "", );
mysqli_select_db($connect, "rent_kart");
$pass  = $_POST['password'];
$email = $_POST['email'];
$query = "SELECT * FROM `admin_login` WHERE `email`='$email' and `password` ='$pass'";

$result = mysqli_query($connect, $query);
$row    = mysqli_fetch_array($result);

$rowcount = mysqli_num_rows($result);
if ($rowcount == 1) {

    $_SESSION["adminId"]   = "$row[0]";
    $_SESSION["adminName"] = "$row[2]";
    header('location:admin/adminHome.php');

} else {

    echo "<script>
    alert('Please signup');
    window.location.href = 'login.php';
  </script>";
}
