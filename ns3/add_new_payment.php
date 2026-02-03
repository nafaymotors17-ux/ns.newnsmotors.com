<?php include('connect.php');
include('auth.php');
$usee = $_SESSION['username'];
$sql_1 = "SELECT * FROM users_sho WHERE user_nom='$usee'";
$result_1 = mysqli_query($conn, $sql_1);
$row1 = mysqli_fetch_array($result_1);
$role = $row1['user_role'];
    $p_status = $_GET['pay_status'];
    $paid = $_GET['pay_ammount'];
    $mode = $_GET['pay_mode'];
    $id = $_GET['ship_id2'];
    $hbl = $_GET['ship_hbl2'];
    $sql_5 = "SELECT * FROM hbl WHERE id='$id'";
$result_5 = mysqli_query($conn, $sql_5);
$row5 = mysqli_fetch_array($result_5);
    $monthi = $row5['monthi'];
    $cn_id = $row5['c_id'];
if($role=="LEVEL2" or $role=="LEVEL3"){

    $sqli = "INSERT INTO hbl_recipt (inv,hbl,paid,mode,addby,monthi,c_id) VALUES ('$id','$hbl','$paid','$mode','$usee','$monthi','$cn_id')";
    if(mysqli_query($conn, $sqli)){
        $sqli2 = "UPDATE hbl SET p_status='$p_status' WHERE id='$id'";
        mysqli_query($conn,$sqli2);
        echo "<script>window.close();</script>";
    } else{
       echo "ERROR: Could not able to execute $sqli. " . mysqli_error($conn);
    }
}else{
    echo "You Don't Have Clearance on " . $role . " Process this Transaction.";
}



 

?>