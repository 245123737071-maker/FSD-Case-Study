<?php
// Database Connection
$conn = mysqli_connect("localhost", "root", "", "bookstore_db");

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// Collect form data
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$phone = $_POST['phone'];
$sex = $_POST['sex'];
$dob = $_POST['dob'];

$languages = "";
if (isset($_POST['languages'])) {
    $languages = implode(",", $_POST['languages']);
}

$address = $_POST['address'];

// Insert Data
$sql = "INSERT INTO registration (name, email, password, phone, sex, dob, languages, address)
        VALUES ('$name', '$email', '$password', '$phone', '$sex', '$dob', '$languages', '$address')";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Registration Successful! Redirecting to login page...');
          window.location.href='login.html';
          </script>";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
