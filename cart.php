<?php
$conn = new mysqli("localhost", "root", "", "bookstore_db");

// Check connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$bookName = $_POST['bookName'];
$price = $_POST['price'];
$qty = $_POST['qty'];

$sql = "INSERT INTO cart (bookName, price, qty) VALUES ('$bookName', '$price', '$qty')";

if ($conn->query($sql) === TRUE) {
    echo "Book '$bookName' added to cart. Quantity: $qty, Price: $price";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
