<!DOCTYPE html>
<html lang="id">
<head>
  <title>Dashboard Tugas Akhir</title>
  <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="css/login.css">
</head>

<?php
include "../frontend/includes/config.php";
ob_start();
session_start();

if(isset($_POST["login"]))
{
    $useremail = $_POST["user"];
    $userpass = $_POST["pass"];
    $sql_login = mysqli_query($con, "SELECT * FROM admin WHERE admin_USER = '$useremail' AND admin_PASS = '$userpass'");
    
    if(mysqli_num_rows($sql_login) > 0)
    {
        $row_admin = mysqli_fetch_array($sql_login);
        $_SESSION['useremail'] = $row_admin['admin_USER'];
        header("location:dashboard.php");
        exit; 
    } else {
        $error = "Email atau password salah!";
    }
}
?>

<body>
<div class="container">
  <!-- kolom kiri -->
  <div class="kolomkiri col-md-4 text-center">
    <h2>TUGAS AKHIR</h2>
    <h2>WebDevelopment</h2>
    <h5>Gilbert Valentino Hahijary</h5>
    <h5>825240070</h5>
  </div>

  <!-- kolom kanan -->
  <div class="kolomkanan col-md-8">
    <div class="login-box">
      <h5 class="text-centermb-4">LOGIN</h5>
      <form method="post">
      <div class="mb-3">
        <input type="email" class="form-control" placeholder="Enter Email" required name="user">
      </div>
      <div class="mb-3">
        <input type="password" class="form-control" placeholder="Enter Password" required name="pass">
      </div>
      <input type="submit" class="btn btn-login" value="Login" name="login">
    </form>

    </div>
  </div>
</div>

</body>

<?php 
 mysqli_close($con);
ob_end_flush();
?>

</html>
