<?php
include('connect.php');
include('auth.php');
$ide = $_GET['mbl'];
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
                    <form class="form-horizontal" method="post" action="new_raat.php">
                        <div class="card-body">
                            <h4 class="card-title">Add New</h4>
                            <div class="form-group row">
                                <label for="lname" class="col-sm-3 text-right control-label col-form-label">MBL</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="mbl" value="<?php echo $ide; ?>">
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <label for="fname" class="col-sm-3 text-right control-label col-form-label">CHARGES</label>
                            <div class="col-sm-9">
                                    <select class="select2 form-control custom-select" style="width: 100%; height:36px;" name="name">
                                      <option>--- SELECT CHARGES ---</option>
                                      <option value="PORT MANAGMENT FEE">PORT MANAGMENT FEE</option>
                                      <option value="TERMINAL HANDLING SERVICE - DESTINATION">TERMINAL HANDLING SERVICE - DESTINATION</option>
                                      <option value="SECURITY FEE">SECURITY FEE</option>
                                      <option value="IMPORT SERVICE">IMPORT SERVICE</option>
                                      <option value="DOCUMENTATION FEE - DESTINATION">DOCUMENTATION FEE - DESTINATION</option>
                                      <option value="ENVIROMENTAL FUEL FEE">ENVIROMENTAL FUEL FEE</option>
                                      <option value="AMS CHARGES">AMS CHARGES</option>
                                      <option value="SEAL FEE">SEAL FEE</option>
                                      <option value="CARGO DATA DECLEARATION">CARGO DATA DECLEARATION</option>
                                      <option value="FCL SHIPS AGENT REL.">FCL SHIPS AGENT REL.</option>
                                      <option value="M/HAUL HANDOVER FEE">M/HAUL HANDOVER FEE</option>
                                      <option value="PORT SECURITY CHARGE LOCAL">PORT SECURITY CHARGE LOCAL</option>
                                      <option value="BASIC OCEAN FRIEGHT">BASIC OCEAN FRIEGHT</option>
                                      <option value="CONTAINER SERVICE">CONTAINER SERVICE</option>
                                      <option value="CONTAINER CLEANING FEE">CONTAINER CLEANING FEE</option>
                                      <option value="Cargo Dues">Cargo Dues</option>
                                      <option value="Warfage Surcharge">Warfage Surcharge</option>
                                      <option value="International Ship And Port Facility Security">International Ship And Port Facility Security</option>
                                      <option value="Service Fee for South Africa">Service Fee for South Africa</option>
                                      <option value="Container Release Charge">Container Release Charge</option>
<option value="Shipping Landside Fee">Shipping Landside Fee</option>
<option value="Custom Clearance,Transport & Unpack">Custom Clearance,Transport & Unpack</option>
<option value="Port Managment Fee">Port Managment Fee</option>
<option value="Custom Clearance,Transportation for Unpack">Custom Clearance,Transportation for Unpack</option>
<option value="Customs Supervision, Unpack & Security">Customs Supervision, Unpack & Security</option>
<option value="Road Bond Fee">Road Bond Fee</option>
<option value="Road Manifest Fee">Road Manifest Fee</option>
<option value="Drop of Charge (Imports)">Drop of Charge (Imports)</option>
<option value="Inland Haulage Import">Inland Haulage Import</option>
<option value="Additional Import Service">Additional Import Service</option>
<option value="ONE BUNKER SURCHARGE">ONE BUNKER SURCHARGE</option>
<option value="ADVANCE MANIFEST SUBMISSION FEE">ADVANCE MANIFEST SUBMISSION FEE</option>
                                      </select>
                                </div>
                                </div>
                            <div class="form-group row">
                                <label for="fname" class="col-sm-3 text-right control-label col-form-label">CURRENCY</label>
                                <div class="col-sm-9">
                                    <select class="select2 form-control custom-select" style="width: 100%; height:36px;" name="curren">
                                      <option value="USD">USD</option>
                                      <option value="ZAR">ZAR</option>
                                      </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="lname" class="col-sm-3 text-right control-label col-form-label">AMMOUNT</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="ammount" >
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="tax" class="col-sm-3 text-right control-label col-form-label">TAX</label>
                                <div class="col-sm-9">
                                    <select class="select2 form-control custom-select" style="width: 100%; height:36px;" name="tax">
                                      <option value="NO">NO</option>
                                      <option value="YES">YES</option>
                                      </select>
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
$sql = "SELECT * FROM tariff where mbl = '$ide'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
// output data of each row
echo "<table id='zero_config' class='table table-striped table-bordered'>
<thead>
<tr>
<th>Sr#</th>
<th>MBL</th>
<th>Name</th>
<th>Currency</th>
<th>Ammount</th>
<th>Tax</th>
<th>Action</th>
</tr>
</thead>
<tbody>";
while($row = mysqli_fetch_array($result)) {
echo "<tr>";
echo "<td>" . $row['id'] . "</td>";
echo " <td>" . $row['mbl'] . "</td>";
echo " <td>" . $row['name'] . "</td>";
echo " <td>" . $row['curren'] . "</td>";
echo " <td>" . $row['ammount'] . "</td>";
echo " <td>" . $row['tax'] . "</td>";
echo "<td><a href='view_tariff.php?ide=" . $row['id'] . "' class='btn btn-info btn-sm'><i class='mdi mdi-table-edit'></i></a> <a href='del_tariff.php?ide=" . $row['id'] . "' class='btn btn-danger btn-sm'><i class='mdi mdi-delete-forever'></i></a></td>";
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
<?php mysqli_close($conn); ?>
