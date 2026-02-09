<?php

$connect = mysqli_connect("localhost", "root", "", "rent_kart");

if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}

$name = $_POST['name'];
$email = $_POST['email'];
$pass = $_POST['password'];
 
$checkQuery = "SELECT * FROM `admin_login` WHERE `email` = '$email'";
$checkResult = mysqli_query($connect, $checkQuery);

if (mysqli_num_rows($checkResult) > 0) {
     
    echo "<script>
    alert('This email is already registered. Please use a different one.');
    window.location.href = 'register.php';
  </script>";
} else {
   
    $query = "INSERT INTO `admin_login`(`name`, `email`, `password`) VALUES ('$name', '$email', '$pass')";
    $result = mysqli_query($connect, $query);

    if ($result == true) {
        echo "<script>
        alert('registered successfully');
        window.location.href = 'login.php';
      </script>";
    } else {
        echo "<script>
        alert('Error inserting data');
        window.location.href = 'register.php';
      </script>";
    }
}
?>
