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
  $roemaster = $rowmbl['roe'];
  
  $sql3 = ("select * from users_nor where naam = '$consi'");
  $results3 = mysqli_query($conn,$sql3);
  $row3 = mysqli_fetch_array($results3);
  $sql = ("select * from contain where hbl='$hbl'");
  $result = mysqli_query($conn, $sql);
  $sqlm = ("select * from tariff where mbl='$mastr' order by id DESC");
  $resultm = mysqli_query($conn, $sqlm);
   $output = "  <div class='row'>
         <div class='col-md-12'>
           <div class='card card-body printableArea' style='padding:10px;'>
           <p></p>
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
                   <h4></br>REF #: INV000";
                   $output.= $row2['id'];
                   $output.= "</h4>
                 </td>
               </tr>
               <tr>
                 <td align='right' id='datee'>
                   <h6>DATE: ";
                  $output .= date("Y-m-d");
                   $output .= "</h6>
                 </td>
               </tr>
               <tr>
                 <td  id='borde'>
                   <table>
                     <tr>
                       <td id='padi' style='font-size:x-small;'><h6 style='color:#00B0F0;'>INVOICE TO:-</h6>";
                       $output .= $row2['consign'];
                      $output .=  "</br>";
                      $output .= $row3['adrs'];
                         $output .= "</td>
                       <td id='pads' style='font-size:x-small;'><h6 style='color:#00B0F0;'>SHIPPER:-</h6>";
                      $output .=  $row2['shipper'];
                $output .= "</br>
                       JAPAN</td>
                     </tr>
                   </table>
                 </td>
               </tr>
               <tr>
                 <td  id='borde'>
                   <table style='font-size:x-small;'>
                     <tr>
                       <td id='pad1'>B/L NO:</td>
                       <td id='pad3'><strong>";
                     $output .=   $hbl;
                       $output .= "</strong></td>
                       <td id='pad1'>VESSEL/VOYAGE NO:</td>
                       <td id='pad3'><strong>";
                     $output .=   $rowmbl['ship_name'];
                    $output .= "</strong></td>
                     </tr>
                   </table>
                 </td>
               </tr>
               <tr>
                 <td  id='borde' style='font-size:x-small;'>
                   <table>
                     <tr>
                       <td id='pad1'>PORT OF LOADING:</td>
                       <td id='pad3'><strong>";
                       $output .= $row2['load_port'];
                       $output .= "</strong></td>
                       <td id='pad1'>ETD:</td>
                       <td id='pad3'><strong>";
                       $output .= $row2['bokdate'];
                       $output .= "</strong></td>
                     </tr>
                   </table>
                 </td>
               </tr>
               <tr>
                 <td  id='borde'>
                   <table style='font-size:x-small;'>
                     <tr>
                       <td id='pad1'>PORT OF DISCHARGE:</td>
                       <td id='pad3'><strong>";
                       $output .= $row2['dest'];
                      $output .= "</strong></td>
                       <td id='pad1'>ETA:</td>
                       <td id='pad3'><strong>";
                         $output .= $rowmbl['est_arrival'];
                        $output .= " </strong></td>
                     </tr>
                   </table>
                 </td>
               </tr>
              <tr>
              <td align='center' id='bord'  style='color:#00B0F0;font-weight:bold;font-size:x-small;'> Shipping Deadline: 72 Hours Before ETA, Must Read Notice in End of Invoice</td>
              </tr>
               <tr>
                  <td></br></td>
                </tr>";
                $output .= "
                <tr><td>
                <table border='1px' width='100%' class='detr' style='font-size:x-small;'>
                <thead>
                  <tr style='background-color:#00B0F0;'>
                    <td id='thead' style='color:white;'>Container No.</td>
                    <td id='thead' style='color:white;'>Mark/Seal No.</td>
                    <td id='thead' style='color:white;'>Equipment Type</td>
                  </tr>
                </thead>
                <tbody>
                ";
                foreach($result as $row)
                 {
                  $output .= '
                   <tr>
                    <td>'.$row['cont'].'</td>
                    <td>'.$row['seal'].'</td>
                    <td>'.$row['type'].'</td>
                   </tr>
                  ';
                 }
                 $output .= "</tbody><tfoot>
                 <tr><td>";
                   $sql155 = $conn->query("SELECT * FROM contain WHERE hbl='$hbl'");
                   $row_count155= mysqli_num_rows($sql155);
                   $output .= $row_count155;
$output .= " (Containers)</td></tr></tfoot></table>
</td>
</tr><tr>
  <td></br></td>
