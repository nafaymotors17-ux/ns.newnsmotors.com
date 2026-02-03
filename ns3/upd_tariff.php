<?php include('connect.php');
// Escape user inputs for security
$id = mysqli_real_escape_string($conn, $_REQUEST['id']);
$mbl = mysqli_real_escape_string($conn, $_REQUEST['mbl']);
$name = mysqli_real_escape_string($conn, $_REQUEST['name']);
$curren = mysqli_real_escape_string($conn, $_REQUEST['curren']);
$ammount = mysqli_real_escape_string($conn, $_REQUEST['ammount']);
$tax = mysqli_real_escape_string($conn, $_REQUEST['tax']);
// Attempt insert query execution
$sql = "UPDATE tariff SET mbl='$mbl', name='$name', curren='$curren', ammount='$ammount', tax='$tax' WHERE id='$id'";
if(mysqli_query($conn, $sql)){
    header("Location: tariff.php");
} else{
    echo "ERROR: Could not able to execute $sql. " . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);
?>
