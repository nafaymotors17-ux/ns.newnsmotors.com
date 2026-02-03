<?php 
include('connect2.php');
include('auth2.php');
$usee = $_SESSION['c_id'];
$sql_a = "SELECT SUM(p_total) AS tot_invoice FROM hbl WHERE c_id='$usee' AND new_system='Y'";
$result_a = mysqli_query($conn, $sql_a);
$tot_ship = mysqli_fetch_array($result_a);
$sql_n = "SELECT SUM(paid) AS tot_paid FROM hbl_recipt WHERE c_id='$usee'";
$result_n = mysqli_query($conn, $sql_n);
$tot_recipt = mysqli_fetch_array($result_n);

$sql_4 = "SELECT * FROM hbl WHERE c_id='$usee' AND r_status='RELEASED-BALANCE' AND new_system='Y'";
$result_4 = mysqli_query($conn, $sql_4);
$tot_wbal = mysqli_num_rows($result_4);
$sql_5 = "SELECT * FROM hbl WHERE c_id='$usee' AND r_status='RELEASED-PAYMENT' AND new_system='Y'";
$result_5 = mysqli_query($conn, $sql_5);
$tot_wpay = mysqli_num_rows($result_5);
$sql_6 = "SELECT * FROM hbl WHERE c_id='$usee' AND r_status='NOT-RELEASED' AND new_system='Y'";
$result_6 = mysqli_query($conn, $sql_6);
$tot_notr = mysqli_num_rows($result_6);







$homei="";
$shipi="";
$accounti="active";
?>
<!doctype html>
<html lang="en">
  <head>
    <title>Accounts - NS Forwarding</title>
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
      <h6>R <?php echo round($tot_ship['tot_invoice'],2); ?></h6>
      <small class="font-light">Total Ammount</small>
    </div>
    </div>
    <!--box end-->
    <!--box start-->
    <div class="col">
    <div class="dash-box">
      <h6>R <?php echo round($tot_recipt['tot_paid'],2); ?></h6>
      <small class="font-light">Paid</small>
    </div>
    </div>
    <!--box end-->
    <!--box start-->
    <div class="col">
    <div class="dash-box">
      <h6>R <?php echo round($tot_ship['tot_invoice']-$tot_recipt['tot_paid'],2); ?></h6>
      <small class="font-light">Balance</small>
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
   
</br>
<h6>Shipments</h6>
<!--main page table--><div class="table-responsive">
<table id="example1" class="main-table">
  <thead>
    <tr>
    <th>INV</th>
    <th>HBL</th>  
    <th>Consignee</th>
    <th>Cargo</th>
    <th>Vessel/Voyage</th>
    <th>ETD</th>
    <th>ETA</th>
    <th>Total </th>
    <th>Paid</th>
    <th>Balance</th>
    <th>Payment</th>
    <th>Release</th>
    <th>View</th>                
</tr>
  </thead>
  <?php
$sql = "SELECT * FROM hbl WHERE c_id='$usee' AND p_total!='0'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
// output data of each row
$n_total=0;
    $n_paid=0;
    $n_balance=0;
echo "<tbody>";
while($row = mysqli_fetch_array($result)) {
$shipi = $row['qty'];
$mbi = $row['mbl'];
$inv = $row['id'];
$sql_master = "SELECT * FROM mbl WHERE mbl='$mbi'";
$result_master = mysqli_query($conn, $sql_master);
$row_master = mysqli_fetch_array($result_master);
$sql_pay = "SELECT SUM(paid) AS payment FROM hbl_recipt WHERE inv ='$inv' AND c_id='$usee'";
$result_pay = mysqli_query($conn, $sql_pay);
$row_pay = mysqli_fetch_array($result_pay);
$total_d = $row['p_total'];
$total_p = $row_pay['payment'];
$total_b = $row['p_total']-$row_pay['payment'];
$sql_usum = "SELECT SUM(pakg) AS value_sum FROM contain WHERE hbl ='$shipi'";
$result_usum = mysqli_query($conn, $sql_usum);
$row_usum = mysqli_fetch_array($result_usum);
$sql_cont = "SELECT * FROM contain WHERE hbl='$shipi'";
$result_cont = mysqli_query($conn, $sql_cont);
$contnum = mysqli_num_rows($result_cont);
$row_type = mysqli_fetch_array($result_cont);
  echo "<tr >";
  echo " <td>" . $row['id'] . "</td>";
echo " <td>" . $row['qty'] . "</td>";
echo " <td>" . $row['consign'] . "</td>";
echo " <td>". $contnum ." X ". $row_type['type'] ." - ". $row_usum['value_sum'] ."</td>";
echo " <td>" . $row_master['ship_name'] . "</td>";
echo " <td>" . $row['bokdate'] . "</td>";
echo " <td>" . $row_master['est_arrival'] . "</td>";
echo " <td>" . $total_d . "</td>";
echo " <td>" . $total_p . "</td>";
echo " <td>" . $total_b . "</td>";
echo " <td>" . $row['p_status'] . "</td>";
echo " <td>" . $row['r_status'] . "</td>";
echo "<td> <a class='btn btn-sm btn-ns' href='shipment_view.php?id=".$inv."' ><i class='fa fa-eye' aria-hidden='true'></i></a> </td>";
echo"</tr>";
$n_total=$n_total+$total_d;
    $n_paid=$n_paid+$total_p;
}
$n_balance=$n_total-$n_paid;
echo"</tbody><tfoot>
<tr>
<td colspan='7' style='text-align:right;'>Total</td>
<td  style='font-weight:bold;'>" . $n_total . "</td>
<td style='font-weight:bold;'>" . $n_paid . "</td>
<td style='font-weight:bold;'>" . $n_balance . "</td>
<td colspan='3'></td>
</tr>
</tfoot>";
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