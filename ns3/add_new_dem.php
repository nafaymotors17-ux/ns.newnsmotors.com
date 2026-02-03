<?php include('connect.php');
include('auth.php');
$usee = $_SESSION['username'];

$hbli = $_GET['hbli'];
$det = $_GET['det_r'];
$total = $_GET['tot_r'];
$sql_1 = "SELECT * FROM hbl WHERE qty='$hbli'";
$result_1 = mysqli_query($conn, $sql_1);
$row1 = mysqli_fetch_array($result_1);
$inv = $row1['id'];
$c_id = $row1['c_id'];
$paid="0";
$a_date=date("Y-m-d");
   $sqli = "INSERT INTO dem (inv,hbl,c_id,details,total,paid,balance,a_date,addedby) VALUES ('$inv','$hbli','$c_id','$det','$total','$paid','$total','$a_date','$usee')";
    if(mysqli_query($conn, $sqli)){
        echo "<script>window.close();</script>";
    } else{
       echo "ERROR: Could not able to execute $sqli. " . mysqli_error($conn);
    }
    
    


?>