</tr>
<tr>
  <td><table border='1px' width='100%' class='detr' id='tabtar' style='font-size:x-small;'>
  <thead>
    <tr style='background-color:#00B0F0;'> 
      <td id='thead' style='color:white;'>DETAILS</td>
      <td id='thead' style='color:white;'>QTY</td>
      <td id='thead' style='color:white;'>CHARGES</td>
      <td id='thead' style='color:white;'>CURRENCY</td>
      <td id='thead' style='color:white;'>ROE</td>
      <td id='thead' style='color:white;'>SUBTOTAL</td>
      <td id='thead' style='color:white;'>VAT 15%</td>
      <td id='thead' style='color:white;'>TOTAL</td>
    </tr>
  </thead>
  <tbody>";
  $sum = "0";
  foreach($resultm as $rowm)
   {
    $output .= '
     <tr>
      <td>'.$rowm['name'].'</td>
      <td>'.$row_count155.'</td>
      <td>'.$rowm['ammount'].'</td>
      <td>'.$rowm['curren'].'</td>';
      $currenc = $rowm['curren'];
      if($currenc=="ZAR"){
    $currency = 1;
}elseif($currenc=="USD"){
    $currency = $roemaster;
}
     $output .='<td>'.$currency.'</td>';
     $kitny = $rowm['ammount'];
     $tota = $kitny*$row_count155;
     $gtota = $tota*$currency;
     $output .='<td>'.round($gtota, 2).'</td>';
     if($rowm['tax']=='YES'){
    $tax = (15/100)*$gtota;
}else{
    $tax = 0;
}
$output .='<td>'.round($tax, 2).'</td>';
$gtotal = $gtota+$tax;
$output .='<td>'.round($gtotal, 2).'</td>';
     $sumd = $sumd+$gtotal;
     $output.='</tr>
    ';
   }
   $sumf = round($sumd, 2);
