<?php include('connect.php');
// Escape user inputs for security
$id = mysqli_real_escape_string($conn, $_REQUEST['id']);
$hbl = mysqli_real_escape_string($conn, $_REQUEST['hbl']);
$cont = mysqli_real_escape_string($conn, $_REQUEST['cont']);
$seal = mysqli_real_escape_string($conn, $_REQUEST['seal']);
$type = mysqli_real_escape_string($conn, $_REQUEST['type']);
$pakg = mysqli_real_escape_string($conn, $_REQUEST['pakg']);
$goods = mysqli_real_escape_string($conn, $_REQUEST['goods']);
$kg = mysqli_real_escape_string($conn, $_REQUEST['kg']);
$cbm = mysqli_real_escape_string($conn, $_REQUEST['cbm']);
// Attempt insert query execution
$sql = "UPDATE contain SET hbl='$hbl', cont='$cont', seal='$seal', type='$type', pakg='$pakg', goods='$goods', kg='$kg', cbm='$cbm' WHERE id='$id'";
if(mysqli_query($conn, $sql)){
    header("Location: cont.php");
} else{
    echo "ERROR: Could not able to execute $sql. " . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);
?>
