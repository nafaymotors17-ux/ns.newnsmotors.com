<?php include('connect.php');
  // bring back to original page
$member_id = $_GET['ide'];
$sql=("delete from contain where id = $member_id limit 1");
echo "Deleted ! <a href=\"javascript:history.go(-1)\">GO BACK</a>";
mysqli_query($conn,$sql);

?>
