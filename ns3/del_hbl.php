<?php include('connect.php');
  // bring back to original page
$member_id = $_GET['ide'];
$sql=("delete from hbl where id = $member_id limit 1");
header("Location: hbl.php");
mysqli_query($conn,$sql);

?>
