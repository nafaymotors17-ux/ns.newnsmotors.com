<?php
include('connect.php');
include('auth.php');
$balance = 0;
$rel_button="disabled";
$query_adopt = "";
$ship_id = $_GET['id'];

$sql_1 = "SELECT * FROM hbl WHERE id='$ship_id'";
$result_1 = mysqli_query($conn, $sql_1);
$row1 = mysqli_fetch_array($result_1);
$hbl = $row1['qty'];
$sql_3 = "SELECT SUM(paid) AS paid_ammount FROM hbl_recipt WHERE inv='$ship_id'";
$result_3 = mysqli_query($conn, $sql_3);
$row3 = mysqli_fetch_array($result_3);
$toti = $row1['p_total'];
$paidi = $row3['paid_ammount'];
$balance = $toti-$paidi;
$mbl = $row1['mbl'];
$sql_2 = "SELECT * FROM mbl WHERE mbl='$mbl'";
$result_2 = mysqli_query($conn, $sql_2);
$row2 = mysqli_fetch_array($result_2);

if($row1['r_status']=="RELEASED-PAYMENT" or $row1['r_status']=="RELEASED-BALANCE"){
    $rel_button="";
}else{
    $rel_button="disabled";
}


?>
<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon.png">
    <title>NS FORWARDING</title>
    <!-- Custom CSS -->
    <link rel="stylesheet" type="text/css" href="assets/extra-libs/multicheck/multicheck.css">
    <link href="assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.css" rel="stylesheet">
    <link href="dist/css/style.min.css" rel="stylesheet">
	<link href="css/style.css" rel="stylesheet">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->

</head>

