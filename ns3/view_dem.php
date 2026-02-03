<?php
include('connect.php');
include('auth.php');

$id = $_GET['id'];

$sql_1 = "SELECT * FROM dem WHERE id ='$id'";
$result_1 = mysqli_query($conn, $sql_1);
$row = mysqli_fetch_array($result_1);
$c_id = $row['c_id'];
$sql_1 = "SELECT * FROM users_nor WHERE id='$c_id'";
$result_1 = mysqli_query($conn, $sql_1);
$row1 = mysqli_fetch_array($result_1);




if(isset($_POST['submit'])){ //check if form was submitted
  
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
                        <h4 class="page-title">Update DEM/DET/DERT<?php echo $paid ; ?></h4>
                        <div class="ml-auto text-right">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Update</li>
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
                                
                                </br>
                                <!-- row end -->
                                <h5 class="card-title">DEM/DET/DERT Details</h5>
                                <form action="upd_dem.php" method="GET">
                                <div class="row">
                                    <input type="hidden" name="u_nid" value="<?php echo $row['id']; ?>" />
                                    <div class="col">INV: <input type="txt" name="u_id" value="<?php echo $row['id']; ?>" readonly/></div>
                                    <div class="col">S_ID: <input type="txt" name="u_inv" value="<?php echo $row['inv']; ?>" readonly/></div>
                                    <div class="col">HBL: <input type="txt" name="u_hbl" value="<?php echo $row['hbl']; ?>" readonly/></div>
                                    <div class="col">Client: <input type="txt" name="u_client" value="<?php echo $row1['naam']; ?>" readonly/></div>
                                </div>
                                </br>
                                <div class="row">
                                    <div class="col">Details: <input type="txt" name="u_details" value="<?php echo $row['details']; ?>" style="width:90%;"/></div>
                                </div>
                                </br>
								<div class="row">
                                    <div class="col">Date: <input type="txt" name="u_adate" value="<?php echo $row['a_date']; ?>"/></div>
                                    <div class="col">Total R: <input type="txt" name="u_total" value="<?php echo $row['total']; ?>" /></div>
                                    <div class="col">Paid R: <input type="txt" name="u_paid" value="<?php echo $row['paid']; ?>" /></div>
                                    <div class="col">Balance R: <input type="txt" name="u_balance" value="<?php echo $row['balance']; ?>" /></div>
                                </div></br>
                                <div class="row">
								
								<div class="col">Paid On: <input type="txt" name="u_pdate" value="<?php echo $row['p_date']; ?>"/></div>
								
                                    <div class="col">Status: <select name="u_status">
                                        <option value="<?php echo $row['status']; ?>"><?php echo $row['status']; ?></option>
                                        <option value="DUE">DUE</option>
                                        <option value="PAID">PAID</option>
                                        </select>
									</div>
									<div class="col">User: <input type="txt" name="u_addedby" value="<?php echo $row['addedby']; ?>"/></div>
                                </div>
                                </br>
                                <div class="col">
                                    <?php echo $message1; ?>
                                    <button type="submit" name="submit "class="btn btn-info btn-sm" style="width:100%;">Save</a>
                                </div>
                                </br>
                                </form>
                               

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
    <script>
        $('#myModal').on('shown.bs.modal', function () {
  $('#myInput').trigger('focus')
})
    </script>
   
</body>

</html>
