<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "contact_db");

if($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name=$_POST["name"];
$date=$_POST["date"];
$time=$_POST["time"];
$guests=$_POST["guests"];

$query = "INSERT INTO booking (name, date, time, guests) VALUES ('$name', '$date','$time','$guests')";

    $result = $conn->query($query);
   

    $conn->close();

?>