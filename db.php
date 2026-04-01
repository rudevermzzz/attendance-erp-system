<?php
$conn = mysqli_connect("localhost", "root", "Sujal@9379", "attendance_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "Connected successfully";
?>

