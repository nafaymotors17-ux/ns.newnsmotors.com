<?php
include('connect.php');
include('auth.php');
$usee = $_SESSION['username'];
$sql_1 = "SELECT * FROM users_sho WHERE user_nom ='$usee'";
$result_1 = mysqli_query($conn, $sql_1);
$row_client = mysqli_fetch_array($result_1);


$sql_a = "SELECT * FROM hbl WHERE new_system='Y'";
$result_a = mysqli_query($conn, $sql_a);
$tot_hbl = mysqli_num_rows($result_a);
$sql_b = "SELECT * FROM users_nor";
$result_b = mysqli_query($conn, $sql_b);
$tot_client = mysqli_num_rows($result_b);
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

$sql_c = "SELECT SUM(p_total) AS total_g, SUM(m_cost) AS total_c FROM hbl WHERE new_system='Y'";
$result_c = mysqli_query($conn, $sql_c);
$rowc = mysqli_fetch_array($result_c);
$sql_d = "SELECT SUM(paid) AS total_paid FROM hbl_recipt";
$result_d = mysqli_query($conn, $sql_d);
$rowd = mysqli_fetch_array($result_d);
$monthi = date("m");
$sql_m = "SELECT SUM(p_total) AS total_gm, SUM(m_cost) AS total_cm FROM hbl WHERE new_system='Y' AND monthi='$monthi'";
$result_m = mysqli_query($conn, $sql_m);
$rowm = mysqli_fetch_array($result_m);

