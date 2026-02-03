<?php
include('connect.php');
include('auth.php');
$hbl = $_GET['hbl'];
//index.php
$sql4 = ("select * from hbl where qty = '$hbl'");
$results4 = mysqli_query($conn,$sql4);
$row4 = mysqli_fetch_array($results4);
$consi = $row4['consign'];
$mastr = $row4['mbl'];
$sqlmbl = ("select * from mbl where mbl = '$mastr'");
$resultsmbl = mysqli_query($conn,$sqlmbl);
$rowmbl = mysqli_fetch_array($resultsmbl);
$sql5 = ("select * from users_nor where naam = '$consi'");
$results5 = mysqli_query($conn,$sql5);
$row5 = mysqli_fetch_array($results5);
$mailtod = $row5['email'];
$message = '';
function writePdf(){
  include('connect.php');
  $hbl = $_GET['hbl'];
  $sumd = "0";
  $sql2 = ("select * from hbl where qty = '$hbl'");
  $results2 = mysqli_query($conn,$sql2);
  $row2 = mysqli_fetch_array($results2);
  $consi = $row2['consign'];
  $mastr = $row2['mbl'];
  $sqlmbl = ("select * from mbl where mbl = '$mastr'");
  $resultsmbl = mysqli_query($conn,$sqlmbl);
  $rowmbl = mysqli_fetch_array($resultsmbl);
  $sql3 = ("select * from users_nor where naam = '$consi'");
  $results3 = mysqli_query($conn,$sql3);
  $row3 = mysqli_fetch_array($results3);
  $sql = ("select * from contain where hbl='$hbl'");
  $result = mysqli_query($conn, $sql);
  $sqlm = ("select * from tariff where mbl='$mastr'");
  $resultm = mysqli_query($conn, $sqlm);
   $output = "  <div class='row'>
         <div class='col-md-12'>
           <div class='card card-body printableArea'>
             <table class='tits' >
               <tr>
                 <td align='center' id='bord'>
                   <div><img src='assets/images/logo.png' width='400px' height='51px' align='center'/></div>
                 </br><div>REG NO: 2017/116047/07   VAT REG NO: 4280277148</div></br>
   <div>141 Old Fort Road Trafalgar Building Suite 5B ,DURBAN, SOUTH AFRICA</div></br>
   <div>TEL: 031-3074767   CEL NO: 076 634 0019</div></br>
   EMAIL: info@nsforwarding.com      WEB: www.nsforwarding.com
                 </td>
               </tr>
               <tr>
                 <td align='center' id='numbv'>
                   <h4></br>ARRIVAL NOTICE</h4>
                 </td>
               </tr>
               <tr>
                 <td align='center' id='datee'>
                   <h6>ESTIMATED ARRIVAL  : ";
                   $output.= $rowmbl['est_arrival'];
                   $output.= "</h4>
                 </td>
               </tr>
               <tr>
                 <td  id='borde'>
                   <table>
                     <tr>
                       <td id='padi'><h6>CONSIGNEE:-</h6>";
                       $output .= $row2['consign'];
                      $output .=  "</br>";
                      $output .= $row3['adrs'];
                         $output .= "</td>
                       <td id='pads' ><h6>SHIPPER:-</h6>";
                      $output .=  $row2['shipper'];
                $output .= "</br>
                       JAPAN</td>
                     </tr>
                   </table>
                 </td>
               </tr>
               <tr>
                 <td></br></td>
               </tr>
               <tr>
                 <td  id='borde'>
                   <table>
                     <tr>
                       <td id='pad1'>OBL: </td>
                       <td id='pad3'><strong>";
                     $output .=   $mastr;
                       $output .= "</strong></td>
                       <td id='pad1'>BL: </td>
                       <td id='pad3'><strong>";
                     $output .=   $hbl;
                    $output .= "</strong></td>
                    <td id='pad1'>SOB:</td>
                       <td id='pad3'><strong>";
                       $output.= $row2['bokdate'];
                     $output.="</strong></td></tr>
                   </table>
                 </td>
               </tr>
               <tr>
                 <td  id='borde'>
                   <table>
                     <tr>
                       <td id='pad1'>Ocean Carrier:</td>
                       <td id='pad3'><strong>";
                       $output .= $rowmbl['sline'];
                       $output .= "</strong></td>
                       <td id='pad1'>Cargo Carrier Code:</td>
                       <td id='pad3'><strong>";
                       $output .= $rowmbl['carr_code'];
                       $output .= "</strong></td>
                       <td id='pad1'>Vessel/Voyage No:</td>
                       <td id='pad3'><strong>";
                       $output .= $rowmbl['ship_name'];
                       $output .= "</strong></td>
                     </tr>
                   </table>
                 </td>
               </tr>
               <tr>
                 <td  id='borde'>
                   <table>
                     <tr>
                       <td id='pad1'>Place of Recipt:</td>
                       <td id='pad3'><strong>";
                       $output .= $row2['load_port'];
                      $output .= "</strong></td>
                       <td id='pad1'>Port of Loading:</td>
                       <td id='pad3'><strong>";
                         $output .= $rowmbl['load_port'];
                        $output .= " </strong></td>
                     </tr>
                   </table>
                 </td>
               </tr>
               <tr>
                 <td  id='borde'>
                   <table>
                     <tr>
                       <td id='pad1'>Port of Discharge:</td>
                       <td id='pad3'><strong>";
                       $output .= $rowmbl['dest_port'];
                      $output .= "</strong></td>
                       <td id='pad1'>Place of Delivery:</td>
                       <td id='pad3'><strong>";
                         $output .= $row2['dest'];
                        $output .= " </strong></td>
                     </tr>
                   </table>
                 </td>
               </tr>
               <tr>
                  <td></br></td>
                </tr>";
                $output .= "
                <tr><td>
                <table border='1px' width='100%' class='detr'>
                <thead>
                  <tr>
                    <td id='thead'>Container No.</td>
                    <td id='thead'>Equipment Type.</td>
                    <td id='thead'>Mark/Seal</td>
                    <td id='thead'>No of Packages</td>
                    <td id='thead'>Description of Goods</td>
                    <td id='thead'>Gross Weight (KG)</td>
                    <td id='thead'>	Measurement (CBM)</td>
                  </tr>
                </thead>
                <tbody>
                ";
                foreach($result as $row)
                 {
                  $output .= '
                   <tr>
                    <td>'.$row['cont'].'</td>
                    <td>'.$row['type'].'</td>
                    <td>'.$row['seal'].'</td>
                    <td>'.$row['pakg'].'</td>
                    <td>'.$row['goods'].'</td>
                    <td>'.$row['kg'].'</td>
                    <td>'.$row['cbm'].'</td>
                   </tr>
                  ';
                 }
                 $output .= "</tbody><tfoot>
                 <tr><td>";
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
                   $uncdm = sprintf('%0.3f', $uncbm);
                   $output .= $row_count155;
$output .= " (Containers)</td><td></td><td></td><td>";
$output .= $unp;
$output.=" (Units)</td><td></td><td>";
$output.= $unkg;
$output.=" (KG)</td><td>";
$output.= $uncdm;
$output.="(CBM)</td></tr></tfoot></table>
</td>
</tr><tr>
  <td></br></td>
</tr>
<tr>
  <td></br></td>
</tr>
<tr>
  <td><table ><tr><td><strong>Agent Name:-</strong></td></tr>
<tr><td>NS FORWARDING PTY LTD</td></tr>
<tr><td>141 Old Fort Road Trafalgar Building Suite 5B ,DURBAN, SOUTH AFRICA</td></tr>
<tr><td>TEL: 031-3074767   &emsp; EMAIL: info@nsforwarding.com</td></tr>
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
<ul class='b'>
<li>This Arrival Notification Serves as a Courtesy Document Only and It Remains the Responsibility of the Client/Agent to Verify ETA's With NS FORWARDING (PTY) LTD</li>
<li>All Business Undertaken In Accordance With The Standard Trading Terms And Conditions Of NS FORWARDING (PTY) LTD, A Copy Available On Request</li>
<li>This Document May Be Used For Customs Clearance, This Arrival Notice Is Courtesy Advice Only It Remains The Responsibility Of The Consignee / Agent To Check The Actual Arrival Date And The Vessel / Voyage Details With The Shipping Line. NS FORWARDING (PTY) LTD Will Not Be Held Liable For Storage and/or Detention Incurred Due To Late Clearance.</li>
<li><strong>EMPTY TURN - IN DEPOT </strong> - It Remains The Sole Responsibility Of The Release Part And / Or Their Designated Agent / Transporter To Acquire The Correct Empty Turn-In Depot From The Relevant Ocean Carrier. NS FORWARDING (PTY) LTD and Its Agents Will Not Be Held Liable For Any Claims In This Regard</li>
<li>For Invoice Details, Shipment Details and Status of Your Account, Please Contact Our Office On <strong>+27 (31) 3074767</strong></li>
</ul>

  </td>
</tr>
               <tr>
                 <td align='center' id='bord'>FOR ONLINE TRACKING OF YOUR COMING SHIPMENTS KINDLY LOG INTO www.nsforwarding.com</br>IF YOU HAVE ANY QUERY KINDLY CONTACT NS FORWARDING OFFICE ON +27 31-3074767 </td>
               </tr>
             </table>
             </div>
         </div>
   </div>";
   return $output;
}

