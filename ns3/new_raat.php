<html> <head><title></title><style>
.ale{
     position: absolute;
  left: 40%;
  top: 40%;
}    
    
</style></head>
<body>
    <?php 
include('connect.php');
$mbl =$_POST['mbl'];
$name = $_POST['name'];
$curren = $_POST['curren'];
$ammount = $_POST['ammount'];
$tax = $_POST['tax'];
// Attempt insert query execution
$sqlr = "INSERT INTO tariff (mbl, name, curren, ammount, tax) VALUES ('$mbl', '$name', '$curren', '$ammount', '$tax')";
if(mysqli_query($conn, $sqlr)){
    echo "<div class='ale'>Added ! <a href='view_raat.php?mbl=" . $mbl . "'>GO BACK</a></div>";
    
} else{
    echo "ERROR: Could not able to execute $sqlr. " . mysqli_error($conn);
    
}
?>
</body>
  </html>

  <?php mysqli_close($conn); ?>
