<?php
include("../frontend/includes/config.php");

$dosen_NIDN = $_GET['dosen_NIDN'];

if (!empty($dosen_NIDN)) {
    mysqli_query($con, "DELETE FROM dosen WHERE dosen_NIDN='$dosen_NIDN'");
    echo "<script>
            alert('Data dosen berhasil dihapus!');
            document.location='inputdosen.php';
          </script>";
} else {
    echo "<script>
            alert('NIDN tidak ditemukan!');
            document.location='inputdosen.php';
          </script>";
}
?>
