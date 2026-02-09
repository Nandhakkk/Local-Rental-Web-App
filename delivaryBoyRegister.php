<?php
 
$connect = mysqli_connect("localhost", "root", "", "rent_kart");

if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}

$Name = $_POST['Name'];
$Address = $_POST['Address'];
$Aadhar = $_POST['Aadhar'];
$Phone = $_POST['Phone'];
$email = $_POST['email'];
$password = $_POST['password'];
 
$target_did = "upload/";
$target_file = $target_did . basename($_FILES['upload']['name']); 
 
 
$checkQuery = "SELECT * FROM `delivary_boy` WHERE `email` = '$email' OR `phone_number` = '$Phone' OR `aadhar_number` = '$Aadhar'";
$checkResult = mysqli_query($connect, $checkQuery);

if (mysqli_num_rows($checkResult) > 0) {
    echo "<script>
    alert('This email, phone number, or Aadhar number is already registered.');
    window.location.href = 'delivarySignup.php';
  </script>";
    exit();
}
 
$query = "INSERT INTO `delivary_boy`(`delivary_boy_Name`, `delivary_boy_Address`, `aadhar_number`, `image`, `phone_number`, `email`, `password`) 
          VALUES ('$Name', '$Address', '$Aadhar', '$target_file', '$Phone', '$email', '$password')";
$result = mysqli_query($connect, $query);

if ($result == true) {
    echo "<script>
    alert('Registered successfully');
    window.location.href = 'delivaryBoyLogin.php';
  </script>";
} else {
    echo "<script>
    alert('Error inserting data');
    window.location.href = 'delivarySignup.php';
  </script>";
}

?>
