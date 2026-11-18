<?php
$servername =  "localhost";
$username = "root";
$password = "";
$dbname = "tugasakhir";

//membuat koneksi
$con = new mysqli($servername, $username, $password, $dbname);

//cek koneksi
if ($con->connect_error) {
    die("Koneksi gagal: " . $con->connect_error);
}
?>