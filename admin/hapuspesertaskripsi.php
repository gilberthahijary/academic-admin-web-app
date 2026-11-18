<?php
include("../frontend/includes/config.php");

$mhs_NPM = $_GET['mhs_NPM'];

if (!empty($mhs_NPM)) {

    mysqli_query($con, "DELETE FROM pesertaskripsi 
                        WHERE mhs_NPM='$mhs_NPM'");

    echo "<script>
            alert('Data peserta skripsi berhasil dihapus!');
            document.location='inputpesertaskripsi.php';
          </script>";

} else {

    echo "<script>
            alert('Parameter NPM tidak ditemukan!');
            document.location='inputpesertaskripsi.php';
          </script>";
}
?>
