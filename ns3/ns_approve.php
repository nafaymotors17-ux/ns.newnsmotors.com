<?php 
include('connect.php');
include('auth.php');
// Escape user inputs for security
$hbl = $_GET['hbl'];
$id = $_GET['id'];
$usee = $_SESSION['username'];
$invoice = "APPROVED";
$p_status = "DUE";
$apr_date = date("Y-m-d");
$monthi = date("m");
$detail = "Invoice Approved";
$p_ntotal = $_GET['p_total'];
$p_total = round($p_ntotal, 2);
// Attempt insert query execution
$sql = "UPDATE hbl SET invoice='$invoice', aprr='$usee', apr_date='$apr_date', p_total='$p_total', p_status='$p_status', monthi='$monthi' WHERE qty='$hbl'";
if(mysqli_query($conn, $sql)){
    $sqli = "INSERT INTO hbl_hist (inv,hbl,detail,addby) VALUES ('$id','$hbl','$detail','$usee')";
    mysqli_query($conn,$sqli);
    header("Location: shipments_view.php?id=".$id."");
} else{
    echo "ERROR: Could not able to execute $sql. " . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);
?>
