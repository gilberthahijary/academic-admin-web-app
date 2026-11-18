<!DOCTYPE html>
<html lang="en">

<?php include "bagiankode/head.php"; ?>

<?php
ob_start();
session_start();

if (!isset($_SESSION['useremail'])) {
    header("Location: login.php");
    exit();
}

include("../frontend/includes/config.php");

if (!isset($_GET['pes_Id'])) {
    echo "<script>alert('Parameter pes_Id tidak ditemukan!'); document.location='inputpesanan.php';</script>";
    exit();
}

$pes_Id_LAMA = $_GET['pes_Id'];

$q = mysqli_query($con, "SELECT * FROM pesanan WHERE pes_Id='$pes_Id_LAMA'");
$data = mysqli_fetch_array($q);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); document.location='inputpesanan.php';</script>";
    exit();
}

if (isset($_POST['Ubah'])) {
    $pel_Id      = $_POST['pel_Id'];
    $prd_Id      = $_POST['prd_Id'];
    $pes_Tanggal = $_POST['pes_Tanggal'];   
    $pes_Qty     = $_POST['pes_Qty'];

    if (!empty($_FILES['pes_Dokumen']['name'])) {

        $file_name = $_FILES['pes_Dokumen']['name'];
        $tmp_name  = $_FILES['pes_Dokumen']['tmp_name'];
        $upload_dir = "dokumen/";

        move_uploaded_file($tmp_name, $upload_dir . $file_name);

        $pes_Dokumen = $file_name;

    } else {
        $pes_Dokumen = $data['pes_Dokumen'];
    }

    mysqli_query($con, "UPDATE pesanan SET
            pel_Id='$pel_Id',
            prd_Id='$prd_Id',
            pes_Tanggal='$pes_Tanggal',
            pes_Qty='$pes_Qty',
            pes_Dokumen='$pes_Dokumen'
        WHERE pes_Id='$pes_Id_LAMA'");

    header("Location: inputpesanan.php");
    exit();
}

if (isset($_POST["kirim"])) {
    $search = $_POST["search"];
    $query = mysqli_query($con, "SELECT * FROM pesanan
        WHERE pes_Id LIKE '%$search%'
        OR pel_Id LIKE '%$search%'
        OR prd_Id LIKE '%$search%'");
} else {
    $query = mysqli_query($con, "SELECT * FROM pesanan ORDER BY pes_Id ASC");
}


?>

<body class="sb-nav-fixed">

<?php include "bagiankode/menunav.php"; ?>

<div id="layoutSidenav">

<?php include "bagiankode/menu.php"; ?>

<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">

        <h1 class="mt-4">Pesanan</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Perbarui Data Pesanan</li>
        </ol>

        <form method="POST" enctype="multipart/form-data">

            <div class="row mb-3 mt-2">
                <label class="col-sm-2 col-form-label">ID Pesanan</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control"
                           value="<?= $data['pes_Id']; ?>" readonly>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">ID Pelanggan</label>
                <div class="col-sm-10">
                    <input type="text" name="pel_Id" class="form-control"
                           value="<?= $data['pel_Id']; ?>" required>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">ID Produk</label>
                <div class="col-sm-10">
                    <input type="text" name="prd_Id" class="form-control"
                           value="<?= $data['prd_Id']; ?>" required>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Tanggal</label>
                <div class="col-sm-10">
                    <input type="date" name="pes_Tanggal" class="form-control"
                           value="<?= $data['pes_Tanggal']; ?>" required>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Qty</label>
                <div class="col-sm-10">
                    <input type="number" name="pes_Qty" class="form-control"
                           value="<?= $data['pes_Qty']; ?>" required>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Unggah Dokumen</label>
                <div class="col-sm-10">
                    <input type="file" name="pes_Dokumen" class="form-control"
                           accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.gif">
                    <small>File saat ini: <?= $data['pes_Dokumen']; ?></small>
                </div>
            </div>

            <div class="form-group row mb-3">
                <div class="col-2"></div>
                <div class="col-10">
                    <button type="submit" name="Ubah" class="btn btn-success">Ubah</button>
                    <a href="inputpesanan.php" class="btn btn-secondary">Kembali</a>
                </div>
            </div>

        </form>

        <hr class="my-4">

        <h4 class="mb-3">Daftar Pesanan</h4>

        <form method="POST" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari ID Pesanan">
                <button type="submit" name="kirim" class="btn btn-primary">Cari</button>
            </div>
        </form>

        <table class="table table-success table-hover align-middle">
            <thead class="table-success text-center">
                <tr>
                    <th>ID</th>
                    <th>ID Pelanggan</th>
                    <th>ID Produk</th>
                    <th>Tanggal</th>
                    <th>Qty</th>
                    <th>Dokumen</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php while ($r = mysqli_fetch_array($query)) { ?>
                <tr>
                    <td><?= $r['pes_Id']; ?></td>
                    <td><?= $r['pel_Id']; ?></td>
                    <td><?= $r['prd_Id']; ?></td>
                    <td><?= $r['pes_Tanggal']; ?></td>
                    <td><?= $r['pes_Qty']; ?></td>

                    <td class="text-center">
                        <img src="images/<?= $r['pes_Dokumen'] ?: 'No_Image_Available.png'; ?>"
                             width="70"
                             onerror="this.src='images/No_Image_Available.png'">
                    </td>

                    <td class="text-center">
                        <a href="editpesanan.php?edit=1&pes_Id=<?= $r['pes_Id']; ?>"
                           class="btn btn-success btn-sm" title="EDIT">
                           <i class="bi bi-pencil-square"></i>
                        </a>

                        <a href="hapuspesanan.php?hapus=1&pes_Id=<?= $r['pes_Id']; ?>"
                           onclick="return confirm('Hapus data ini?')"
                           class="btn btn-danger btn-sm" title="HAPUS">
                           <i class="bi bi-trash3"></i>
                        </a>
                    </td>

                </tr>
            <?php } ?>
            </tbody>

        </table>

    </div>
</main>

<?php include "bagiankode/footer.php"; ?>

</div>
</div>

<?php include "bagiankode/jsscript.php"; ?>
</body>
</html>
