<?php
include("../frontend/includes/config.php");

$pes_Id = $_GET['pes_Id'];

if (!empty($pes_Id)) {

    mysqli_query($con, "DELETE FROM pesanan 
                        WHERE pes_Id='$pes_Id'");

    echo "<script>
            alert('Data pesanan berhasil dihapus!');
            document.location='inputpesanan.php';
          </script>";

} else {

    echo "<script>
            alert('Parameter ID Pesanan tidak ditemukan!');
            document.location='inputpesanan.php';
          </script>";
}
?>
