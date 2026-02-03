<?php include('connect.php');
$naam = $_GET['c1_name'];
$user_nom = $_GET['c1_uname'];
$mob = $_GET['c1_mob'];
$email = $_GET['c1_email'];
$adrs = $_GET['c1_adrs'];
$user_pos = uniqid('N_');
$sqli = "INSERT INTO users_nor (naam,user_nom,mob,email,adrs,user_pos) VALUES ('$naam','$user_nom','$mob','$email','$adrs','$user_pos')";
if(mysqli_query($conn, $sqli)){
    echo "<script>window.close();</script>";
} else{
   echo "ERROR: Could not able to execute $sqli. " . mysqli_error($conn);
}

 

?>