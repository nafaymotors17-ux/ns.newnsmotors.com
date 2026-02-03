<?php
include('connect.php');
// Escape user inputs for security
$sdate = date("d/m/Y");
$mbl = mysqli_real_escape_string($conn, $_REQUEST['mbl']);
$sline = mysqli_real_escape_string($conn, $_REQUEST['line']);
$ship_name = mysqli_real_escape_string($conn, $_REQUEST['ship_name']);
$carr_code = mysqli_real_escape_string($conn, $_REQUEST['carr_code']);
$load_port = mysqli_real_escape_string($conn, $_REQUEST['load_port']);
$dest_port = mysqli_real_escape_string($conn, $_REQUEST['dest_port']);
$new_system = "Y";
// Attempt insert query execution
$sql = "INSERT INTO mbl (mbl, sline, ship_name, carr_code, load_port, dest_port, date, new_system) VALUES ('$mbl', '$sline', '$ship_name', '$carr_code', '$load_port', '$dest_port', '$sdate', '$new_system')";
if(mysqli_query($conn, $sql)){
    header("Location: mbl.php");
} else{
    echo "ERROR: Could not able to execute $sql. " . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);
?>
