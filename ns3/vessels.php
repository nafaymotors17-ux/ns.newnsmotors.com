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
                        <h4 class="page-title">Vessels</h4>
                        <div class="ml-auto text-right">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Vessels</li>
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
                                                   
                                                   <h5 class="m-b-0 m-t-5">1</h5>
                                                   <small class="font-light">Total Vessels</small>
                                                </div>
                                                </a>
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col-2">
                                               
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col-2">
                                                
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col-2">
                                                
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col-2">
                                                
                                            </div>
                                    <!-- column -->
                                   <!-- column -->
                                   <div class="col-2">
                                               
                                            </div>
                                    <!-- column -->
                                </div>
                                <!-- row end -->
                                <h5 class="card-title">Vessels</h5>
                                <div class="table-responsive">
<?php
$sql = "SELECT DISTINCT(ship_name) FROM mbl WHERE new_system='Y'". $query_adopt ." ";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    $sr=0;
    $t1 = 0;
    $t2 = 0;
// output data of each row
echo "<table id='example' class='table-nopadd' style='font-size:x-small;'>
<thead>
<tr>
<th>Sr</th>
<th>Vessel</th>
<th>Line</th>
<th>ETA</th>
<th>MBL</th>
<th>HBL</th>
<th>Cont</th>
<th>Invoiced R</th>
<th>M Cost R</th>
<th>Profit R</th>
</tr>
</thead>
<tbody>";
while($row = mysqli_fetch_array($result)) {
    
  $sr=$sr+1;
  $v=$row['ship_name'];
  $sqlv = "SELECT * FROM mbl WHERE ship_name='$v'";
  $resultz = mysqli_query($conn, $sqlv);
  $rowz = mysqli_fetch_array($resultz);
$resultv = mysqli_query($conn, $sqlv);
$rowv_num= mysqli_num_rows($resultv);
$rochi = 0;
$tochi = 0;
$total_invoiced = 0;
$total_mcost = 0;
if($rowv_num>0){
    while($rowv=mysqli_fetch_array($resultv)){
        $mbi=$rowv['mbl'];
        $sqlh = "SELECT * FROM hbl WHERE mbl='$mbi'";
$resulth = mysqli_query($conn, $sqlh);
$rowh_num= mysqli_num_rows($resulth);
$rtinn = 0;
if($rowh_num>0){
    while($rowh = mysqli_fetch_array($resulth)){
        $hbi = $rowh['qty'];
        $sql_d = "SELECT * FROM contain WHERE hbl='$hbi'";
$result_d = mysqli_query($conn, $sql_d);
$rowd = mysqli_num_rows($result_d);
$rtinn = $rtinn + $rowd;
    }
}








$sql_a1 = "SELECT SUM(p_total) AS p_total,SUM(m_cost) AS mcost FROM hbl WHERE mbl='$mbi'";
$result_a1 = mysqli_query($conn, $sql_a1);
$rowa1 = mysqli_fetch_array($result_a1);


$total_invoiced = $total_invoiced + $rowa1['p_total'];
$total_mcost = $total_mcost + $rowa1['mcost'];
$rochi = $rochi + $rtinn;
$tochi = $tochi + $rowh_num;
    }
}


  echo "<tr >";
  echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $sr . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['ship_name'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $rowz['sline'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $rowz['est_arrival'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $rowv_num . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $tochi . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $rochi . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . round($total_invoiced,2) . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . round($total_mcost,2) . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . round($total_invoiced-$total_mcost,2) . "</td>";
echo"</tr>";
$t1 = $t1 + $total_invoiced;
$t2 = $t2 + $total_mcost;
}
echo"</tbody>
<tfoot>
<tr>
<td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;text-align:right;' colspan='7'>Total</td>
<td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;font-weight:bold;'>" . round($t1,2) . "</td>
<td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;font-weight:bold;'>" . round($t2,2) . "</td>
<td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;font-weight:bold;'>" . round($t1-$t2,2) . "</td>
</tr>
</tfoot>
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
