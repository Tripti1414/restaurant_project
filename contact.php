<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "contact_db");

if($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name=$_POST["name"];
$email=$_POST["email"];
$phone=$_POST["phone"];
$message=$_POST["message"];

$query = "INSERT INTO contact (name, email, phone, message) VALUES ('$name', '$email','$phone','$message')";

    $result = $conn->query($query);
    
    $conn->close();

?>