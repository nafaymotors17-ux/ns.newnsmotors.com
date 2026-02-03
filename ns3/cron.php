<?php
include('connect.php');
$stat = "ON-BOARD";
$sql = ("select * from hbl where state='$stat'");
$result = mysqli_query($conn,$sql);
if (1==1) {
while($row = mysqli_fetch_array($result)) {
$consi = $row['consign'];
$mastr = $row['mbl'];
$hbl = $row['qty'];
$sqlmbl = ("select * from mbl where mbl = '$mastr'");
$resultsmbl = mysqli_query($conn,$sqlmbl);
$rowmbl = mysqli_fetch_array($resultsmbl);
$sql5 = ("select * from users_nor where naam = '$consi'");
$results5 = mysqli_query($conn,$sql5);
$row5 = mysqli_fetch_array($results5);
$mailto = $row5['email'];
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
$mail ->Subject = "Shipment Notice";
$mail ->Body = "Dear, '". $consi . "' <p>Your Shipment HBL: '". $hbl . "'</p><p>Estimated Arrival : '". $rowmbl['est_arrival'] . "'</p><p>Port of Loading: '". $rowmbl['load_port'] . "'  Port of Discharge: '". $rowmbl['dest_port'] . "'  </p><p>*** For More Information Contact NS FORWARDING Office on info@nsforwarding.com ***</p>";
$mail ->AddAddress($mailto);    //Sets message type to HTML
        //Adds an attachment from a path on the filesyste
$mail->Send();        //Send an Email. Return true on success or false on error
};
}
?>
