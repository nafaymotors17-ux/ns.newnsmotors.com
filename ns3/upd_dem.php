<?php include('connect.php');
include('auth.php');
$usee = $_SESSION['username'];
$id = $_GET['u_nid'];
$details = $_GET['u_details'];
  $total = $_GET['u_total'];
  $paid = $_GET['u_paid'];
   $balance = $_GET['u_balance'];
    $status = $_GET['u_status'];
	 $p_date = date("Y-m-d");
 
$sqli = "UPDATE dem SET details = '$details', total = '$total', paid= '$paid', balance= '$balance', status= '$status', p_date= '$p_date' WHERE id ='$id'";
if(mysqli_query($conn, $sqli)){
   echo "Updated! <a href='view_dem.php?id=".$id."' >GO BACK</a>";
   
} else{
   $message1 = "ERROR: Could not able to execute $sqli. " . mysqli_error($conn);
}


?>