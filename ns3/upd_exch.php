<?php include('connect.php');
// Escape user inputs for security
$date = date('Y-m-d');
$id = mysqli_real_escape_string($conn, $_REQUEST['id']);
$curren = mysqli_real_escape_string($conn, $_REQUEST['curren']);
$valu = $_REQUEST['valu'];
// Attempt insert query execution
$sql = "UPDATE exchange SET curren='$curren', valu=$valu, date='$date' WHERE id='$id'";
if(mysqli_query($conn, $sql)){
    header("Location: exch.php");
} else{
    echo "ERROR: Could not able to execute $sql. " . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);
?>
