<?php
include("../frontend/includes/config.php");

$mhs_NPM = $_GET['mhs_NPM'];
$dosen_NIDN = $_GET['dosen_NIDN'];

mysqli_query($con, "DELETE FROM bimbinganskripsi 
    WHERE mhs_NPM='$mhs_NPM' AND dosen_NIDN='$dosen_NIDN'");

echo "<script>
        alert('Data berhasil dihapus!');
        document.location='inputbimbinganskripsi.php';
      </script>";
?>
