<?php
$conn = mysqli_connect("localhost", "root", "", "bookstore_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM registration WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "<script>alert('Login Successful!');</script>";
    echo "<h2>Welcome, " . $email . "</h2>";
} else {
    echo "<script>alert('Invalid Email or Password!'); 
          window.location.href='login.html';
          </script>";
}

mysqli_close($conn);
?>
