<?php
include('connect.php');
include('auth.php');
$ide = $_GET['hbl'];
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
    <link rel="stylesheet" type="text/css" href="assets/libs/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
    <link rel="stylesheet" type="text/css" href="assets/libs/quill/dist/quill.snow.css">
    <link href="dist/css/style.min.css" rel="stylesheet">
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
                        <h4 class="page-title">Tariff</h4>
                        <div class="ml-auto text-right">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Tariffs</li>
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
                    <form class="form-horizontal" method="post" action="new_conta.php">
                        <div class="card-body">
                            <h4 class="card-title">Add New</h4>
                            <div class="form-group row">
                                <label for="lname" class="col-sm-3 text-right control-label col-form-label">HBL</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="hbl" value="<?php echo $ide; ?>">
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <label for="lname" class="col-sm-3 text-right control-label col-form-label">CONTAINER</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="cont" >
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="lname" class="col-sm-3 text-right control-label col-form-label">SEAL</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="seal" VALUE="ML-JP">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="lname" class="col-sm-3 text-right control-label col-form-label">TYPE</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="type" >
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="lname" class="col-sm-3 text-right control-label col-form-label">UNITS</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="pakg" >
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="lname" class="col-sm-3 text-right control-label col-form-label">GOODS</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="goods" VALUE="USED VEHICLES">
                                </div>
                            </div>
                             <div class="form-group row">
                                <label for="lname" class="col-sm-3 text-right control-label col-form-label">WIGHT</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="kg" >
                                </div>
                            </div>
                             <div class="form-group row">
                                <label for="lname" class="col-sm-3 text-right control-label col-form-label">MEASURE</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="cbm" >
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-9">
                                  <label for="cono1" class="col-sm-3 text-right control-label col-form-label"></label>
                                    <button type="submit" name="action" class="btn btn-primary"><i class="mdi mdi-library-plus"></i> Submit</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
				
				
				<div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Tariff</h5>
                                <div class="table-responsive">
<?php
$sql = "SELECT * FROM contain where hbl = '$ide'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
// output data of each row
echo "<table id='zero_config' class='table table-striped table-bordered'>
<thead>
<tr>
<th>Sr#</th>
<th>HBL</th>
<th>Container</th>
<th>Seal</th>
<th>Type</th>
<th>Units</th>
<th>Comoddity</th>
<th>Action</th>
</tr>
</thead>
<tbody>";
while($row = mysqli_fetch_array($result)) {
echo "<tr>";
echo "<td>" . $row['id'] . "</td>";
echo " <td>" . $row['hbl'] . "</td>";
echo " <td>" . $row['cont'] . "</td>";
echo " <td>" . $row['seal'] . "</td>";
echo " <td>" . $row['type'] . "</td>";
echo " <td>" . $row['pakg'] . "</td>";
echo " <td>" . $row['goods'] . "</td>";
echo "<td><a href='view_cont.php?ide=" . $row['id'] . "' class='btn btn-info btn-sm'><i class='mdi mdi-table-edit'></i></a> <a href='del_cont.php?ide=" . $row['id'] . "' class='btn btn-danger btn-sm'><i class='mdi mdi-delete-forever'></i></a></td>";
echo"</tr>";
}
echo"</tbody>
</table>";
}
?>
                                </div>

                            </div>
                        </div>
                  <!-- ============================================================== -->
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

    <script src="assets/libs/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
    <script>
        /****************************************
         *       Basic Table                   *
         ****************************************/
        $('#zero_config').DataTable();

        /*datwpicker*/
        jQuery('.mydatepicker').datepicker();
        jQuery('#datepicker-autoclose').datepicker({
            autoclose: true,
            todayHighlight: true
        });
        var quill = new Quill('#editor', {
            theme: 'snow'
        });
    </script>

</body>

</html>
