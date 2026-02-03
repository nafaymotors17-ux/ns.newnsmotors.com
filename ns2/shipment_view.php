<?php 
include('connect2.php');
include('auth2.php');
$usee = $_SESSION['c_id'];
$id = $_GET['id'];
$sql = "SELECT * FROM hbl WHERE c_id='$usee' AND id='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($result);
$hbl = $row['qty'];
$mbl = $row['mbl'];
$inv = $row['id'];
$sqlm = "SELECT * FROM mbl WHERE mbl='$mbl'";
$resultm = mysqli_query($conn, $sqlm);
$rowm = mysqli_fetch_array($resultm);

$sqlp = "SELECT SUM(paid) AS paid_sum FROM hbl_recipt WHERE c_id='$usee' AND inv ='$id'";
$resultp = mysqli_query($conn, $sqlp);
$rowp = mysqli_fetch_array($resultp);





$homei="";
$shipi="active";
$accounti="";
?>
<!doctype html>
<html lang="en">
  <head>
    <title>View Shipment - NS Forwarding</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php include('layout/css_head.php');?>
   
  </head>
  <body>
  <?php include('layout/navbar.php');?>
</br>
<!--main-page-->
<div class="container-fluid">
  <div class="row">
    <div class="col"><div style="text-align:center;"><span style="font-weight:bold;">Shipment Details</span></div></div>
  </div>
<!--details-->
<div class="row">
  <!--col start-->
  <div class="col">
    <div class="form-group">
      <label for="">ID</label>
      <input type="text" class="form-control ship-det" name="" value="<?php echo $row['id']; ?>" placeholder="" readonly>
    </div>
  </div>
  <!--col end-->
  <!--col start-->
  <div class="col">
    <div class="form-group">
      <label for="">HBL</label>
      <input type="text" class="form-control ship-det" name="" value="<?php echo $row['qty']; ?>" placeholder="" readonly>
    </div>
  </div>
  <!--col end-->
  <!--col start-->
  <div class="col">
    <div class="form-group">
      <label for="">Shipper</label>
      <input type="text" class="form-control ship-det" name="" value="<?php echo $row['shipper']; ?>" placeholder="" readonly>
    </div>
  </div>
  <!--col end-->
  <!--col start-->
  <div class="col">
    <div class="form-group">
      <label for="">Consignee</label>
      <input type="text" class="form-control ship-det" name="" value="<?php echo $row['consign']; ?>" placeholder="" readonly>
    </div>
  </div>
  <!--col end-->
</div>
<!--details end-->
<!--details-->
<div class="row">
  <!--col start-->
  <div class="col">
    <div class="form-group">
      <label for="">Place of Recipt</label>
      <input type="text" class="form-control ship-det" name="" value="<?php echo $rowm['load_port']; ?>" placeholder="" readonly>
    </div>
  </div>
  <!--col end-->
  <!--col start-->
  <div class="col">
    <div class="form-group">
      <label for="">Port of Loading</label>
      <input type="text" class="form-control ship-det" name="" value="<?php echo $row['load_port'];?>" placeholder="" readonly>
    </div>
  </div>
  <!--col end-->
  <!--col start-->
  <div class="col">
    <div class="form-group">
      <label for="">Port of Discharge</label>
      <input type="text" class="form-control ship-det" name="" value="<?php echo $row['dest']; ?>" placeholder="" readonly>
    </div>
  </div>
  <!--col end-->
  <!--col start-->
  <div class="col">
    <div class="form-group">
      <label for="">Place of Delivery</label>
      <input type="text" class="form-control ship-det" name="" value="<?php echo $rowm['dest_port']; ?>" placeholder="" readonly>
    </div>
  </div>
  <!--col end-->
</div>
<!--details end-->
<!--details-->
<div class="row">
  <!--col start-->
  <div class="col">
    <div class="form-group">
      <label for="">Vessel</label>
      <input type="text" class="form-control ship-det" name="" value="<?php echo $rowm['ship_name']; ?>" placeholder="" readonly>
    </div>
  </div>
  <!--col end-->
  <!--col start-->
  <div class="col">
    <div class="form-group">
      <label for="">ETD</label>
      <input type="text" class="form-control ship-det" name="" value="<?php echo $row['bokdate']; ?>" placeholder="" readonly>
    </div>
  </div>
  <!--col end-->
  <!--col start-->
  <div class="col">
    <div class="form-group">
      <label for="">ETA</label>
      <input type="text" class="form-control ship-det" name="" value="<?php echo $rowm['est_arrival']; ?>" placeholder="" readonly>
    </div>
  </div>
  <!--col end-->
  <!--col start-->
  <div class="col">
    <div class="form-group">
      <label for="">Status</label>
      <input type="text" class="form-control ship-det" name="" value="<?php echo $row['r_status']; ?>" placeholder="" readonly>
    </div>
  </div>
  <!--col end-->