<body>
    <!-- ============================================================== -->
    <!-- Preloader - style you can find in spinners.css -->
    <!-- ============================================================== -->
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
        <?php include('header.php') ?>
        <!-- ============================================================== -->
        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-12 d-flex no-block align-items-center">
                        <h4 class="page-title">Shipment</h4>
                        <div class="ml-auto text-right">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Shipment</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- End Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid">
                <!-- ============================================================== -->
                <!-- Start Page Content -->
                <!-- ============================================================== -->

                        <div class="card">
                            <div class="card-body">
                                <!-- row start -->
                                <div class="row">
                                    <!-- column -->
                                    <div class="col-2">
                                                <div class="bg-dark p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5">0</h5>
                                                   <small class="font-light">Cont - Unit</small>
                                                </div>
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col-2">
                                                <div class="bg-dark p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5"><?php echo $row1['r_status']; ?></h5>
                                                   <small class="font-light">Release Status</small>
                                                </div>
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col-2">
                                                <div class="bg-dark p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5">R <?php echo round($toti,2); ?> </h5>
                                                   <small class="font-light">Total</small>
                                                </div>
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col-2">
                                                <div class="bg-dark p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5">R <?php echo round($paidi,2); ?></h5>
                                                   <small class="font-light">Paid</small>
                                                </div>
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col-2">
                                               <div class="bg-danger p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5">R <?php echo round($balance,2); ?></h5>
                                                   <small class="font-light">Balance</small>
                                                </div>
                                            </div>
                                    <!-- column -->
                                   <!-- column -->
                                   <div class="col-2">
                                                <div class="bg-success p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5"><?php echo $row1['p_status']; ?></h5>
                                                   <small class="font-light">Payment Status</small>
                                                </div>
                                            </div>
                                    <!-- column -->
                                </div>
                                <!-- row end -->
                                </br>
                                <div class="row" >
                                    <div class="col" align="right">
                                        Inv: <input type="txt" name="id" value="<?php echo $row1['id']; ?>" style="width:60%;font-size:x-small;" readonly/>
                                    </div>
                                    <div class="col" align="right">
                                        Hbl: <input type="txt" name="" value="<?php echo $row1['qty']; ?>" style="width:60%;font-size:x-small;" readonly/>
                                    </div>
                                    <div class="col" align="right">
                                        Shipper: <input type="txt" name="" value="<?php echo $row1['shipper']; ?>" style="width:60%;font-size:x-small;" readonly/>
                                    </div>
                                    <div class="col" align="right">
                                        Consignee: <input type="txt" name="" value="<?php echo $row1['consign']; ?>" style="width:60%;font-size:x-small;" readonly/>
                                    </div>
                                </div>
                                <div class="row" style="margin-top:2px;">
                                    <div class="col" align="right">
                                        Port of Recipt: <input type="txt" name="id" value="<?php echo $row2['load_port']; ?>" style="width:60%;font-size:x-small;" readonly/>
                                    </div>
                                    <div class="col" align="right">
                                        Port of Loading: <input type="txt" name="" value="<?php echo $row1['load_port']; ?>" style="width:60%;font-size:x-small;" readonly/>
                                    </div>
                                    <div class="col" align="right">
                                        Port of Discharge: <input type="txt" name="" value="<?php echo $row1['dest']; ?>" style="width:60%;font-size:x-small;" readonly/>
                                    </div>
                                    <div class="col" align="right">
                                        Place of Delivery: <input type="txt" name="" value="<?php echo $row2['dest_port']; ?>" style="width:60%;font-size:x-small;" readonly/>
                                    </div>
                                </div>
                                <div class="row" style="margin-top:2px;">
                                    <div class="col" align="right">
                                        Vessel: <input type="txt" name="id" value="<?php echo $row2['ship_name']; ?>" style="width:60%;font-size:x-small;" readonly/>
                                    </div>
                                    <div class="col" align="right">
                                        ETD: <input type="txt" name="" value="<?php echo $row1['bokdate']; ?>" style="width:60%;font-size:x-small;" readonly/>
                                    </div>
                                    <div class="col" align="right">
                                        ETA: <input type="txt" name="" value="<?php echo $row2['est_arrival']; ?>" style="width:60%;font-size:x-small;" readonly/>
                                    </div>
                                    <div class="col" align="right">
                                        ROE: <input type="txt" name="" value="<?php echo $row2['roe']; ?>" style="width:60%;font-size:x-small;" readonly/>
                                    </div>
                                </div>
                                <div class="row" style="margin-top:2px;">
                                    <div class="col" align="right">
                                         Master: <input type="txt" name="id" value="<?php echo $row1['m_cost']; ?>" style="width:60%;font-size:x-small;" readonly/>
                                    </div>
                                    <div class="col" align="right">
                                        Invoice Status: <input type="txt" name="id" value="<?php echo $row1['invoice']; ?>" style="width:60%;font-size:x-small;" readonly/>
                                    </div>
                                    <div class="col" align="right">
                                        Approve Date: <input type="txt" name="" value="<?php echo $row1['apr_date']; ?>" style="width:60%;font-size:x-small;" readonly/>
                                    </div>
                                    <div class="col" align="right">
                                        Approve By: <input type="txt" name="" value="<?php echo $row1['aprr']; ?>" style="width:60%;font-size:x-small;" readonly/>
                                    </div>
                                </div>
                                <div class="row" style="margin-top:2px;">
                                    <div class="col" align="right">
                                    </div>
                                    <div class="col" align="right">
                                        Release Status: <input type="txt" name="id" value="<?php echo $row1['r_status']; ?>" style="width:60%;font-size:x-small;" readonly/>
                                    </div>
                                    <div class="col" align="right">
                                        Release Date: <input type="txt" name="" value="<?php echo $row1['r_date']; ?>" style="width:60%;font-size:x-small;" readonly/>
                                    </div>
                                    <div class="col" align="right">
                                        Release By: <input type="txt" name="" value="<?php echo $row1['r_by']; ?>" style="width:60%;font-size:x-small;" readonly/>
                                    </div>
                                </div>
                                <form action="update_remarks.php" method="GET" target="_blank"> 
                                <div class="row" style="margin-top:2px;">
                                    
                                    <div class="col" align="right">
                                        Remarks: <input type="txt" name="remarks" value="<?php echo $row1['remarks']; ?>" style="width:80%;font-size:x-small;" />
                                        
                                    </div>
                                </div>
                                 <input type="hidden" name="ship_id3" value="<?php echo $ship_id; ?>">
                                <div class="row" style="margin-top:2px;">
                                    <div class="col" align="center">
                                        <button type="submit" class='btn btn-info btn-sm' style="font-size:x-small;" onclick="location.reload()">Update Remarks</button>
                                    </div>
                                    </form>
                                    <div class="col" align="center">
                                        <a href='ns_an.php?hbl=<?php echo $hbl; ?>' class='btn btn-info btn-sm' style="font-size:x-small;">View / Send ANF</a>
                                    </div>
                                    <div class="col" align="center">
                                        <a href='ns_inv.php?hbl=<?php echo $hbl; ?>' class='btn btn-info btn-sm' style="font-size:x-small;">View / Approve Invoice</a>
                                    </div>
                                    <div class="col" align="center">
                                        <a href='inv_mail.php?hbl=<?php echo $hbl; ?>' class='btn btn-info btn-sm' style="font-size:x-small;">Send Invoice</a>
                                    </div>
                                    <div class="col" align="center">
                                        <a href='#' class='btn btn-info btn-sm' data-toggle='modal' data-target='#exampleModalCenter' style="font-size:x-small;">+ Add History</a>
                                    </div>
                                    <div class="col" align="center">
                                        <a href='#' class='btn btn-info btn-sm' data-toggle='modal' data-target='#exampleModalCenter1' style="font-size:x-small;">+ Add Payment</a>
                                    </div>
                                    <div class="col" align="center">
                                        <a href='#' class='btn btn-info btn-sm' data-toggle='modal' data-target='#exampleModalCenter2' style="font-size:x-small;">Release</a>
                                    </div>
                                </div>
                                 <!--TABLE-->
                                <h5 class="card-title">Containers</h5>
                                <div class="table-responsive">
