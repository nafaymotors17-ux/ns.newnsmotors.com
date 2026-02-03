<?php 
include('connect2.php');
include('auth2.php');
$usee = $_SESSION['c_id'];
$sql_b = "SELECT * FROM users_nor WHERE id='$usee'";
$result_b = mysqli_query($conn, $sql_b);
$client = mysqli_fetch_array($result_b);



$sql_a = "SELECT * FROM hbl WHERE c_id='$usee' AND new_system='Y'";
$result_a = mysqli_query($conn, $sql_a);
$tot_ship = mysqli_num_rows($result_a);
$sql_2 = "SELECT * FROM hbl WHERE c_id='$usee' AND p_total='0' AND new_system='Y'";
$result_2 = mysqli_query($conn, $sql_2);
$tot_ngen = mysqli_num_rows($result_2);
$sql_3 = "SELECT * FROM hbl WHERE c_id='$usee' AND p_total!='0' AND new_system='Y'";
$result_3 = mysqli_query($conn, $sql_3);
$tot_gen = mysqli_num_rows($result_3);
$sql_4 = "SELECT * FROM hbl WHERE c_id='$usee' AND r_status='RELEASED-BALANCE' AND new_system='Y'";
$result_4 = mysqli_query($conn, $sql_4);
$tot_wbal = mysqli_num_rows($result_4);
$sql_5 = "SELECT * FROM hbl WHERE c_id='$usee' AND r_status='RELEASED-PAYMENT' AND new_system='Y'";
$result_5 = mysqli_query($conn, $sql_5);
$tot_wpay = mysqli_num_rows($result_5);
$sql_6 = "SELECT * FROM hbl WHERE c_id='$usee' AND r_status='NOT-RELEASED' AND new_system='Y'";
$result_6 = mysqli_query($conn, $sql_6);
$tot_notr = mysqli_num_rows($result_6);
$sql_totp = "SELECT SUM(p_total) AS value_sum FROM hbl WHERE c_id='$usee' AND new_system='Y'";
$result_totp = mysqli_query($conn, $sql_totp);
$row_totp = mysqli_fetch_array($result_totp);
$sql_tota = "SELECT SUM(paid) AS paid_sum FROM hbl_recipt WHERE c_id='$usee'";
$result_tota = mysqli_query($conn, $sql_tota);
$row_tota = mysqli_fetch_array($result_tota);
$monthi = date("m");
$sql_tot2 = "SELECT SUM(p_total) AS value_sum2 FROM hbl WHERE c_id='$usee' AND monthi='$monthi'";
$result_tot2 = mysqli_query($conn, $sql_tot2);
$row_tot2 = mysqli_fetch_array($result_tot2);



$homei="active";
$shipi="";
$accounti="";
?>
<!doctype html>
<html lang="en">
  <head>
    <title>Home - NS Forwarding</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php include('layout/css_head.php');?>
   
  </head>
  <body>
  <?php include('layout/navbar.php');?>
   
  <!--main page start-->
  <div class="container-fluid">
  <!--boxes row start-->
</br>
  <div class="row">
    <!--box start-->
    <div class="col">
    <div class="dash-box">
      <h6><?php echo $client['user_nom']; ?></h6>
      <small class="font-light">Logged In</small>
    </div>
    </div>
    <!--box end-->
    <!--box start-->
    <div class="col">
    <div class="dash-box">
      <h6><?php echo $client['naam']; ?></h6>
      <small class="font-light"><?php echo $client['adrs']; ?></small>
    </div>
    </div>
    <!--box end-->
    <!--box start-->
    <div class="col">
    <div class="dash-box">
      <h6><?php echo $client['email']; ?></h6>
      <small class="font-light">Email</small>
    </div>
    </div>
    <!--box end-->
    <!--box start-->
    <div class="col">
    <div class="dash-box">
      <h6><?php echo $client['mob']; ?></h6>
      <small class="font-light">Whatsapp</small>
    </div>
    </div>
    <!--box end-->
  </div>
  <!--boxes row end-->
  <!--boxes row start-->
</br>
  <div class="row">
    <!--box start-->
    <div class="col">
    <div class="dash-box">
      <h6><?php echo $client['f_status']; ?></h6>
      <small class="font-light">Finance Status</small>
    </div>
    </div>
    <!--box end-->
    <!--box start-->
    <div class="col">
    <div class="dash-box">
      <h6><?php echo $client['a_status']; ?></h6>
      <small class="font-light">Portal Status</small>
    </div>
    </div>
    <!--box end-->
    <!--box start-->
    <div class="col">
    <div class="dash-box">
      <h6><?php echo $tot_ship; ?></h6>
      <small class="font-light">Total Shipments</small>
    </div>
    </div>
    <!--box end-->
    <!--box start-->
    <div class="col">
    <div class="dash-box">
      <h6><?php echo $tot_wpay; ?></h6>
      <small class="font-light">Released With Payment</small>
    </div>
    </div>
    <!--box end-->
    <!--box start-->
    <div class="col">
    <div class="dash-box">
      <h6><?php echo $tot_wbal; ?></h6>
      <small class="font-light">Released With Balance</small>
    </div>
    </div>
    <!--box end-->
    <!--box start-->
    <div class="col">
    <div class="dash-box">
      <h6><?php echo $tot_notr; ?></h6>
      <small class="font-light">Not Released</small>
    </div>
    </div>
    <!--box end-->
  </div>
  <!--boxes row end-->
    <!--boxes row start-->
