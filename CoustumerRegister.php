<?php
$connect = mysqli_connect("localhost", "root", "", "rent_kart");

if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}

$Name = $_POST['Name'];
$Address = $_POST['Address'];
$Phone = $_POST['Phone'];
$email = $_POST['email'];
$password = $_POST['password'];
 
$checkQuery = "SELECT * FROM `user` WHERE `Email` = '$email' OR `ph_no` = '$Phone'";
$checkResult = mysqli_query($connect, $checkQuery);

if (mysqli_num_rows($checkResult) > 0) {
    
    echo "<script>
    alert('Email or phone number already exists. Please use a different one.');
    window.location.href = 'Coustumersignup.php';
  </script>";
} else {
  
    $query = "INSERT INTO `user`(`name`, `address`, `ph_no`, `Email`, `Password`) VALUES ('$Name','$Address','$Phone','$email','$password')";
    $result = mysqli_query($connect, $query);

    if ($result == true) {
        echo "<script>
        alert(' registered successfully');
        window.location.href = 'Coustumer.php';
      </script>";
    } else {
        echo "<script>
        alert('Error inserting data');
        window.location.href = 'Coustumersignup.php';
      </script>";
    }
}
?>
