<?php
include('connect.php');
include('auth.php');
$usee = $_SESSION['username'];
// Escape user inputs for security
$mbl = mysqli_real_escape_string($conn, $_REQUEST['mbl']);
$qty = mysqli_real_escape_string($conn, $_REQUEST['qty']);
$shipper = mysqli_real_escape_string($conn, $_REQUEST['shipper']);
$consign = mysqli_real_escape_string($conn, $_REQUEST['consign']);
$account = mysqli_real_escape_string($conn, $_REQUEST['account']);
$load_port = mysqli_real_escape_string($conn, $_REQUEST['load_port']);
$bokdate = mysqli_real_escape_string($conn, $_REQUEST['bokdate']);
$dest = mysqli_real_escape_string($conn, $_REQUEST['dest']);
$new_system="Y";
$todo = "Shipment Details Added";
// Attempt insert query execution
$sql = "INSERT INTO hbl (mbl, qty, shipper, consign, c_id, load_port, bokdate, dest, new_system) VALUES ('$mbl', '$qty', '$shipper', '$consign', '$account', '$load_port', '$bokdate', '$dest', '$new_system')";
if(mysqli_query($conn, $sql)){
    $sqli = "INSERT INTO hbl_hist (hbl,detail,addby) VALUES ('$qty','$todo','$usee')";
    mysqli_query($conn,$sqli);
    header("Location: hbl.php");
} else{
    echo "ERROR: Could not able to execute $sql. " . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);
?>
