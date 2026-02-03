<?php
$servername = "localhost";
// $username = "nafayWebio";
$username = "root";
// $password = "~h,@[JU_G~qo";
$password = "";
// $password = "~h,@[JU_G~qo";
// $dbname = "nsfor";
$dbname = "newns";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
if (!$conn) {
    // Don't use die() as it outputs immediately - let calling script handle it
    $conn = false;
}

?>