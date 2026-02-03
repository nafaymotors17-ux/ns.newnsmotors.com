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
$roemaster = $rowm['roe'];
$sql3 = ("select * from users_nor where naam = '$consi'");
$results3 = mysqli_query($conn,$sql3);
$row3 = mysqli_fetch_array($results3);
$tod = date("Y-m-d");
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
                        <h4 class="page-title">Invoice <a href="ns_invp.php?hbl=<?php echo $hbl; ?>" class='btn btn-info btn-sm'><i class='mdi mdi-printer'>Print</i></a></h4>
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
  141 Old Fort Road Trafalgar Building Suite 5B ,DURBAN, SOUTH AFRICA</br>
  TEL: 031-3074767   &emsp; &emsp; &emsp; &emsp; &emsp;&emsp;&emsp;  CEL NO: 076 634 0019</br>
  EMAIL: info@nsforwarding.com   &emsp; &emsp;   WEB: www.nsforwarding.com
                                            </td>
                                          </tr>
                                          <tr>
                                            <td align="center" id="numbv">
                                              <h4></br>REF# : INV000<?php echo $row2['id']; ?></h4>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td align="right" id="datee">
                                              <h6>DATE: <?php echo $tod; ?></h6>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td  id="borde">
                                              <table>
                                                <tr>
                                                  <td id="padi"><h6>INVOICE TO:-</h6>
                                                  <?php echo $row2['consign']; ?></br>
                                                  <?php echo $row3['adrs']; ?></td>
                                                  &emsp;
                                                  <td id="pads" ><h6>SHIPPER:-</h6>
                                                  <?php echo $row2['shipper']; ?></br>
                                                  JAPAN</td>
                                                </tr>
                                              </table>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td></br></td>
                                          </tr>
                                          <tr>
                                            <td  id="borde">
                                              <table>
                                                <tr>
                                                  <td id="pad1">BILL OF LADING NO:</td>
                                                  <td id="pad3"><strong><?php echo $hbl; ?></strong></td>
                                                  <td id="pad1">VESSEL VOYAGE NO:</td>
                                                  <td id="pad3"><strong><?php echo $rowm['ship_name']; ?></strong></td>
                                                </tr>
                                              </table>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td  id="borde">
                                              <table>
                                                <tr>
                                                  <td id="pad1">PORT OF LOADING:</td>
                                                  <td id="pad3"><strong><?php echo $row2['load_port']; ?></strong></td>
                                                  <td id="pad1">ETD:</td>
                                                  <td id="pad3"><strong><?php echo $row2['bokdate']; ?></strong></td>
                                                </tr>
                                              </table>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td  id="borde">
                                              <table>
                                                <tr>
                                                  <td id="pad1">PORT OF DISCHARGE:</td>
                                                  <td id="pad3"><strong><?php echo $row2['dest']; ?></strong></td>
                                                  <td id="pad1">ETA:</td>
                                                  <td id="pad3"><strong><?php echo $rowm['est_arrival']; ?></strong></td>
                                                </tr>
                                              </table>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td></br></td>
                                          </tr>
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
    <td id='thead'>Container No.</td>
    <td id='thead'>Mark/Seal No.</td>
    <td id='thead'>Equipment Type</td>
  </tr>
</thead>
<tbody>";
while($row = mysqli_fetch_array($result)) {
echo "<tr>";
echo "<td>" . $row['cont'] . "</td>";
echo "<td>" . $row['seal'] . "</td>";
echo"<td>" . $row['type'] . "</td>";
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
};
?>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td></br></td>
                                          </tr>
                                          <tr>
                                            <td>
                                              <?php
$sqlm = "SELECT * FROM tariff WHERE mbl='$mastr' order by id DESC";
$resultm = mysqli_query($conn, $sqlm);
if (1==1) {
// output data of each row
echo "<table border='1px' width='100%' class='detr' id='tabtar'>
<thead>
  <tr>
    <td id='thead'>Details</td>
    <td id='thead'>Qty</td>
    <td id='thead'>Charges</td>
    <td id='thead'>Currency</td>
    <td id='thead'>ROE</td>
    <td id='thead'>Subtotal</td>
    <td id='thead'>Vat</td>
    <td id='thead'>Total</td>
  </tr>
</thead>
<tbody>";
$sumd = "0";
while($rowm = mysqli_fetch_array($resultm)) {
echo "<tr>";
echo "<td>" . $rowm['name'] . "</td>";
echo "<td>" . $row_count155 . "</td>";
echo "<td>" . $rowm['ammount'] . "</td>";
echo"<td>" . $rowm['curren'] . "</td>";
$currenc = $rowm['curren'];
if($currenc=="ZAR"){
    $currency = 1;
}elseif($currenc=="USD"){
    $currency = $roemaster;
}

echo "<td>" . $currency . "</td>";
$kitny = $rowm['ammount'];
$tota = $kitny*$row_count155;
$gtota = $tota*$currency;
echo "<td>" . $gtota . "</td>";
if($rowm['tax']=='YES'){
    $tax = (15/100)*$gtota;
}else{
    $tax = 0;
}
echo "<td>" . $tax . "</td>";
$gtotal = $gtota+$tax;
echo "<td>" . $gtotal . "</td>";
$sumd = $sumd+$gtotal;
echo"</tr>";
}

echo"</tbody>
<tfoot>
<tr>";
echo " <td></td><td></td><td></td><td></td><td></td><td></td><td><strong>Total Payable in ZAR:</strong></td><td><strong>" . $sumd . "</strong></td>";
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
                                            <td><table border="1px"><tr><td style="background-color:red;"><strong>BANK DETAILS</strong></td></tr>
<tr><td>ACCOUNT NAME: </td><td>NS FORWARDING PTY LTD</td></tr>
<tr><td>BANK NAME: </td><td>FIRST NATIONAL BANK - FNB</td></tr>
<tr><td>A/C NO:</td><td>62683541140</td></tr>
<tr><td>BRANCH NAME: </td><td>BEACH BRANCH</td></tr>
<tr><td>BRANCH CODE: </td><td>220126</td></tr>
                                            </table></td>
                                          </tr>
                                          <tr>
                 <td></br></td>
               </tr>
               <tr>
                 <td align='left' id='borde'>INVOICE APPROVED BY: <?php echo  $row2['aprr']; ?></td>
               </tr>
                                          <tr>
                                            <td></br></td>
                                          </tr>
                                          <tr>
                                            <td align="center" id="bord" style="color:red;font-weight:bold;">NOTICE  </br>NO SHIPMENT WILL BE RELEASED WITHOUT SURRENDERED BL COPY</td>
                                          </tr>
                                        </table>
                                        </div>
                                    </div>
                            </div>
 <a href="ns_approve.php?hbl=<?php echo $hbl; ?>&id=<?php echo $row2['id']; ?>&p_total=<?php echo $sumd; ?>" class='btn btn-info btn-sm'><i class='mdi mdi-printer'>Approve</i></a>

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
