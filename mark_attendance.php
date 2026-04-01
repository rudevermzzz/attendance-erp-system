<?php
include "db.php";

$name = $_GET['name'];
$status = "Present";
$today = date("Y-m-d");

$check = mysqli_query($conn, "SELECT * FROM attendance WHERE name='$name' AND DATE(date)='$today'");

if (mysqli_num_rows($check) == 0) {
    mysqli_query($conn, "INSERT INTO attendance (name, status) VALUES ('$name', '$status')");
    echo "Marked";
} else {
    echo "Already marked";
}
?>
