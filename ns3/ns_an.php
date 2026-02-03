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
                        <h4 class="page-title">Arrival Notice <a href="ns_anp.php?hbl=<?php echo $hbl; ?>" class='btn btn-info btn-sm'><i class='mdi mdi-printer'>Print</i></a>
                        <a href="an_mail.php?hbl=<?php echo $hbl; ?>" class='btn btn-info btn-sm'><i class='mdi mdi-printer'>Send</i></a></h4>
                        <div class="ml-auto text-right">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Arival Notice</li>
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
                                              <h4></br>ARRIVAL NOTICE</h4>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td align="center" id="datee">
                                              <h6>ESTIMATED ARRIVAL  : <?php echo $rowm['est_arrival']; ?></h6>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td  id="borde">
                                              <table>
                                                <tr>
                                                  <td id="padi"><h6>Consignee:-</h6>
                                                  <?php echo $row2['consign']; ?></br>
                                                  <?php echo $row3['adrs']; ?></td>
                                                  &emsp;
                                                  <td id="pads" ><h6>Notify Party:-</h6>
                                                  <?php echo $row2['consign']; ?></br>
                                                  <?php echo $row3['adrs']; ?></td>
                                                  &emsp;
                                                  <td id="pads" ><h6>Shipper:-</h6>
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
                                                  <td id="pad1"> Booking No:</td>
                                                  <td id="pad3"><strong> <?php echo $mastr; ?> </strong></td>
                                                  <td id="pad1"> HBL No:</td>
                                                  <td id="pad3"><strong> <?php echo $hbl; ?> </strong></td>
                                                  <td id="pad1"> SOB:</td>
                                                  <td id="pad3"><strong> <?php echo $row2['bokdate']; ?> </strong></td>
                                                </tr>
                                              </table>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td  id="borde">
                                              <table>
                                                <tr>
                                                  <td id="pad1"> Ocean Carrier:</td>
                                                  <td id="pad3"><strong> <?php echo $rowm['sline']; ?> </strong></td>
                                                  <td id="pad1"> Cargo Carrier Code:</td>
                                                  <td id="pad3"><strong> <?php echo $rowm['carr_code']; ?> </strong></td>
                                                  <td id="pad1"> Vessel Voyage No:</td>
                                                  <td id="pad3"><strong> <?php echo $rowm['ship_name']; ?></strong></td>
                                                </tr>
                                              </table>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td  id="borde">
                                              <table>
                                                <tr>
                                                  <td id="pad1"> Place of Recipt:</td>
                                                  <td id="pad3"><strong> <?php echo $row2['load_port']; ?> </strong></td>
                                                  <td id="pad1"> Port of Loading:</td>
                                                  <td id="pad3"><strong> <?php echo $rowm['load_port']; ?> </strong></td>
                                                </tr>
                                              </table>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td  id="borde">
                                              <table>
                                                <tr>
                                                  <td id="pad1"> PORT OF Discharge:</td>
                                                  <td id="pad3"><strong> <?php echo $rowm['dest_port']; ?> </strong></td>
                                                  <td id="pad1"> Place of Delivery: </td>
                                                  <td id="pad3"><strong> <?php echo $row2['dest']; ?> </strong></td>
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
  <td id='thead'>Container No</td>
  <td id='thead'>Equipment Type</td>
  <td id='thead'>Marks/Seal No</td>
  <td id='thead'>No of Packages</td>
  <td id='thead'>Description of Goods</td>
  <td id='thead'>Gross Weight (KG)</td>
  <td id='thead'>Measurement (CBM)</td>
  </tr>
