<?php include('connect.php');
// Escape user inputs for security
$id = mysqli_real_escape_string($conn, $_REQUEST['id']);
$mbl = mysqli_real_escape_string($conn, $_REQUEST['mbl']);
$qty = mysqli_real_escape_string($conn, $_REQUEST['qty']);
$shipper = mysqli_real_escape_string($conn, $_REQUEST['shipper']);
$consign = mysqli_real_escape_string($conn, $_REQUEST['consign']);
$account = mysqli_real_escape_string($conn, $_REQUEST['account']);
$m_cost = mysqli_real_escape_string($conn, $_REQUEST['m_cost']);
$load_port = mysqli_real_escape_string($conn, $_REQUEST['load_port']);
$bokdate = mysqli_real_escape_string($conn, $_REQUEST['bokdate']);
$dest = mysqli_real_escape_string($conn, $_REQUEST['dest']);
// Attempt insert query execution
$sql = "UPDATE hbl SET mbl='$mbl', qty='$qty', shipper='$shipper', consign='$consign', load_port='$load_port', bokdate='$bokdate', dest='$dest', c_id='$account', m_cost='$m_cost' WHERE id='$id'";
if(mysqli_query($conn, $sql)){
    header("Location: hbl.php");
} else{
    echo "ERROR: Could not able to execute $sql. " . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);
?>
