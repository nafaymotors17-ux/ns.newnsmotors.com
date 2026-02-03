<?php
session_start();
if(!isset($_SESSION["user_nom"]) && !isset($_SESSION["c_id"])){
header("Location: login.php");
exit(); }

?>