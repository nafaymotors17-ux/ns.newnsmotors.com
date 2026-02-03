<?php 
$homei="active";
$shipi="";
$accounti="";
?>
<!doctype html>
<html lang="en">
  <head>
    <title>Office Login - NS Forwarding</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css"rel="stylesheet"/>
 <!-- Bootstrap CSS -->
 <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css" >
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css" >
   
  </head>
  <body>
  <div class="row">
      <div class="col"></div>
      <div class="col"><img src="assets/images/logo.png" /></div>
      <div class="col"></div>
  
</div>
  <div class="row">
    <div class="col"></div>
    <div class="col">
    <form action="logins.php" method="post" name="login">
    <div class="row">
      <div class="form-group" style="width:100%">
        <label for="">Username</label>
        <input type="text" class="form-control" name="username" placeholder="Enter your username...">
      </div>
      </div>
      <div class="row">
      <div class="form-group" style="width:100%">
        <label for="">Password</label>
        <input type="password" class="form-control" name="password"placeholder="Ente Your Password...">
      </div>
    </div>
    <div class="row">
      <button type="submit" class="btn btn-primary" style="width:100%">Employee Login</button>
    </div>
</form>
    </div>
    <div class="col"></div>
  </div>
</br>
   <!--footer-->
  
  </body>
</html>