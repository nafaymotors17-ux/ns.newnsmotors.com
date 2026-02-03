<?php
include('connect.php');
include('auth.php');

$query_adopt = "";
$act = $_GET['act'];
if($act=="all"){
    $query_adopt = "";
}elseif($act=="notpaid"){
    $query_adopt = "AND p_status!='PAID' AND p_total!='0'";
}elseif($act=="paid"){
    $query_adopt = "AND p_status='PAID'";
}elseif($act=="wpay"){
    $query_adopt = "AND r_status='RELEASED-PAYMENT'";
}elseif($act=="wbal"){
    $query_adopt = "AND r_status='RELEASED-BALANCE'";
}elseif($act=="notr"){
    $query_adopt = "AND r_status='NOT-RELEASED'";
}


$sql_1 = "SELECT * FROM hbl WHERE new_system='Y'";
$result_1 = mysqli_query($conn, $sql_1);
$tot_hbl = mysqli_num_rows($result_1);
$sql_2 = "SELECT * FROM hbl WHERE p_status='PAID' AND new_system='Y'";
$result_2 = mysqli_query($conn, $sql_2);
$tot_paid = mysqli_num_rows($result_2);
$sql_3 = "SELECT * FROM hbl WHERE p_status!='PAID' AND new_system='Y' AND p_total!='0'";
$result_3 = mysqli_query($conn, $sql_3);
$tot_notpaid = mysqli_num_rows($result_3);
$sql_4 = "SELECT * FROM hbl WHERE r_status='RELEASED-BALANCE' AND new_system='Y'";
$result_4 = mysqli_query($conn, $sql_4);
$tot_wbal = mysqli_num_rows($result_4);
$sql_5 = "SELECT * FROM hbl WHERE r_status='RELEASED-PAYMENT' AND new_system='Y'";
$result_5 = mysqli_query($conn, $sql_5);
$tot_wpay = mysqli_num_rows($result_5);
$sql_6 = "SELECT * FROM hbl WHERE r_status='NOT-RELEASED' AND new_system='Y'";
$result_6 = mysqli_query($conn, $sql_6);
$tot_notr = mysqli_num_rows($result_6);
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
                        <h4 class="page-title">Shipments Vessel</h4>
                        <div class="ml-auto text-right">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Shipments Vessel</li>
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
                                                <a href="shipments_a.php?act=all"><div class="bg-dark p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5"><?php echo $tot_hbl; ?></h5>
                                                   <small class="font-light">Total Shipments</small>
                                                </div>
                                                </a>
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col-2">
                                                <a href="shipments_a.php?act=notpaid"><div class="bg-danger p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5"><?php echo $tot_notpaid; ?></h5>
                                                   <small class="font-light">Balances Outstanding</small>
                                                </div>
                                                </a>
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col-2">
                                                <a href="shipments_a.php?act=paid"><div class="bg-primary p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5"><?php echo $tot_paid; ?></h5>
                                                   <small class="font-light">Full Paid</small>
                                                </div>
                                                </a>
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col-2">
                                                <a href="shipments_a.php?act=wpay"><div class="bg-dark p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5"><?php echo $tot_wpay; ?></h5>
                                                   <small class="font-light">Realesed with Payment</small>
                                                </div>
                                                </a>
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col-2">
                                                <a href="shipments_a.php?act=wbal"><div class="bg-dark p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5"><?php echo $tot_wbal; ?></h5>
                                                   <small class="font-light">Released with Balance</small>
                                                </div>
                                                </a>
                                            </div>
                                    <!-- column -->
                                   <!-- column -->
                                   <div class="col-2">
                                                <a href="shipments_a.php?act=notr"><div class="bg-success p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5"><?php echo $tot_notr; ?></h5>
                                                   <small class="font-light">Not Released</small>
                                                </div>
                                                </a>
                                            </div>
                                    <!-- column -->
                                </div>
                                <!-- row end -->
                                <h5 class="card-title">Shipments</h5>
                                <div class="table-responsive">
<?php
$sql = "SELECT * FROM hbl WHERE new_system='Y'". $query_adopt ." ";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
// output data of each row
echo "<table id='example' class='table-nopadd' style='font-size:x-small;'>
<thead>
<tr>
<th>Inv#</th>
<th>HBL</th>
<th>Shipper</th>
<th>Consignee</th>
<th>Cargo</th>
<th>Line</th>
<th>Vessel</th>
<th>ETD</th>
<th>ETA</th>
<th>Total</th>
<th>M_Cost</th>
<th>Profit</th>
<th>Action</th>
</tr>
</thead>
<tbody>";
while($row = mysqli_fetch_array($result)) {
$shipi = $row['qty'];
$mbli = $row['mbl']; 
$sqm = "SELECT * FROM mbl WHERE mbl='$mbli'";
$resultm = mysqli_query($conn, $sqm);
$rowm = mysqli_fetch_array($resultm);
$sql_usum = "SELECT SUM(pakg) AS value_sum FROM contain WHERE hbl ='$shipi'";
$result_usum = mysqli_query($conn, $sql_usum);
$row_usum = mysqli_fetch_array($result_usum);
$sql_cont = "SELECT * FROM contain WHERE hbl='$shipi'";
$result_cont = mysqli_query($conn, $sql_cont);
$contnum = mysqli_num_rows($result_cont);
$row_type = mysqli_fetch_array($result_cont);
  echo "<tr >";
echo "<td class='mouseover' style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['id'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['qty'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['shipper'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['consign'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>". $contnum ." X ". $row_type['type'] ." - ". $row_usum['value_sum'] ."</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $rowm['sline'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $rowm['ship_name'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['bokdate'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $rowm['est_arrival'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['p_total'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['m_cost'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . round($row['p_total']-$row['m_cost'],2) . "</td>";
echo "<td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'> <a href='shipments_view.php?id=" . $row['id'] . "' class='btn btn-success btn-sm'><i class='mdi mdi-eye'></i></a></td>";
echo"</tr>";
}
echo"</tbody>
</table>";
}
mysqli_close($conn);
?>
                                </div>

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
    </script>
    
</body>

</html>
