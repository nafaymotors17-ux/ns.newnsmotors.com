<?php include('connect.php');
include('auth.php');
$usee = $_SESSION['username'];
$id = $_GET['ship_id3'];
$hbl = $_GET['remarks'];
$sqli = "UPDATE hbl SET remarks='$hbl' WHERE id='$id'";
if(mysqli_query($conn, $sqli)){
    echo "<script>window.close();</script>";
} else{
   echo "ERROR: Could not able to execute $sqli. " . mysqli_error($conn);
}

 

?>