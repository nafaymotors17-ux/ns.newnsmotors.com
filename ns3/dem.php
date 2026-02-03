<?php
include('connect.php');
include('auth.php');
$query_adopt = "";
$act = $_GET['act'];
if($act=="na"){
    $query_adopt = "";
}elseif($act=="nopaid"){
    $query_adopt = "WHERE status='DUE'";
}



$sql_1 = "SELECT * FROM dem";
$result_1 = mysqli_query($conn, $sql_1);
$tot_dem = mysqli_num_rows($result_1);

$sql_3 = "SELECT * FROM dem WHERE status='DUE'";
$result_3 = mysqli_query($conn, $sql_3);
$tot_nopaid = mysqli_num_rows($result_3);

$sql_c = "SELECT SUM(total) AS total_d, SUM(paid) AS paid_d, SUM(balance) AS balance_d FROM dem";
$result_c = mysqli_query($conn, $sql_c);
$rowc = mysqli_fetch_array($result_c);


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
                        <h4 class="page-title">DEM / DET / DERT</h4>
                        <div class="ml-auto text-right">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">DEM / DET / DERT</li>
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
                                                <a href="client.php?act=na"><div class="bg-dark p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5"><?php echo $tot_dem; ?></h5>
                                                   <small class="font-light">Total</small>
                                                </div>
                                                </a>
                                            </div>
                                    <!-- column -->
                                    
                                    <!-- column -->
                                    <div class="col-2">
                                                <a href="client.php?act=onhold"><div class="bg-primary p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5"><?php echo $tot_nopaid; ?></h5>
                                                   <small class="font-light">Not Paid</small>
                                                </div>
                                                </a>
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col-2">
                                                <a href="client.php?act=nowhatsapp"><div class="bg-dark p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5">R <?php echo round($rowc['total_d'],2); ?></h5>
                                                   <small class="font-light">Total Ammount</small>
                                                </div>
                                                </a>
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col-2">
                                                <a href="client.php?act=noemail"><div class="bg-dark p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5">R <?php echo round($rowc['paid_d'],2); ?></h5>
                                                   <small class="font-light">Total Paid</small>
                                                </div>
                                                </a>
                                            </div>
                                    <!-- column -->
									<!-- column -->
                                    <div class="col-2">
                                                <div class="bg-danger p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5">R <?php echo round($rowc['balance_d'],2); ?></h5>
                                                   <small class="font-light">Total Balances</small>
                                                </div>
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col-2">
                                                <a data-toggle="modal" data-target="#exampleModalCenter"><div class="bg-cyan p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5">ADD NEW</h5>
                                                   <small class="font-light">Client</small>
                                                </div>
                                                </a>
                                            </div>
                                    <!-- column -->
                                </div>
                                <!-- row end -->
                                <h5 class="card-title">DEM / DET / DERT</h5>
                                <div class="table-responsive">
<?php
$sql = "SELECT * FROM dem ". $query_adopt ."ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
// output data of each row
echo "<table id='example' class='table-nopadd' style='font-size:x-small;'>
<thead>
<tr>
<th>ID</th>
<th>Date</th>
<th>Inv</th>
<th>HBL</th>
<th>Client</th>
<th>Details</th>
<th>Total</th>
<th>Paid</th>
<th>Balance</th>
<th>Paid On</th>
<th>Status</th>
<th>User</th>
<th>Action</th>
</tr>
</thead>
<tbody>";
while($row = mysqli_fetch_array($result)) {
    $idt = $row['c_id'];
    $sql_1t = "SELECT * FROM users_nor WHERE id='$idt'";
$result_1t = mysqli_query($conn, $sql_1t);
$tot_hblt = mysqli_fetch_array($result_1t);
echo "<tr >";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['id'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['a_date'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['inv'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['hbl'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $tot_hblt['naam'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['details'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['total'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['paid'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['balance'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['p_date'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['status'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['addedby'] . "</td>";
echo "<td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'> <a href='view_dem.php?id=" . $row['id'] . "' class='btn btn-info btn-sm' ><i class='mdi mdi-pool'></i></a></td>";
echo"</tr>";
}
echo"</tbody>
</table>";
}

?>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <!-- ==================================&client=" . $row['naam'] . "============================ -->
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
        <h5 class="modal-title" id="exampleModalLongTitle">Add New Dem</h5>
        
      </div>
      <form action="add_new_dem.php" method="GET" target="_blank">
      <div class="modal-body" align="right">
          Status: <select name="hbli" style="width:80%;margin-top:2px;">
            <option value=""></option>
            
            <?php
$sqlhb = "SELECT * FROM hbl WHERE new_system='Y'";
$resulthb = mysqli_query($conn, $sqlhb);
if (mysqli_num_rows($resulthb) > 0) {
// output data of each row

while($rowhb = mysqli_fetch_array($resulthb)) {
echo "<option vlaue='" . $rowhb['qty'] . "'>" . $rowhb['qty'] . "</option>";
}
mysqli_close($conn);
}

?>
            
        
        </select></br>
        Details:<input type="txt" name="det_r"  style="width:80%;margin-top:2px;" value=""/></br>
         Total R:<input type="txt" name="tot_r"  style="width:80%;margin-top:2px;" value="" /></br>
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

</body>

</html>
