<?php include('connect.php');
include('auth.php');
$usee = $_SESSION['username'];
$id = $_GET['ship_id'];
$hbl = $_GET['ship_hbl'];
$todo = $_GET['ship_histdetail'];
$sqli = "INSERT INTO hbl_hist (inv,hbl,detail,addby) VALUES ('$id','$hbl','$todo','$usee')";
if(mysqli_query($conn, $sqli)){
    echo "<script>window.close();</script>";
} else{
   echo "ERROR: Could not able to execute $sqli. " . mysqli_error($conn);
}

 

?>