<?php
$sql212 = "SELECT * FROM contain WHERE hbl='$hbl'";
$result212 = mysqli_query($conn, $sql212);
if (mysqli_num_rows($result212) > 0) {
// output data of each row
echo "<table class='table-nopadd' style='font-size:x-small;'>
<thead>
<tr>
<th>ID</th>
<th>Cont</th>
<th>Seal</th>
<th>Type</th>
<th>Units</th>
<th>Goods</th>
<th>KG</th>
<th>M3</th>
</tr>
</thead>
<tbody>";
while($row212 = mysqli_fetch_array($result212)) {
  echo "<tr >";
echo "<td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row212['id'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row212['cont'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row212['seal'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row212['type'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row212['pakg'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row212['goods'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row212['kg'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row212['cbm'] . "</td>";
echo"</tr>";
}
echo"</tbody>
</table>";
}

?>
                                </div>
                                <!--TABLE END-->
                                <!--TABLE-->
                                <h5 class="card-title">Shipment History</h5>
                                <div class="table-responsive">
<?php
$sql = "SELECT * FROM hbl_hist WHERE inv='$ship_id' OR hbl='$hbl'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
// output data of each row
echo "<table  class='table-nopadd' style='font-size:x-small;'>
<thead>
<tr>
<th>Date</th>
<th>Details</th>
<th>User</th>
</tr>
</thead>
<tbody>";
while($row = mysqli_fetch_array($result)) {
  echo "<tr >";
echo "<td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['addedon'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['detail'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['addby'] . "</td>";

echo"</tr>";
}
echo"</tbody>
</table>";
}
?>
                                </div>
                                <!--TABLE END-->
                                <!--TABLE-->
                                <h5 class="card-title">Payment History</h5>
                                <div class="table-responsive">
<?php
$sql21 = "SELECT * FROM hbl_recipt WHERE inv='$ship_id' OR hbl='$hbl'";
$result21 = mysqli_query($conn, $sql21);
if (mysqli_num_rows($result21) > 0) {
// output data of each row
echo "<table  class='table-nopadd' style='font-size:x-small;'>
<thead>
<tr>
<th>Recipt #</th>
<th>INV #</th>
<th>BL</th>
<th>Ammount (R)</th>
<th>Mode</th>
<th>Date</th>
<th>User</th>
</tr>
</thead>
<tbody>";
while($row21 = mysqli_fetch_array($result21)) {
  echo "<tr >";
echo "<td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row21['id'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row21['inv'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row21['hbl'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row21['paid'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row21['mode'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row21['addedon'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row21['addby'] . "</td>";

echo"</tr>";
}
echo"</tbody>
</table>";
}
mysqli_close($conn);
?>
                                </div>
                                <!--TABLE END-->

                            </div>
                        </div>
                    </div>
                </div>
                <!-- ============================================================== -->
                <!-- End PAge Content -->
                <!-- ============================================================== -->
                <!-- ============================================================== -->
                <!-- Right sidebar -->
                <!-- ============================================================== -->
                <!-- .right-sidebar -->
                <!-- ============================================================== -->
                <!-- End Right sidebar -->
                <!-- ============================================================== -->
            </div>
            <!-- ============================================================== -->
            <!-- End Container fluid  -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
          <?php include('footer.php') ?>
            <!-- ============================================================== -->
            <!-- End footer -->
            <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="assets/libs/jquery/dist/jquery.min.js"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="assets/libs/popper.js/dist/umd/popper.min.js"></script>
    <script src="assets/libs/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js"></script>
    <script src="assets/extra-libs/sparkline/sparkline.js"></script>
    <!--Wave Effects -->
    <script src="dist/js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="dist/js/custom.min.js"></script>
    <!-- this page js -->
    <script src="assets/extra-libs/multicheck/datatable-checkbox-init.js"></script>
    <script src="assets/extra-libs/multicheck/jquery.multicheck.js"></script>
    <script src="assets/extra-libs/DataTables/datatables.min.js"></script>
    <script>
        /****************************************
         *       Basic Table                   *
         ****************************************/
        $('#example').DataTable();
        $('#example1').DataTable();
    </script>
    <script>
        $('#myModal').on('shown.bs.modal', function () {
  $('#myInput').trigger('focus')
})
    </script>
   <!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Add New History</h5>
        
      </div>
      <form action="add_new_shiphist.php" method="GET" target="_blank">
      <div class="modal-body">
        <input type="txt" name="ship_histdetail" placeholder="Details" style="width:100%;"/></br>
         <input type="hidden" name="ship_id" value="<?php echo $ship_id; ?>">
         <input type="hidden" name="ship_hbl" value="<?php echo $hbl; ?>">
        <span>Click on Save Changes Then Click on Close</span>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="location.reload()">Close</button>
        <button class="btn btn-primary"  type="submit" name="submit">Save changes</button>
      </div>
      </form>
    </div>
  </div>
