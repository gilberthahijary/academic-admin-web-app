<?php
include("../frontend/includes/config.php");

$prd_Id = $_GET['prd_Id'];

if (!empty($prd_Id)) {

    mysqli_query($con, "DELETE FROM produk WHERE prd_Id='$prd_Id'");

    echo "<script>
            alert('Data produk berhasil dihapus!');
            document.location='inputproduk.php';
          </script>";

} else {

    echo "<script>
            alert('ID Produk tidak ditemukan!');
            document.location='inputproduk.php';
          </script>";
}
?>
