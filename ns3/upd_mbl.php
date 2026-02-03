<?php include('connect.php');
// Escape user inputs for security
$id = mysqli_real_escape_string($conn, $_REQUEST['id']);
$mbl = mysqli_real_escape_string($conn, $_REQUEST['mbl']);
$sline = mysqli_real_escape_string($conn, $_REQUEST['line']);
$ship_name = mysqli_real_escape_string($conn, $_REQUEST['ship_name']);
$load_port = mysqli_real_escape_string($conn, $_REQUEST['load_port']);
$dest_port = mysqli_real_escape_string($conn, $_REQUEST['dest_port']);
$est_arrival = $_REQUEST['est_arrival'];
$roe = mysqli_real_escape_string($conn, $_REQUEST['roe']);
// Attempt insert query execution
$sql = "UPDATE mbl SET mbl='$mbl', sline='$sline', ship_name='$ship_name', load_port='$load_port', dest_port='$dest_port', est_arrival='$est_arrival', roe='$roe' WHERE id='$id'";
if(mysqli_query($conn, $sql)){
    header("Location: mbl.php");
} else{
    echo "ERROR: Could not able to execute $sql. " . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);
?>
