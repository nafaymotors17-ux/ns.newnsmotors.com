<?php
include('connect.php');
// Escape user inputs for security
$hbl = mysqli_real_escape_string($conn, $_REQUEST['hbl']);
$cont = mysqli_real_escape_string($conn, $_REQUEST['cont']);
$seal = mysqli_real_escape_string($conn, $_REQUEST['seal']);
$type = mysqli_real_escape_string($conn, $_REQUEST['type']);
$pakg = mysqli_real_escape_string($conn, $_REQUEST['pakg']);
$goods = mysqli_real_escape_string($conn, $_REQUEST['goods']);
$kg = mysqli_real_escape_string($conn, $_REQUEST['kg']);
$cbm = mysqli_real_escape_string($conn, $_REQUEST['cbm']);
// Attempt insert query execution
$sql = "INSERT INTO contain (hbl, cont, seal, type, pakg, goods, kg, cbm) VALUES ('$hbl', '$cont', '$seal', '$type', '$pakg', '$goods', '$kg', '$cbm')";
if(mysqli_query($conn, $sql)){
    header("Location: cont.php");
} else{
    echo "ERROR: Could not able to execute $sql. " . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);
?>