$output.="</tbody>
<tfoot>
<tr style='background-color:#00B0F0;'><td style='color:white;' colspan='7' align='right'><strong>Total Payable in ZAR:</strong></td><td style='color:white;font-size:small;'><strong>R " . $sumf . "</strong></td></tr></tfoot>
</table></td>";

              $output .= " <tr>
                 <td></br></td>
               </tr>
               <tr>
                 <td><table border='1px'><tr style='background-color:#00B0F0;'><td colspan='2' style='color:white;font-size:x-small;'><strong>BANK DETAILS</strong></td></tr>
               <tr><td style='font-size:x-small;'>ACCOUNT NAME: </td><td style='font-size:x-small;'>NS FORWARDING PTY LTD</td></tr>
               <tr><td style='font-size:x-small;'>BANK NAME: </td><td style='font-size:x-small;'>FIRST NATIONAL BANK (FNB)</td></tr>
               <tr><td style='font-size:x-small;'>A/C NO:</td><td style='font-size:x-small;'>62683541140</td></tr>
               <tr><td style='font-size:x-small;'>BRANCH NAME: </td><td style='font-size:x-small;'>BEACH BRANCH</td></tr>
               <tr><td style='font-size:x-small;'>BRANCH CODE: </td><td style='font-size:x-small;'>220126</td></tr>
                 </table></td>
               </tr>
               <tr>
                 <td></br></td>
               </tr>
               <tr>
                 <td align='center' id='borde'  style='font-size:x-small;'>INVOICE APPROVED BY:  ";
                 $output.= $row2['aprr'];
                 $output.=" <img src='signature.PNG' width='70' height='30'/></td>
               </tr>
               <tr>
               <td style='font-size:x-small;'>
               Shipment Tracking Link : <a href='https://nsforwarding.com/track.php?id=";
               $output.= $hbl;
               $output.="' >";
               $output.= $hbl;
               $output.="</a> | Online Customer Portal Details | Link: www.nsforwarding.com/ns2 | For Your Company Username & Password Send Request to info@nsforwarding.com
               </td>
               </tr>
               <tr>
                 <td></br></td>
               </tr>
               <tr>
                 <td align='left' id='bord' style='color:red;font-weight:bold;font-size:8px;' >Notice: Maersk line empty returns Note:  You have 5 free days from date of discharge to return empties to nominated Maersk Line depots. DETENTION will be charged from the 6th day.</td>
               </tr>
                <tr>
                 <td align='left' id='bord' style='color:black;font-weight:bold;font-size:8px;' >ALERT: It is mandatory to submit documents & take release from shipping line before 72 Hours of the Vessel ETA otherwise we will not be held responsible for any storage or demurage charges it will be charged to client.</br>Try to make payment earlier because due to a lot of payments our bank limits gets full. Release & Payment to Shipping Line will only be done once funds reflected to our account so make real time or pay n clearn now payments, after funds reflect it need minimum 4 hours to process your release & make payment to shipping line after checking your Surrendered BL.
                 </br>Overstay will be passed after deadline without notice & Client will be liable for any charges occured.</td>
               </tr>
                <tr>
                 <td align='left' id='bord' style='color:black;font-weight:bold;font-size:8px;'>Our Online Client Portal is launched last month get your login details by sending a email to info@nsforwarding.com & Get Real Time info about all your shipments,invoices & Releases.</td>
               </tr>
               <tr>
                 <td align='left' id='bord' style='color:black;font-weight:bold;font-size:8px;'>NOTICE: NO SHIPMENT WILL BE RELEASED WITHOUT SURRENDERED BL COPY</br></td>
               </tr>
             </table>
             </div>
         </div>
   </div>";
   return $output;
}
//<img src='fott.png' />
if(isset($_POST['action']))
{
    $usee = $_SESSION['username'];
$hist_hbl = $row4['qty'];
$hist_id = $row4['id'];
$hist_detail = "Invoice Sent to ".$mailtod." ";
 $sqlit = "INSERT INTO hbl_hist (inv,hbl,detail,addby) VALUES ('$hist_id','$hist_hbl','$hist_detail','$usee')";
 mysqli_query($conn,$sqlit);
$done="SENT";
$sqldte = "UPDATE hbl SET mail='$done' WHERE hbl='$hbl'";
mysqli_query($conn, $sqldte);

 include('pdf.php');
 $file_name = '' . $hbl . ' INV.pdf';
 $html_code = '<link rel="stylesheet" href="bootstrap.min.css">';
 $html_code .= '<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>';
$html_code .= '<link href="dist/css/style.min.css" rel="stylesheet">';
$html_code .= '<link href="css/invpdf.css" rel="stylesheet">';
$html_code .= '<style>@page { margin: 15px 15px 15px 15px; }</style>';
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
    $mail->addCC("razahassan1361@gmail.com");
 $mail->addReplyTo("info@nsforwarding.com", "Reply");
 $mail ->Subject = "INV000" . $row4['id'] . " BL ". $hbl . " NS FORWARDING";
 $mail ->Body = "
 <div class='container' style='width: 750px;margin: 0 auto;'>
			
            <table border='0' cellpadding='0' cellspacing='0' width='100%'>
                <tbody><tr>
                    <td style='background: #00B0F0; width: 50%; width: 50%; text-align: center;padding: 17px 12px;height: 187px;  vertical-align: center;' colspan='2'>
              
                        <h2 style=' font-size: 24px; color: #fff; display: block; font-weight: 500;    line-height: 24px; margin: 0px;'>INVOICE GENERATED </h2>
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
								Kindly find below invoice details and attached system generated invoice</p>
								<p style='font-size: 18px;'><strong>If Any Error in Invoice Rates Kindly Contact us Immediately.</strong></p>
								<p style='font-size: 18px;'>
								Errors & Ommisions Are Acceptable.
                            </p>
                            <p style='font-size: 18px;color:red;font-weight:bold;'>
                            Maersk line empty returns Note:  You have 5 free days from date of discharge to return empties to nominated maersk line depots. DETENTION will be charged from the 6th day. Kindly 
                            Plan your transportation accordingly. NS Forwarding Pty Ltd will not be liable for any charges occured.
                            </p>
                            <p style='font-size: 18px;color:red;'>
								ALERT: It is mandatory to submit documents & take release from shipping line before 72 Hours of the Vessel ETA otherwise we will not be held responsible for any storage or demurage charges it will be charged to client.
Try to make payment earlier because due to a lot of payments our bank limits gets full. Release & Payment to Shipping Line will only be done once funds reflected to our account so make real time or pay n clearn now payments, after funds reflect it need minimum 4 hours to process your release & make payment to shipping line after checking your Surrendered BL.
Overstay will be passed after deadline without notice & Client will be liable for any charges occured.
                            </p>
                             
                        </td>
                        
                    </tr>
                </tbody></table>
       

                <div style='background: #f8fafd; padding: 15px; '>
                    <table border='0' cellpadding='0' cellspacing='0' width='100%' style='margin-top: 10px;'>
                        <tbody>
							<tr style='background: #f8fafd; color: #303235; '>
								<td style='padding: 4px 0px; width: 33.3%; border-bottom: 2px solid #ddd; font-size: 16px;'>Invoice Number :</td>
								<td style=' border-bottom: 2px solid #ddd;width: 33.3%; text-align:center;'><b>INV000" . $row4['id'] . "</b></td>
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
                        <p style='font-size: 18px;'>NOTICE: NO SHIPMENT WILL BE RELEASED WITHOUT SURRENDERED BL COPY</p>
                            <p style='font-size: 18px;'>
								Our Online Client Portal is launched last month get your login details by sending a email to info@nsforwarding.com & Get Real Time info about all your shipments,invoices & Releases.
                            </p>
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
							<a target='_blank' style='text-decoration: none;'> <span style='font-size: 18px;color: #303235;font-weight: bold;text-decoration: none;float: left;margin-top: 6px;'><br>Use Invoice Number INV000" . $row4['id'] . " as Payment Reference</span></a></br>
							<a target='_blank' style='text-decoration: none;'> <span style='font-size: 18px;color: red;font-weight: bold;text-decoration: none;float: left;margin-top: 6px;'>Any Shipment will not be released without Surrendered BL Copy</span></a>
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
  $message = '<label class="text-success">Invoice has been sent successfully...</label>';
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
   <?php echo $miltod; ?>
   <br />
   <?php
   echo writePdf();
   ?>
  </div>
  <br />
  <br />
 </body>
</html>
