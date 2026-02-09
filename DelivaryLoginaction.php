<?php

session_start();
$connect = mysqli_connect("localhost", "root", "", );
mysqli_select_db($connect, "rent_kart");
$pass  = $_POST['password'];
$email = $_POST['email'];

$query = "SELECT * FROM `delivary_boy` WHERE `email`='$email' and `password`='$pass'";

$result = mysqli_query($connect, $query);
$row    = mysqli_fetch_array($result);

$rowcount = mysqli_num_rows($result);
if ($rowcount == 1) {

   
     if ($row ['status']==1){

      $_SESSION["delivaryBoyId"]   = "$row[0]";
      $_SESSION["delivaryBoyName"] = "$row[1]";
      $_SESSION["delivaryBoyImage"] = "$row[4]";
  

    header('location:delivaryBoy/profile.php');
     }


     else{
 


      echo "<script>
      alert('waiting for confirmation');
      window.location.href = 'delivaryBoyLogin.php';
    </script>";
      
     }
} else {

    echo "<script>
    alert('Please signup');
    window.location.href = 'delivaryBoyLogin.php';
  </script>";
}
