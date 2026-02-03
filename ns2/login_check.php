<?php
require('connect2.php');
session_start();
// If form submitted, insert values into the database.
        // removes backslashes
	$username = stripslashes($_REQUEST['username']);
        //escapes special characters in a string
	$username = mysqli_real_escape_string($conn,$username);
	$password = stripslashes($_REQUEST['password']);
	$password = mysqli_real_escape_string($conn,$password);
	//Checking is user existing in the database or not
        $query = "SELECT * FROM `users_nor` WHERE user_nom='$username'
and user_pos='$password'";
	$result = mysqli_query($conn,$query) or die(mysql_error());
	$rows = mysqli_num_rows($result);
    $rown = mysqli_fetch_array($result);
        if($rows==1 && $rown['a_status']=='ACTIVE'){
	    $_SESSION['user_nom'] = $username;
        $_SESSION['c_id'] = $rown['id'];
            // Redirect user to index.php
	    header("Location: index.php");
         }else{
	echo "
<h3>Username/password is incorrect OR Account Blocked</h3>
<span>Your Username/Password is not matching to our system or your account is blocked</br>Contact NS Forwarding for Account Activation</span>
<br/>Click here to <a href='login.php'>Login</a>";
	}
?>