</div>
<!--details end-->
<!--details-->
<div class="row">
  <!--col start-->
  <div class="col">
    <div class="form-group">
      <label for="">Invoice</label>
      <input type="text" class="form-control ship-det" name="" value="<?php echo $row['invoice']; ?>" placeholder="" readonly>
    </div>
  </div>
  <!--col end-->
  <!--col start-->
  <div class="col">
    <div class="form-group">
      <label for="">Total R</label>
      <input type="text" class="form-control ship-det" name="" value="<?php echo $row['p_total']; ?>" placeholder="" readonly>
    </div>
  </div>
  <!--col end-->
  <!--col start-->
  <div class="col">
    <div class="form-group">
      <label for="">Piad R</label>
      <input type="text" class="form-control ship-det" name="" value="<?php echo $rowp['paid_sum']; ?>" placeholder="" readonly>
    </div>
  </div>
  <!--col end-->
  <!--col start-->
  <div class="col">
    <div class="form-group">
      <label for="">Balance R</label>
      <input type="text" class="form-control ship-det" name="" value="<?php echo $row['p_total']-$rowp['paid_sum']; ?>" placeholder="" readonly>
    </div>
  </div>
  <!--col end-->
</div>
<!--details end-->
<div style="text-align:center;">
  <a name="" id="" class="btn btn-sm btn-primary" href="#" role="button">Request BL Copy</a>
  <a name="" id="" class="btn btn-sm btn-primary" href="#" role="button">Request Invoice</a>
</div>
<div class="row">
    <div class="col"><div style="text-align:center;"><span style="font-weight:bold;">Containers Details</span></div></div>
  </div>
<table class="main-table">
<thead>
    <tr>
    <th>Cont</th>
    <th>Seal</th>  
    <th>Type</th>
    <th>Goods</th>  
    <th>Units</th>              
</tr>
  </thead>
  <?php
$sql212 = "SELECT * FROM contain WHERE hbl='$hbl'";
$result212 = mysqli_query($conn, $sql212);
if (mysqli_num_rows($result212) > 0) {
// output data of each row
echo "
<tbody>";
while($row212 = mysqli_fetch_array($result212)) {
  echo "<tr >";
echo " <td>" . $row212['cont'] . "</td>";
echo " <td>" . $row212['seal'] . "</td>";
echo " <td>" . $row212['type'] . "</td>";
echo " <td>" . $row212['goods'] . "</td>";
echo " <td>" . $row212['pakg'] . "</td>";
echo"</tr>";
}
echo"</tbody>";
}

?>
</table>

<div class="row">
    <div class="col"><div style="text-align:center;"><span style="font-weight:bold;">Shipment History</span></div></div>
  </div>
<table class="main-table">
<thead>
    <tr>
    <th>Date</th>
    <th>Details</th>  
    <th>User</th>             
</tr>
  </thead>
  <?php
$sql213 = "SELECT * FROM hbl_hist WHERE hbl='$hbl'";
$result213 = mysqli_query($conn, $sql213);
if (mysqli_num_rows($result213) > 0) {
// output data of each row
echo "
<tbody>";
while($row213 = mysqli_fetch_array($result213)) {
  echo "<tr >";
echo " <td>" . $row213['addedon'] . "</td>";
echo " <td>" . $row213['detail'] . "</td>";
echo " <td>ns.office</td>";
echo"</tr>";
}
echo"</tbody>";
}

?>
</table>

<div class="row">
    <div class="col"><div style="text-align:center;"><span style="font-weight:bold;">Payment History</span></div></div>
  </div>
<table class="main-table">
<thead>
    <tr>
    <th>Date</th>
    <th>Recipt#</th>
    <th>Inv</th>  
    <th>HBL</th>
    <th>Ammount</th>
    <th>Mode</th>
                 
</tr>
  </thead>
  <?php
$sql214 = "SELECT * FROM hbl_recipt WHERE inv='$inv'";
$result214 = mysqli_query($conn, $sql214);
if (mysqli_num_rows($result214) > 0) {
// output data of each row
echo "
<tbody>";
while($row214 = mysqli_fetch_array($result214)) {
  echo "<tr >";
echo " <td>" . $row214['addedon'] . "</td>";
echo " <td>" . $row214['id'] . "</td>";
echo " <td>" . $row214['inv'] . "</td>";
echo " <td>" . $row214['hbl'] . "</td>";
echo " <td>" . $row214['paid'] . "</td>";
echo " <td>" . $row214['mode'] . "</td>";
echo"</tr>";
}
echo"</tbody>";
}

?>
  
</table>



</div>
<!--main-page-end-->
   <!--footer-->
  <?php include('layout/js_bottom.php');?>
  </body>
</html>