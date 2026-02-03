<?php
$servername = "localhost";
// $username = "nafayWebio";
$username = "root";
// $password = "~h,@[JU_G~qo";
$password = "";
// $dbname = "nsfor";
$dbname = "newns";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>