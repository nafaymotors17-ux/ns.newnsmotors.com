<?php 
$homei="active";
$shipi="";
$accounti="";
?>
<!doctype html>
<html lang="en">
  <head>
    <title>Client Login - NS Forwarding</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php include('layout/css_head.php');?>
   
  </head>
  <body>
  <div class="top-logo">
  <img src="img/logo.png" />
</div>
  <div class="row">
    <div class="col"></div>
    <div class="col">
    <form action="login_check.php" method="post" name="login">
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
      <button type="submit" class="btn btn-primary" style="width:100%">Login</button>
    </div>
</form>
    </div>
    <div class="col"></div>
  </div>
</br>
   <!--footer-->
  <?php include('layout/js_bottom.php');?>
  </body>
</html>