</div>
<!--model end-->
 <!-- Modal -->
<div class="modal fade" id="exampleModalCenter1" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Add New Payment</h5>
        
      </div>
      <form action="add_new_payment.php" method="GET" target="_blank">
      <div class="modal-body" align="right">
        Total R:<input type="txt" name="total_r"  style="width:80%;" value="<?php echo $toti; ?>" readonly/></br>
        Paid R:<input type="txt" name="paid_r"  style="width:80%;margin-top:2px;" value="<?php echo $paidi; ?>" readonly/></br>
        Due R:<input type="txt" name="due_r"  style="width:80%;margin-top:2px;" value="<?php echo $balance; ?>" readonly /></br>
        Status: <select name="pay_status" style="width:80%;margin-top:2px;">
            <option value="<?php echo $row1['p_status']; ?>"><?php echo $row1['p_status']; ?></option>
            <option value="DUE">DUE</option>
            <option value="PARTIAL-PAID">PARTIAL-PAID</option>
            <option value="PAID">PAID</option>
        </select></br>
        <span>Enter Current Payment Details</span></br>
        Paid R:<input type="txt" name="pay_ammount" style="width:80%;margin-top:2px;"   /></br>
        Mode:<input type="txt" name="pay_mode" style="width:80%;margin-top:2px;"   value="FNB"/></br>
        <input type="hidden" name="ship_id2" value="<?php echo $ship_id; ?>">
         <input type="hidden" name="ship_hbl2" value="<?php echo $hbl; ?>">
        <span>Click on Save Changes Then Click on Close</span>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="location.reload()">Close</button>
        <button class="btn btn-primary"  type="submit" name="submit">Save changes</button>
      </div>
      </form>
    </div>
  </div>
</div>
<!--model end--> 
<!-- Modal -->
<div class="modal fade" id="exampleModalCenter2" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Release Shipment</h5>
        
      </div>
      <form action="release_shipment.php" method="GET" target="_blank">
      <div class="modal-body" align="right">
          
        Total R:<input type="txt" name="total_r"  style="width:80%;" value="<?php echo $toti; ?>" readonly/></br>
        Paid R:<input type="txt" name="paid_r"  style="width:80%;margin-top:2px;" value="<?php echo $paidi; ?>" readonly/></br>
        Due R:<input type="txt" name="due_r"  style="width:80%;margin-top:2px;" value="<?php echo $balance; ?>" readonly /></br>
        Payment:<input type="txt" name="due_r"  style="width:80%;margin-top:2px;" value="<?php echo $row1['p_status']; ?>" readonly /></br>
        <span>Enter Release Details</span></br>
        Status: <select name="rel_status" style="width:80%;margin-top:2px;">
            <option value="<?php echo $row1['r_status']; ?>"><?php echo $row1['r_status']; ?></option>
            <option value="NOT-RELEASED">NOT-RELEASED</option>
            <option value="RELEASED-PAYMENT">RELEASED-PAYMENT</option>
            <option value="RELEASED-BALANCE">RELEASED-BALANCE</option>
        </select></br>
        
       
        <input type="hidden" name="ship_id4" value="<?php echo $ship_id; ?>">
         <input type="hidden" name="ship_hbl4" value="<?php echo $hbl; ?>">
        <span>Click on Save Changes Then Click on Close</span>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="location.reload()">Close</button>
        <button type="button" class="btn btn-success" onclick="location.href='rel_mail.php?hbl=<?php echo $hbl; ?>'" <?php echo $rel_button; ?>>Generate</button>
        <button class="btn btn-primary"  type="submit" name="submit">Release</button>
      </div>
      </form>
    </div>
  </div>
</div>
<!--model end--> 
</body>

</html>
