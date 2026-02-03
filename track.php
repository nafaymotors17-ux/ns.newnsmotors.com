<?php 
include('ns3/connect.php');

$ship_id = $_GET['id'];
if($ship_id==""){
  $alert= "<div class='alert alert-info' role='alert'>No BL Number Entered...</div>";
}else{
  $sql = "SELECT * FROM hbl WHERE qty='$ship_id'";
$result = mysqli_query($conn, $sql);
if(mysqli_num_rows($result) > 0){
  $row = mysqli_fetch_array($result);
  $hbl = $row['mbl'];
  $sql1 = "SELECT * FROM mbl WHERE mbl='$hbl'";
  $result1 = mysqli_query($conn, $sql1);
  $row1 = mysqli_fetch_array($result1);
  $alert= "<div class='alert alert-success' role='alert'>BL Number Found Check Details Below...</div>";
}else{
  $alert= "<div class='alert alert-danger' role='alert'>BL Number not found in system...</div>";
}


}




?>
<html lang="en">
  <head>
    <title>Tracking Results</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    
  </head>
  <body>
      <div class="container-fluid">
          <div class="row">
              <div class="col">
                  <div style="background-color:rgba(39, 39, 253, 0.815);text-align:center;padding:5px;">
                      <h3 style="color:white;font-weight:bold;">NS FORWARDING - SHIPMENT TRACKING</h3>
                  </div>
              </div>
          </div>
          <div class="row">
              
              <div class="col">
              </br>
              <form action="track.php" method="get">
              <div class="input-group mb-3">
  <input type="text" class="form-control" placeholder="Enter BL Number..." aria-label="Recipient's username" aria-describedby="basic-addon2" name="id">
  <div class="input-group-append">
    <button class="btn btn-outline-primary" type="submit">Track</button>
  </div>
</div>
</form>
<?php echo $alert; ?>


              </div>
             
          </div>
          <!--result row start-->
          <div class="row">
            
            <div class="col">
              <!--row start-->
              <div class="row">
                <div class="col">
                  <div class="form-group" style="font-size:small;">
                    <label for="">HBL</label>
                    <input type="text" class="form-control" name="" id="" aria-describedby="helpId" placeholder="" value="<?php echo $row['qty'];?>" readonly>
                  </div>
                </div>
                <div class="col">
                  <div class="form-group" style="font-size:small;">
                    <label for="">Consignee</label>
                    <input type="text" class="form-control" name="" id="" aria-describedby="helpId" placeholder="" value="<?php echo $row['consign'];?>" readonly>
                  </div>
                </div>
              </div>
              <!--row end-->
              <!--row start-->
              <div class="row">
                <div class="col">
                  <div class="form-group" style="font-size:small;">
                    <label for="">Vessel/Voyage</label>
                    <input type="text" class="form-control" name="" id="" aria-describedby="helpId" placeholder="" value="<?php echo $row1['ship_name'];?>" readonly>
                  </div>
                </div>
                <div class="col">
                  <div class="form-group" style="font-size:small;">
                    <label for="">Status</label>
                    <input type="text" class="form-control" name="" id="" aria-describedby="helpId" placeholder="" value="<?php echo $row['r_status'];?>" readonly>
                  </div>
                </div>
              </div>
              <!--row end-->
              <!--row start-->
              <div class="row">
                <div class="col">
                  <div class="form-group" style="font-size:small;">
                    <label for="">ETD</label>
                    <input type="text" class="form-control" name="" id="" aria-describedby="helpId" placeholder="" value="<?php echo $row['bokdate'];?>" readonly>
                  </div>
                </div>
                <div class="col">
                  <div class="form-group" style="font-size:small;">
                    <label for="">ETA</label>
                    <input type="text" class="form-control" name="" id="" aria-describedby="helpId" placeholder="" value="<?php echo $row1['est_arrival'];?>" readonly>
                  </div>
                </div>
              </div>
              <!--row end-->
              <!--row start-->
              <div class="row">
                <div class="col">
                  <div class="form-group" style="font-size:small;">
                    <label for="">Place of Recipt</label>
                    <input type="text" class="form-control" name="" id="" aria-describedby="helpId" placeholder="" value="<?php echo $row1['load_port'];?>" readonly>
                  </div>
                </div>
                <div class="col">
                  <div class="form-group" style="font-size:small;">
                    <label for="">Port of Loading</label>
                    <input type="text" class="form-control" name="" id="" aria-describedby="helpId" placeholder="" value="<?php echo $row['load_port'];?>" readonly>
                  </div>
                </div>
              </div>
              <!--row end-->
              <!--row start-->
              <div class="row">
                <div class="col">
                  <div class="form-group" style="font-size:small;">
                    <label for="">Port of Discharge</label>
                    <input type="text" class="form-control" name="" id="" aria-describedby="helpId" placeholder="" value="<?php echo $row['dest'];?>" readonly>
                  </div>
                </div>
                <div class="col">
                  <div class="form-group" style="font-size:small;">
                    <label for="">Place of Delivery</label>
                    <input type="text" class="form-control" name="" id="" aria-describedby="helpId" placeholder="" value="<?php echo $row1['dest_port'];?>" readonly>
                  </div>
                </div>
              </div>
              <!--row end-->
              <table style="width:100%;text-align: center;font-size:small;">
                <tr><th>Container</th><th>Seal</th><th>Type</th><th>Goods</th><th>Units</th></tr>
                <?php
$sql2 = "SELECT * FROM contain WHERE hbl='$ship_id'";
$result2 = mysqli_query($conn, $sql2);
if (mysqli_num_rows($result2) > 0) {
    // output data of each row
while($row2 = mysqli_fetch_array($result2)) {
  echo "<tr>";
  echo "<td style='padding:3px;border:1px solid white;background-color: antiquewhite;'>" . $row2['cont'] . "</td>";
  echo "<td style='padding:3px;border:1px solid white;background-color: antiquewhite;'>" . $row2['seal'] . "</td>";
  echo "<td style='padding:3px;border:1px solid white;background-color: antiquewhite;'>" . $row2['type'] . "</td>";
  echo "<td style='padding:3px;border:1px solid white;background-color: antiquewhite;'>" . $row2['goods'] . "</td>";
  echo "<td style='padding:3px;border:1px solid white;background-color: antiquewhite;'>" . $row2['pakg'] . "</td>";
  echo "</tr>";
  }
}
?>

              </table>
            </div>
            </br>
            </br>
            <div class="footer" style="margin-top: 20px;width: 100%;background-color:rgba(39, 39, 253, 0.815);color: white;text-align: center;">
            <p><i class="fa fa-copyright" aria-hidden="true"></i> All Rights Reserved. 2016-2022 NS Forwarding (Pty) LTD</p>
          </div>
          </div>
          <!--result row end-->
          
      </div>
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>