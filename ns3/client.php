<?php
include('connect.php');
include('auth.php');
$query_adopt = "";
$act = $_GET['act'];
if($act=="na"){
    $query_adopt = "";
}elseif($act=="nowhatsapp"){
    $query_adopt = "WHERE mob=''";
}elseif($act=="noemail"){
    $query_adopt = "WHERE email=''";
}elseif($act=="onhold"){
    $query_adopt = "WHERE f_status='ON-HOLD'";
}



$sql_1 = "SELECT * FROM users_nor ";
$result_1 = mysqli_query($conn, $sql_1);
$tot_client = mysqli_num_rows($result_1);

$sql_2 = "SELECT * FROM users_nor WHERE email=''";
$result_2 = mysqli_query($conn, $sql_2);
$tot_noemail = mysqli_num_rows($result_2);

$sql_3 = "SELECT * FROM users_nor WHERE mob=''";
$result_3 = mysqli_query($conn, $sql_3);
$tot_nomob = mysqli_num_rows($result_3);

$sql_4 = "SELECT * FROM users_nor WHERE f_status='ON-HOLD'";
$result_4 = mysqli_query($conn, $sql_4);
$tot_onhold = mysqli_num_rows($result_4);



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
                        <h4 class="page-title">Client</h4>
                        <div class="ml-auto text-right">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Client</li>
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
                                                   
                                                   <h5 class="m-b-0 m-t-5"><?php echo $tot_client; ?></h5>
                                                   <small class="font-light">Total Companies</small>
                                                </div>
                                                </a>
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col-2">
                                                <div class="bg-danger p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5">0</h5>
                                                   <small class="font-light">Balances Outstanding</small>
                                                </div>
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col-2">
                                                <a href="client.php?act=onhold"><div class="bg-primary p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5"><?php echo $tot_onhold; ?></h5>
                                                   <small class="font-light">On Hold</small>
                                                </div>
                                                </a>
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col-2">
                                                <a href="client.php?act=nowhatsapp"><div class="bg-dark p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5"><?php echo $tot_nomob; ?></h5>
                                                   <small class="font-light">Whatsapp Missing</small>
                                                </div>
                                                </a>
                                            </div>
                                    <!-- column -->
                                    <!-- column -->
                                    <div class="col-2">
                                                <a href="client.php?act=noemail"><div class="bg-dark p-10 text-white text-center">
                                                   
                                                   <h5 class="m-b-0 m-t-5"><?php echo $tot_noemail; ?></h5>
                                                   <small class="font-light">Email Missing</small>
                                                </div>
                                                </a>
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
                                <h5 class="card-title">Client</h5>
                                <div class="table-responsive">
<?php
$sql = "SELECT * FROM users_nor ". $query_adopt ."ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
// output data of each row
echo "<table id='example' class='table-nopadd'>
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Address</th>
<th>Mob</th>
<th>Email</th>
<th>Username</th>
<th>Shipments</th>
<th>Action</th>
</tr>
</thead>
<tbody>";
while($row = mysqli_fetch_array($result)) {
    $idt = $row['id'];
    $sql_1t = "SELECT * FROM hbl WHERE c_id='$idt'";
$result_1t = mysqli_query($conn, $sql_1t);
$tot_hblt = mysqli_num_rows($result_1t);
echo "<tr >";
echo "<td class='mouseover' style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['id'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['naam'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['adrs'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['mob'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['email'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $row['user_nom'] . "</td>";
echo " <td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'>" . $tot_hblt . "</td>";
echo "<td style='padding:0px;background-color:#bbbbbb52;border:1px solid white;'> <a href='view_upd_client.php?id=" . $row['id'] . "&act=all' class='btn btn-info btn-sm' ><i class='mdi mdi-pool'></i></a></td>";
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
        <h5 class="modal-title" id="exampleModalLongTitle">Add New Cleint</h5>
        
      </div>
      <form action="add_new_client.php" method="GET" target="_blank">
      <div class="modal-body">
        <input type="txt" name="c1_name" placeholder="Name" style="width:100%;"/></br>
        <input type="txt" name="c1_uname" placeholder="Username" style="width:100%;margin-top:2px;" /></br>
        <input type="txt" name="c1_mob" placeholder="Whatsapp" style="width:100%;margin-top:2px;"/></br>
        <input type="txt" name="c1_email" placeholder="Email" style="width:100%;margin-top:2px;"/></br>
        <input type="txt" name="c1_adrs" placeholder="Address" style="width:100%;margin-top:2px;"/>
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
        <h5 class="modal-title" id="exampleModalLongTitle">Add New Cleint1</h5>
        
      </div>
      <form action="add_new_client.php" method="GET" target="_blank">
      <div class="modal-body">
        <input type="txt" name="c1_name" placeholder="Name" style="width:100%;"/></br>
        <input type="txt" name="c1_uname" placeholder="Username" style="width:100%;margin-top:2px;" /></br>
        <input type="txt" name="c1_mob" placeholder="Whatsapp" style="width:100%;margin-top:2px;"/></br>
        <input type="txt" name="c1_email" placeholder="Email" style="width:100%;margin-top:2px;"/></br>
        <input type="txt" name="c1_adrs" placeholder="Address" style="width:100%;margin-top:2px;"/>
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
