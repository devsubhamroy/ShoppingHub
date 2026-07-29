<?php
$servername = "localhost"; // or your server IP
$username = "root";
$password = "";
$dbname = "shoppinghub";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
// echo "Connected successfully";
// mysqli_close($conn);
?>