</thead>
<tbody>";
while($row = mysqli_fetch_array($result)) {
echo "<tr>";
echo "<td>" . $row['cont'] . "</td>";
echo "<td>" . $row['type'] . "</td>";
echo"<td>" . $row['seal'] . "</td>";
echo "<td>" . $row['pakg'] . "</td>";
echo "<td>" . $row['goods'] . "</td>";
echo"<td>" . $row['kg'] . "</td>";
echo"<td>" . $row['cbm'] . "</td>";
echo"</tr>";
}
$sql155 = $conn->query("SELECT * FROM contain WHERE hbl='$hbl'");
$row_count155= mysqli_num_rows($sql155);
$sqlun = "SELECT SUM(pakg) as unii FROM contain WHERE hbl='$hbl'";
$resultun = mysqli_query($conn, $sqlun);
$rowun = mysqli_fetch_array($resultun);
$unp = $rowun['unii'];
$sqlkg = "SELECT SUM(kg) as kg FROM contain WHERE hbl='$hbl'";
                   $resultkg = mysqli_query($conn, $sqlkg);
                   $rowkg = mysqli_fetch_array($resultkg);
                   $unkg = $rowkg['kg'];
                   $sqlcbm = "SELECT SUM(cbm) as cbm FROM contain WHERE hbl='$hbl'";
                   $resultcbm = mysqli_query($conn, $sqlcbm);
                   $rowcbm = mysqli_fetch_array($resultcbm);
                   $uncbm = $rowcbm['cbm'];
echo"</tbody>
<tfoot>
<tr>";
echo " <td>" . $row_count155 . " (Containers)</td><td></td><td></td><td>" . $unp . " (Units)</td>";
echo "<td></td><td>" . $unkg . " (KG)</td><td>" . $uncbm . " (CBM)</td></tr></tfoot>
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
                                            <td><table ><tr><td><strong>Agent Name:-</strong></td></tr>
<tr><td>NS FORWARDING PTY LTD</td></tr>
<tr><td>306 MAHATHMA GANDHI ROAD (OLD POINT ROAD),DURBAN, SOUTH AFRICA</td></tr>
<tr><td>TEL: 031-3074767   &emsp; EMAIL: info@nsforwarding.co.za</td></tr>
                                            </table></td>
                                          </tr>
                                          <tr>
                                            <td><table ><tr><td></br><strong>** CONTAINER TARE WEIGHT **</strong></td></tr>
<tr><td>20' Dry = 2400KGS; 40' Dry = 3900KGS; 20'Ref = 3400KGS; 40' Ref = 5230 KGS</td></tr>
<tr><td>20' Flatrack = 2100KGS; 40' Flatrack = 4100KGS; 20' OpenTop = 2200 KGS; 40' OpenTop = 4200KGS</td></tr>
                                            </table></td>
                                          </tr>
                                          <tr>
                                            <td></br><strong>Notes:-</strong>
<ul class="b">
  <li>This Arrival Notification Serves as a Courtesy Document Only and It Remains the Responsibility of the Client/Agent to Verify ETA's With NS FORWARDING (PTY) LTD</li>
  <li>All Business Undertaken In Accordance With The Standard Trading Terms And Conditions Of NS FORWARDING (PTY) LTD, A Copy Available On Request</li>
  <li>This Document May Be Used For Customs Clearance, This Arrival Notice Is Courtesy Advice Only It Remains The Responsibility Of The Consignee / Agent To Check The Actual Arrival Date And The Vessel / Voyage Details With The Shipping Line. NS FORWARDING (PTY) LTD Will Not Be Held Liable For Storage and/or Detention Incurred Due To Late Clearance.</li>
  <li><strong>EMPTY TURN - IN DEPOT </strong> - It Remains The Sole Responsibility Of The Release Part And / Or Their Designated Agent / Transporter To Acquire The Correct Empty Turn-In Depot From The Relevant Ocean Carrier. NS FORWARDING (PTY) LTD and Its Agents Will Not Be Held Liable For Any Claims In This Regard</li>
  <li>For Invoice Details, Shipment Details and Status of Your Account, Please Contact Our Office On <strong>+27 (31) 3074767</strong></li>
</ul>

                                            </td>
                                          </tr>
                                          <tr>
                                            <td></br></td>
                                          </tr>
                                          <tr>
                                            <td align="center" id="bord">FOR ONLINE TRACKING OF YOUR COMING SHIPMENTS KINDLY LOG INTO www.nsforwarding.com USING YOUR UNIQUE USERNAME AND PASSWORD</td>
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
