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
$cle = "HELLO";

function writePdf($cle){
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
   EMAIL: info@nsforwarding.co.za      WEB: www.nsforwarding.com
                 </td>
               </tr>
               <tr>
                 <td align='center' id='numbv'>
                   <h4></br>RELEASE ADVICE TO OCEAN CARRIER</h4>
                 </td>
               </tr>
               <tr>
                 <td align='center' >
                   <h6>DATE:";
                   $output.= date('Y-m-d');
                   $output.= "</h6>
                 </td>
               </tr>
               <tr>
                 <td align='left' >
                   <h6>TO: ";
                    $output.= $rowmbl['sline'];
                    $output.="</h6>
                 </td>
               </tr>
               <tr>
                 <td align='left' >
                   <h6>Vessel/Voyage No: ";
                  $output.= $rowmbl['ship_name'];
                   $output.="</h6>
                 </td>
               </tr>
               <tr>
                 <td align='left' >
                   <h6>OBL: ";
                   $output.= $rowmbl['mbl'];
                   $output.="</h6>
                 </td>
               </tr>
               <tr>
                 <td align='left' >
                   <h6>RELEASE PARTY: ";
                  $output.= $cle; 
                   $output.="</h6>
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

                <tr><td>
                <table border='1px' width='100%' class='detr'>
                <thead>
                  <tr>
                    <td id='thead'>Container No.</td>
                    <td id='thead'>Mark/Seal No.</td>
                    <td id='thead'>Equipment Type</td>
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
</tr>";
              $output .= " <tr>
                <td></br></td>
              </tr>
              <tr>
                <td><table><tr><td>Should you have any queries, please do not hesitate to contact our office</td></tr><tr><td><strong>Kind Regards</strong></td></tr>
<tr><td>NS FORWARDING PTY LTD</td></tr>
<tr><td>141 Old Fort Road Trafalgar Building Suite 5B ,DURBAN, SOUTH AFRICA</td></tr>
<tr><td>TEL: 031-3074767   &emsp; EMAIL: info@nsforwarding.com</td></tr>
                </table></td>
              </tr>
              <tr>
                <td></br></td>
              </tr>
              <tr>
                <td align='center' id='bord'>***Stamp & Signature Not Manditory on System Generated Advice/Letter ***</td>
              </tr>
            </table>
            </div>
        </div>
</div>";
   return $output;
}

if(isset($_POST["action"]))
{
$cle = $_POST['party'];
 include('pdf.php');
 $file_name = '' . $hbl . ' -  REL - ' . $consi . ' .pdf';
 $html_code = '<link rel="stylesheet" href="bootstrap.min.css">';
 $html_code .= '<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>';
$html_code .= '<link href="dist/css/style.min.css" rel="stylesheet">';
$html_code .= '<link href="css/invpdf.css" rel="stylesheet">';
 $html_code .= writePdf($cle);
 $pdf = new Pdf();
 $pdf->load_html($html_code);
 $pdf->render();
 $file = $pdf->output();
 file_put_contents($file_name, $file);

 $mailto = "backup@nsforwarding.com";
require 'PHPMailer-master/PHPMailerAutoload.php';
 $mail = new PHPMailer();
 $mail ->IsSmtp();
 $mail ->SMTPDebug = 0;
 $mail ->SMTPAuth = true;
 $mail ->SMTPSecure = 'ssl';
 $mail ->Host = "mail.nsforwarding.com";
 $mail ->Port = 465; // or 587
 $mail ->IsHTML(true);
 $mail ->Username = "noreply@nsforwarding.com";
 $mail ->Password = "Skt@123786";
 $mail ->SetFrom("noreply@nsforwarding.com");
  $mail->addCC("datansfor@gmail.com");
  $mail->addCC("globalns27@gmail.com");
 $mail->addReplyTo("info@nsforwarding.com", "Reply");
 $mail ->Subject = 'Release "'. $hbl . '"';
 $mail ->Body = 'Kindly Check Attached Release Advice for Your Upcoming Shipment with</br> NS FORWARDING (PTY) LTD <p>Make Sure to pay all your Invoice Before Arrival Date to get timely realease of your goods </p><p>***This is system generated Invoice***</p>';
 $mail ->AddAddress($mailto);    //Sets message type to HTML
 $mail->AddAttachment($file_name);         //Adds an attachment from a path on the filesyste
 if($mail->Send())        //Send an Email. Return true on success or false on error
 {
  $message = '<label class="text-success">Customer Details has been send successfully...</label>';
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
    <title><?php echo $hbl; ?></title>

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
    <input type="text" name="party" />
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
