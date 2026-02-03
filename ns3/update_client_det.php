<?php include('connect.php');
include('auth.php');
$usee = $_SESSION['username'];
$id = $_GET['id'];
$naam = $_GET['naam'];
$a_status = $_GET['a_status'];
$mob = $_GET['mob'];
$email = $_GET['email'];
$adrs = $_GET['adrs'];
$f_status = $_GET['f_status'];
$remarks = $_GET['remarks'];
$sqli = "UPDATE users_nor SET naam='$naam',a_status='$a_status',f_status='$f_status',mob='$mob',email='$email',adrs='$adrs',remarks='$remarks' WHERE id='$id'";
if(mysqli_query($conn, $sqli)){
    header('Location: view_upd_client.php?id='.$id.'&act=all');
} else{
   echo "ERROR: Could not able to execute $sqli. " . mysqli_error($conn);
}

 

?>