$sql_x = "SELECT SUM(paid) AS total_paidm FROM hbl_recipt WHERE monthi='$monthi'";
$result_x = mysqli_query($conn, $sql_x);
$rowx = mysqli_fetch_array($result_x);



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
    <link href="assets/libs/flot/css/float-chart.css" rel="stylesheet">
    <!-- Custom CSS -->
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

        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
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
                        <h4 class="page-title">Dashboard</h4>
                        <div class="ml-auto text-right">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Library</li>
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
                <!-- Sales Cards  -->
                <!-- ============================================================== -->
                
                <!-- ============================================================== -->
                <!-- Sales chart -->
                <!-- ============================================================== -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <!-- row start -->
                                <div class="row">
                                    <!-- column -->
                                    <div class="col">
                                                <div class="bg-dark p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5"><?php echo $row_client['user_nom']; ?></h5>
                                                   <small class="font-light">Logged In</small>
                                                </div>
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col">
                                                <div class="bg-dark p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5"><?php echo $row_client['user_naam']; ?></h5>
                                                   <small class="font-light">Name</small>
                                                </div>
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col">
                                                <div class="bg-dark p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5"><?php echo $row_client['user_role']; ?></h5>
                                                   <small class="font-light">Clearance</small>
                                                </div>
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col">
                                                <a href="logout.php"><div class="bg-dark p-10 text-white text-center">
                                                  
                                                   <h5 class="m-b-0 m-t-5">Logout</h5>
                                                   <small class="font-light"> .</small>
                                                </div>
                                                </a>
                                            </div>
                                    <!-- column -->
                                    
                                </div>
                                <!-- row end -->
                                </br>
                                <!-- row start -->
                                <div class="row">
                                    <!-- column -->
                                    <div class="col-2">
                                                <a href="client.php?act=na">
                                                <div class="bg-dark p-10 text-white text-center">
                                                   <i class="fa fa-user m-b-5 font-16"></i>
                                                   <h5 class="m-b-0 m-t-5"><?php echo $tot_client; ?></h5>
                                                   <small class="font-light">Total Companies</small>
                                                </div>
                                                </a>
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col-2">
                                        <a href="shipments_a.php?act=all">
                                                <div class="bg-dark p-10 text-white text-center">
                                                   <i class="fas fa-ship m-b-5 font-16"></i>
                                                   <h5 class="m-b-0 m-t-5"><?php echo $tot_hbl; ?></h5>
                                                   <small class="font-light">Total Shipments</small>
                                                </div>
                                                </a>
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col-2">
                                               <a href="shipments_a.php?act=notpaid">
                                                   <div class="bg-dark p-10 text-white text-center">
                                                   <i class="fas fa-dollar-sign m-b-5 font-16"></i>
                                                   <h5 class="m-b-0 m-t-5"><?php echo $tot_notpaid; ?></h5>
                                                   <small class="font-light">Balances</small>
                                                </div>
                                                </a>
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col-2">
                                                <a href="shipments_a.php?act=wpay">
                                                    <div class="bg-dark p-10 text-white text-center">
                                                   <i class="fas fa-ship m-b-5 font-16"></i>
                                                   <h5 class="m-b-0 m-t-5"><?php echo $tot_wpay; ?></h5>
                                                   <small class="font-light">Released With Payment</small>
                                                </div>
                                                </a>
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col-2">
                                                <a href="shipments_a.php?act=wbal">
                                                    <div class="bg-dark p-10 text-white text-center">
                                                   <i class="fas fa-ship m-b-5 font-16"></i>
                                                   <h5 class="m-b-0 m-t-5"><?php echo $tot_wbal; ?></h5>
                                                   <small class="font-light">Released With Balance</small>
                                                </div>
                                                </a>
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col-2">
                                                <a href="shipments_a.php?act=notr">
                                                    <div class="bg-dark p-10 text-white text-center">
                                                   <i class="fas fa-boxes m-b-5 font-16"></i>
                                                   <h5 class="m-b-0 m-t-5"><?php echo $tot_notr; ?></h5>
                                                   <small class="font-light">Not Released</small>
                                                </div>
                                                </a>
                                            </div>
                                    <!-- column -->
                                </div>
                                <!-- row end -->
                                </br>
                                <!-- row start -->
                                <div class="row">
                                    <div class="col-12">
                                        <h5>Accounts</h5>
                                        <table class="dash-table">
                                            <tr>
                                                <td>Total Sale: <a href="#">R <?php echo round($rowc['total_g'],2);?></a></td>
                                                <td>Total M_Cost: <a href="#">R <?php echo round($rowc['total_c'],2);?></a></td>
                                                <td>Total Profit: <a href="#">R <?php echo round($rowc['total_g']-$rowc['total_c'],2);?></a></td>
                                                <td>Total Recieved: <a href="#">R <?php echo round($rowd['total_paid'],2);?></a></td>
                                                <td>Total Balance: <a href="#">R <?php echo round($rowc['total_g']-$rowd['total_paid'],2);?></a></td>
                                            </tr>
                                            <tr>
                                                <td>This Month Sale: <a href="#">R <?php echo round($rowm['total_gm'],2);?></a></td>
                                                <td>This Month M_Cost: <a href="#">R <?php echo round($rowm['total_cm'],2);?></a></td>
                                                <td>This Month Profit: <a href="#">R <?php echo round($rowm['total_gm']-$rowm['total_cm'],2);?></a></td>
                                                <td>This Month Recieved: <a href="#">R <?php echo round($rowx['total_paidm'],2);?></a></td>
                                                <td>This Month Balance: <a href="#">R <?php echo round($rowm['total_gm']-$rowx['total_paidm'],2);?></a></td>
                                                
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                <!-- row end -->
                                </br>
                                <!-- row start -->
                                <div class="row">
                                    <div class="col-12">
                                        <h5>Upcoming Vessels</h5>
                                        <table class="dash-table">
                                            
                                            <tr>
                                                <td colspan="3" style="text-align:center;font-size:large;font-weight:bold;"><a href="vessels.php" style="color:red;font-family:Arial Black;padding:10px;"> View Vessels Schedule</a></td>
                                                
                                            </tr>
                                           
                                           
                                        </table>
                                    </div>
                                </div>
                                <!-- row end -->
                                
                                
                                
                                
                                
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ============================================================== -->
                <!-- Sales chart -->
                <!-- ============================================================== -->
                <!-- ============================================================== -->
                <!-- Recent comment and chats -->
                <!-- ============================================================== -->
                
                </div>
                <!-- ============================================================== -->
                <!-- Recent comment and chats -->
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
    <script src="assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js"></script>
    <script src="assets/extra-libs/sparkline/sparkline.js"></script>
    <!--Wave Effects -->
    <script src="dist/js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="dist/js/custom.min.js"></script>
    <!--This page JavaScript -->
    <!-- <script src="dist/js/pages/dashboards/dashboard1.js"></script> -->
    <!-- Charts js Files -->
    <script src="assets/libs/flot/excanvas.js"></script>
    <script src="assets/libs/flot/jquery.flot.js"></script>
    <script src="assets/libs/flot/jquery.flot.pie.js"></script>
    <script src="assets/libs/flot/jquery.flot.time.js"></script>
    <script src="assets/libs/flot/jquery.flot.stack.js"></script>
    <script src="assets/libs/flot/jquery.flot.crosshair.js"></script>
    <script src="assets/libs/flot.tooltip/js/jquery.flot.tooltip.min.js"></script>
    <script src="dist/js/pages/chart/chart-page-init.js"></script>

</body>

</html>