if(isset($_POST["action"]))
{
$usee = $_SESSION['username'];
$hist_hbl = $row4['qty'];
$hist_id = $row4['id'];
$hist_detail = "ANF Generated & Sent";
 $sqlit = "INSERT INTO hbl_hist (inv,hbl,detail,addby) VALUES ('$hist_id','$hist_hbl','$hist_detail','$usee')";
 mysqli_query($conn,$sqlit);
 include('pdf.php');
 $file_name = '' . $hbl . ' ANF.pdf';
 $html_code = '<link rel="stylesheet" href="bootstrap.min.css">';
 $html_code .= '<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>';
$html_code .= '<link href="dist/css/style.min.css" rel="stylesheet">';
$html_code .= '<link href="css/invpdf.css" rel="stylesheet">';
 $html_code .= writePdf();
 $pdf = new Pdf();
 $pdf->load_html($html_code);
 $pdf->render();
 $file = $pdf->output();
 file_put_contents($file_name, $file);

 $mailto = $mailtod;
 require 'PHPMailer-master/PHPMailerAutoload.php';
 $mail = new PHPMailer();
 $mail ->IsSmtp();
 $mail ->SMTPDebug = 0;
 $mail ->SMTPAuth = true;
 $mail ->SMTPSecure = 'ssl';
 $mail ->Host = "mail.nsforwarding.com";
 $mail ->Port = 465; // or 587
 $mail ->IsHTML(true);
 $mail ->Username = "billing@nsforwarding.com";
 $mail ->Password = "Skt@123786";
 $mail ->SetFrom("noreply@nsforwarding.com");
  $mail->addCC("datansfor@gmail.com");
    $mail->addCC("backup@nsforwarding.com");
    $mail->addCC("globalns27@gmail.com");
 $mail->addReplyTo("info@nsforwarding.com", "Reply");
 $mail ->Subject = "Arrival Notice ". $hbl . " NS FORWARDING";
 $mail ->Body = "
 <div class='container' style='width: 750px;margin: 0 auto;'>
			
            <table border='0' cellpadding='0' cellspacing='0' width='100%'>
                <tbody><tr>
                    <td style='background: #00B0F0; width: 50%; width: 50%; text-align: center;padding: 17px 12px;height: 187px;  vertical-align: center;' colspan='2'>
              
                        <h2 style=' font-size: 24px; color: #fff; display: block; font-weight: 500;    line-height: 24px; margin: 0px;'>ARRIVAL NOTIFICATION GENERATED </h2>
                    </td>
                    <td style='text-align: right; width: 50%;'><img src='http://nsforwarding.com/ns3/assets/images/logo.png' alt='NS Logo'></td>
                </tr>
            </tbody></table>


            <div style='width: 95%; margin: 0 auto;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%'>
                    <tbody><tr>
                        <td style='color: #303235; padding-right: 20px; height: 176px;line-height: 21px;' colspan='2'>
                            <p style='display: block; margin-bottom: 15px;font-size: 18px; font-weight: bold;'>Hello " . $consi . ",</p>
                            <p style='font-size: 18px;'>
								Kindly find below attached ANF for your upcoming shipment with NS FORWARDING (PTY) LTD
                            </p>
                        </td>
                        
                    </tr>
                </tbody></table>
       

                <div style='background: #f8fafd; padding: 15px; '>
                    <table border='0' cellpadding='0' cellspacing='0' width='100%' style='margin-top: 10px;'>
                        <tbody>
							<tr style='background: #f8fafd; color: #303235; '>
								<td style='padding: 4px 0px; width: 33.3%; border-bottom: 2px solid #ddd; font-size: 16px;'>Consignee :</td>
								<td style=' border-bottom: 2px solid #ddd;width: 33.3%; text-align:center;'><b>" . $consi . "</b></td>
								<td style='padding: 4px 0px; border-bottom: 2px solid #ddd;width: 33.3%; font-size: 16px; text-align: right; direction: rtl;'></td>
							</tr>
							<tr style='background: #f8fafd; color: #303235; '>
								<td style='padding: 4px 0px; width: 33.3%; border-bottom: 2px solid #ddd; font-size: 16px;'>BL Number :</td>
								<td style=' border-bottom: 2px solid #ddd;width: 33.3%; text-align:center;'><b>". $hbl . "</b></td>
								<td style='padding: 4px 0px; border-bottom: 2px solid #ddd;width: 33.3%; font-size: 16px; text-align: right; direction: rtl;'></td>
							</tr>
					
							<tr style='background: #f8fafd; color: #303235; '>
								<td style='padding: 4px 0px; border-bottom: 2px solid #ddd; width: 33.3%; font-size: 16px; '>Vessel/Voyage :</td>
								<td style=' border-bottom: 2px solid #ddd;  text-align:center; width: 33.3%; line-height: 20px;'><b>". $rowmbl['ship_name'] . "</b> </td>
								<td style='padding: 4px 0px; border-bottom: 2px solid #ddd; width: 33.3%; font-size: 16px;  text-align: right; direction: rtl;'></td>
							</tr>
							<tr style='background: #f8fafd; color: #303235; '>
								<td style='padding: 4px 0px; border-bottom: 2px solid #ddd; width: 33.3%; font-size: 16px; '>ETA :</td>
								<td style=' border-bottom: 2px solid #ddd;  text-align:center; width: 33.3%; line-height: 20px;'><b>". $rowmbl['est_arrival'] . "</b> </td>
								<td style='padding: 4px 0px; border-bottom: 2px solid #ddd; width: 33.3%; font-size: 16px;  text-align: right; direction: rtl;'></td>
							</tr>
							
						</tbody>
					</table>
                </div>

       <table border='0' cellpadding='0' cellspacing='0' width='100%' style='&lt;:APPS_AND_CHANNELS_HEADER_STYLE&gt;'>
            <tbody><tr>
                        <td colspan='2'>
                            <p style='color: #303235; font-weight: bold; padding-top:20px; font-size: 18px; line-height: 19px;'>NOTES:-
                                </p>
                        </td>
                        <td>
                            <p style='text-align: right; color: #303235; font-weight: bold; padding-top: 20px;font-size: 18px;
    line-height: 22px;'></p>
                        </td>
                    </tr>
                </tbody></table>
                <table border='0' cellpadding='0' cellspacing='0' width='100%'>
                    <tbody><tr>
						<td style='vertical-align: top;'>
							<a target='_blank' style='text-decoration: none;'> <span style='font-size: 18px;color: #303235;font-weight: bold;text-decoration: none;float: left;margin-top: 6px;'><br>ETD is not exact it is just estimated date.</span></a></br>
							<a target='_blank' style='text-decoration: none;'> <span style='font-size: 18px;color: red;font-weight: bold;text-decoration: none;float: left;margin-top: 6px;'>This ANF is generated According to Information Provided by Ocean Carrier.</span></a>
						</td>
						<td colspan='2' style='text-align:right;'>
						</td>
                    </tr>
                </tbody></table>
				<table border='0' cellpadding='0' cellspacing='0' width='100%'> 						<tbody><tr style='color: #303235;'> 							<td colspan='2' style='padding-top:20px; font-size: 18px;'>Have a nice day!</td> 							<td width='20px;'></td> 							<td style='text-align: right; font-size: 18px; padding-top: 20px;'></td> 						</tr> 					</tbody></table> 					<table border='0' cellpadding='0' cellspacing='0' width='100%'> 						<tbody><tr style='color: #303235;'> 							<td colspan='2' style='padding-top:20px; font-size: 18px; line-height: 22px;'>For any query, Email<a href='mailto:info@nsforwarding.com' target='_blank' style='font-size: 18px; font-weight: 500; text-decoration: none;color: #303235;'> info@nsforwarding.com</a> or <br>call us on <a href='tel:0766340019' style='font-size: 18px; font-weight: 500; text-decoration: none;color: #303235;'> 076 634 0019</a></td> 							<td width='20px;'></td> 							<td style='text-align: right; font-size: 18px; padding-top: 20px; direction: rtl; line-height: 22px;'></td></tr> </tbody></table><table border='0' cellpadding='0' cellspacing='0' width='100%'> <tbody><tr style='color: #303235;'> <td colspan='2' style='padding-top:20px; font-size: 18px; line-height: 22px;'>This is a system generated message. <br> </td> <td width='20px;'></td> 						<td dir='rtl' style='text-align: right; font-size: 18px; padding-top: 20px; line-height: 22px;'><br></td> </tr> </tbody></table>
            </div>
        </div>";
 $mail ->AddAddress($mailto);    //Sets message type to HTML
 $mail->AddAttachment($file_name);         //Adds an attachment from a path on the filesyste
 if($mail->Send())        //Send an Email. Return true on success or false on error
 {
  $message = '<label class="text-success">Arrival Notice has been sent successfully...</label>';
 }
 unlink($file_name);
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon.png">
    <title>Email Invoice- SHIPRO</title>

<link href="dist/css/style.min.css" rel="stylesheet">
<link href="css/invpdf.css" rel="stylesheet">

    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>

</head>
 <body>
  <br />
  <div class="container">

   <form method="post">
    <input type="submit" name="action" class="btn btn-danger" value="PDF Send" /><?php echo $message; ?>
   </form>
   <br />
   <?php
   echo writePdf();
   ?>
  </div>
  <br />
  <br />
 </body>
</html>
