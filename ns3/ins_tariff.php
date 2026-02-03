<?php
include('connect.php');
// Escape user inputs for security
$mbl = mysqli_real_escape_string($conn, $_REQUEST['mbl']);
$name = mysqli_real_escape_string($conn, $_REQUEST['name']);
$curren = mysqli_real_escape_string($conn, $_REQUEST['curren']);
$ammount = mysqli_real_escape_string($conn, $_REQUEST['ammount']);
// Attempt insert query execution
$sql = "INSERT INTO tariff (mbl, name, curren, ammount) VALUES ('$mbl', '$name', '$curren', '$ammount')";
if(mysqli_query($conn, $sql)){
    header("Location: tariff.php");
} else{
    echo "ERROR: Could not able to execute $sql. " . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);
?>
