<?php include('connect.php');
include('auth.php');
$usee = $_SESSION['username'];
$sql_1 = "SELECT * FROM users_sho WHERE user_nom='$usee'";
$result_1 = mysqli_query($conn, $sql_1);
$row1 = mysqli_fetch_array($result_1);
$role = $row1['user_role'];

if($role=="LEVEL2" or $role=="LEVEL3"){
    $p_status = $_GET['rel_status'];
    $r_date = date("Y-m-d");
    $id = $_GET['ship_id4'];
    $hbl = $_GET['ship_hbl4'];
    $detail = "Released with Status ".$p_status;
    $sqli = "INSERT INTO hbl_hist (inv,hbl,detail,addby) VALUES ('$id','$hbl','$detail','$usee')";
    if(mysqli_query($conn, $sqli)){
        $sqli2 = "UPDATE hbl SET r_status='$p_status', r_by='$usee', r_date='$r_date' WHERE id='$id'";
        mysqli_query($conn,$sqli2);
        echo "<script>window.close();</script>";
    } else{
       echo "ERROR: Could not able to execute $sqli. " . mysqli_error($conn);
    }
}else{
    echo "You Don't Have Clearance on " . $role . " Process this Transaction.";
}



 

?>