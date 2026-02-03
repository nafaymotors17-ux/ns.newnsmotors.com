<?php
session_start();
if(!isset($_SESSION["username"])){
header("Location: ac_login.php");
exit(); }

?>