</br>
  <div class="row">
    <!--box start-->
    <div class="col">
    <div class="dash-box">
      <h6><?php echo $tot_ngen; ?></h6>
      <small class="font-light">Invoices Not-Generated</small>
    </div>
    </div>
    <!--box end-->
    <!--box start-->
    <div class="col">
    <div class="dash-box">
      <h6><?php echo $tot_gen; ?></h6>
      <small class="font-light">Invoices Generated</small>
    </div>
    </div>
    <!--box end-->
    <!--box start-->
    <div class="col">
    <div class="dash-box">
      <h6>R <?php echo round($row_totp['value_sum'],2); ?></h6>
      <small class="font-light">Total Ammount</small>
    </div>
    </div>
    <!--box end-->
    <!--box start-->
    <div class="col">
    <div class="dash-box">
      <h6>R <?php echo round($row_tota['paid_sum'],2); ?></h6>
      <small class="font-light">Total Paid</small>
    </div>
    </div>
    <!--box end-->
    <!--box start-->
    <div class="col">
    <div class="dash-box">
      <h6>R <?php echo round($row_totp['value_sum']-$row_tota['paid_sum'],2); ?></h6>
      <small class="font-light">Total Balance</small>
    </div>
    </div>
    <!--box end-->
    <!--box start-->
    <div class="col">
    <div class="dash-box">
      <h6>R <?php echo round($row_tot2['value_sum2'],2); ?></h6>
      <small class="font-light">This Month Invoices</small>
    </div>
    </div>
    <!--box end-->
  </div>
  <!--boxes row end-->
</br>
<h6>Upcoming Shipments</h6>
<small>to view you all shipments go to shipment</small>
<!--main page table--><div class="table-responsive">
<table id="example1" class="main-table">
  <thead>
    <tr>
    <th>HBL</th>  
    <th>Shipper</th>
    <th>Consignee</th>
    <th>Cargo</th>
    <th>POL</th>
    <th>POD</th>
    <th>ETD</th>
    <th>ETA</th>
    <th>Vessel/Voyage</th> 
    <th>View</th>               
</tr>
  </thead>
      <?php
$sql = "SELECT * FROM hbl WHERE c_id='$usee' AND new_system='Y' AND invoice='PENDING'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
// output data of each row
echo "<tbody>";
while($row = mysqli_fetch_array($result)) {
$shipi = $row['qty'];
$mbi = $row['mbl'];
$inv = $row['id'];
$sql_master = "SELECT * FROM mbl WHERE mbl='$mbi'";
$result_master = mysqli_query($conn, $sql_master);
$row_master = mysqli_fetch_array($result_master);

$sql_usum = "SELECT SUM(pakg) AS value_sum FROM contain WHERE hbl ='$shipi'";
$result_usum = mysqli_query($conn, $sql_usum);
$row_usum = mysqli_fetch_array($result_usum);
$sql_cont = "SELECT * FROM contain WHERE hbl='$shipi'";
$result_cont = mysqli_query($conn, $sql_cont);
$contnum = mysqli_num_rows($result_cont);
$row_type = mysqli_fetch_array($result_cont);
  echo "<tr >";
echo " <td>" . $row['qty'] . "</td>";
echo " <td>" . $row['shipper'] . "</td>";
echo " <td>" . $row['consign'] . "</td>";
echo " <td>". $contnum ." X ". $row_type['type'] ." - ". $row_usum['value_sum'] ."</td>";
echo " <td>" . $row['load_port'] . "</td>";
echo " <td>" . $row['dest'] . "</td>";
echo " <td>" . $row['bokdate'] . "</td>";
echo " <td>" . $row_master['est_arrival'] . "</td>";
echo " <td>" . $row_master['ship_name'] . "</td>";
echo "<td> <a class='btn btn-sm btn-ns' href='shipment_view.php?id=".$inv."' ><i class='fa fa-eye' aria-hidden='true'></i></a> </td>";
echo"</tr>";
}
echo"</tbody>";
}
mysqli_close($conn);
?>

</table>


<!--main page table end--></div>
  </div>
  <!--main page end-->



   <!--footer-->
  <?php include('layout/js_bottom.php');?>
  <script>
      $(document).ready(function() {
    $('#example1').DataTable();
} );
    </script>
  </body>
</html>