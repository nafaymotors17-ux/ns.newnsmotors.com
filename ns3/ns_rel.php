<?php
include('connect.php');
include('auth.php');
$hbl = $_GET['hbl'];
$sql2 = ("select * from hbl where qty = '$hbl'");
$results2 = mysqli_query($conn,$sql2);
$row2 = mysqli_fetch_array($results2);
$mastr = $row2['mbl'];
$consi = $row2['consign'];
$sqlm = ("select * from mbl where mbl = '$mastr'");
$resultsm = mysqli_query($conn,$sqlm);
$rowm = mysqli_fetch_array($resultsm);
$sql3 = ("select * from users_nor where naam = '$consi'");
$results3 = mysqli_query($conn,$sql3);
$row3 = mysqli_fetch_array($results3);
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
    <title>Matrix Template - The Ultimate Multipurpose admin template</title>
    <!-- Custom CSS -->
    <link href="dist/css/style.min.css" rel="stylesheet">
    <link href="css/inv.css" rel="stylesheet">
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
                        <h4 class="page-title">Release <a href="rel_mail.php?hbl=<?php echo $hbl; ?>" class='btn btn-info btn-sm'><i class='mdi mdi-printer'>Print</i></a></h4>
                        <div class="ml-auto text-right">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Realese</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- End Bread crumb and right sidebar toggle -->
            <!-- ============================================================ -->
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid">
                <!-- ============================================================== -->
                <!-- Start Page Content -->
                <!-- ============================================================== -->
                                <div class="row">
                                    <div class="col-md-12">
                                      <div class="card card-body printableArea">
                                        <table class="tits" >
                                          <tr>
                                            <td align="center" id="bord">
                                              <img src="assets/images/logo.png" width="400px" height="51px" align="center"/>
                                            </br>REG NO: 2017/116047/07   &emsp; &emsp; &emsp; &emsp;VAT REG NO: 4280277148</br>
  306 MAHATHMA GANDHI ROAD (OLD POINT ROAD),DURBAN, SOUTH AFRICA</br>
  TEL: 031-3074767   &emsp; &emsp; &emsp; &emsp; &emsp;&emsp;&emsp;  CEL NO: 076 634 0019</br>
  EMAIL: info@nsforwarding.co.za   &emsp; &emsp;   WEB: www.nsforwarding.com
                                            </td>
                                          </tr>
                                          <tr>
                                            <td align="center" id="numbv">
                                              <h4></br>RELEASE ADVICE TO OCEAN CARRIER</h4>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td align="center" >
                                              <h6><u>DATE: <?php echo date('Y-m-d'); ?></u></h6>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td align="left" >
                                              <h6>TO: <?php echo $rowm['sline']; ?> </h6>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td align="left" >
                                              <h6>Vessel/Voyage No: <?php echo $rowm['ship_name']; ?></h6>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td align="left" >
                                              <h6>OBL: <?php echo $rowm['mbl']; ?></h6>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td align="left" >
                                              <h6>RELEASE PARTY: SILVER FRIEGHT</h6>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td><table><tr><td></br>Dear Sir/Madam,</td></tr>
                                              <tr><td></br><strong>OCEAN CARRIER:</strong></td></tr>
                                          <tr><td>Kindly Release cargo to the named release party upon collection of all charges payable to yourselves.</td></tr>
                                          <tr><td>Note that all penalty charges including but not limited to detention, demurrage, port charges etc will be for the account of the release party.</td></tr>
                                            </table></td>
                                          </tr>
                                          <tr><td><table ><tr><td></br>Container numbers to be released:</td></tr>
                                          <tr>
                                            <td>
                                              <?php
$sql = "SELECT * FROM contain WHERE hbl='$hbl'";
$result = mysqli_query($conn, $sql);
if (1==1) {
// output data of each row
echo "<table border='1px' width='100%' class='detr'>
<thead>
  <tr>
  <td id='thead'>Container No</td>
  <td id='thead'>Marks/Seal No</td>
  <td id='thead'>Equipment Type</td>
  </tr>
</thead>
<tbody>";
while($row = mysqli_fetch_array($result)) {
echo "<tr>";
echo "<td>" . $row['cont'] . "</td>";
echo"<td>" . $row['seal'] . "</td>";
echo "<td>" . $row['type'] . "</td>";
echo"</tr>";
}
$sql155 = $conn->query("SELECT * FROM contain WHERE hbl='$hbl'");
$row_count155= mysqli_num_rows($sql155);
echo"</tbody>
<tfoot>
<tr>";
echo " <td>" . $row_count155 . " (Containers)</td>";
echo "</tr></tfoot>
</table>";
}
mysqli_close($conn);
?>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td></br></td>
                                          </tr>
                                          <tr>
                                            <td><table><tr><td>Should you have any queries, please do not hesitate to contact our office</td></tr><tr><td><strong>Kind Regards</strong></td></tr>
<tr><td>NS FORWARDING PTY LTD</td></tr>
<tr><td>306 MAHATHMA GANDHI ROAD (OLD POINT ROAD),DURBAN, SOUTH AFRICA</td></tr>
<tr><td>TEL: 031-3074767   &emsp; EMAIL: info@nsforwarding.com</td></tr>
                                            </table></td>
                                          </tr>
                                          <tr>
                                            <td></br></td>
                                          </tr>
                                          <tr>
                                            <ul class="b"></i>
                                            <td align="center" id="bord">***Stamp & Signature Not Manditory on System Generated Advice/Letter ***</td>
</li></ul>
                                          </tr>
                                        </table>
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
</body>

</html>
