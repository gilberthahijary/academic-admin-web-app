<?php
include("../frontend/includes/config.php");

$pel_Id = $_GET['pel_Id'];

if (!empty($pel_Id)) {

    mysqli_query($con, "DELETE FROM pelanggan 
                        WHERE pel_Id='$pel_Id'");

    echo "<script>
            alert('Data pelanggan berhasil dihapus!');
            document.location='inputpelanggan.php';
          </script>";

} else {

    echo "<script>
            alert('Parameter ID pelanggan tidak ditemukan!');
            document.location='inputpelanggan.php';
          </script>";
}
?>
