<?php
include("../frontend/includes/config.php");

$mhs_NPM = isset($_GET['mhs_NPM']) ? $_GET['mhs_NPM'] : "";

if (!empty($mhs_NPM)) {

    $query = "DELETE FROM ujianskripsi WHERE mhs_NPM='$mhs_NPM'";
    mysqli_query($con, $query);

    echo "<script>
            alert('Data ujian skripsi berhasil dihapus!');
            document.location='inputujianskripsi.php';
          </script>";

} else {

    echo "<script>
            alert('Parameter NPM tidak ditemukan!');
            document.location='inputujianskripsi.php';
          </script>";
}
?>
