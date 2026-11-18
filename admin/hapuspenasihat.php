<?php
include("../frontend/includes/config.php");

$mhs_NPM = $_GET['mhs_NPM'];
$dosen_NIDN = $_GET['dosen_NIDN'];

if (!empty($mhs_NPM) && !empty($dosen_NIDN)) {

    mysqli_query($con, "DELETE FROM penasihat 
                        WHERE mhs_NPM='$mhs_NPM' 
                        AND dosen_NIDN='$dosen_NIDN'");

    echo "<script>
            alert('Data penasihat berhasil dihapus!');
            document.location='inputpenasihat.php';
          </script>";

} else {

    echo "<script>
            alert('Parameter tidak ditemukan!');
            document.location='inputpenasihat.php';
          </script>";
}
?>
