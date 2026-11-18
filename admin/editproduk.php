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

include('../frontend/includes/config.php');

if (!isset($_GET['prd_Id'])) {
    echo "<script>alert('Parameter ID Produk tidak ditemukan!'); document.location='inputproduk.php';</script>";
    exit();
}

$prd_Id = $_GET['prd_Id'];

$q = mysqli_query($con, "SELECT * FROM produk WHERE prd_Id='$prd_Id'");
$data = mysqli_fetch_array($q);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); document.location='inputproduk.php';</script>";
    exit();
}

if (isset($_POST['Ubah'])) {

    $prd_Nama   = $_POST['prd_Nama'];
    $prd_Bahan  = $_POST['prd_Bahan'];
    $prd_Ukuran = $_POST['prd_Ukuran'];

    if (!empty($_FILES['prd_Dokumen']['name'])) {
        $prd_Dokumen = $_FILES['prd_Dokumen']['name'];
        move_uploaded_file($_FILES['prd_Dokumen']['tmp_name'], "images/" . $prd_Dokumen);
    } else {
        $prd_Dokumen = $data['prd_Dokumen'];
    }

    mysqli_query($con, "UPDATE produk SET 
        prd_Nama='$prd_Nama',
        prd_Bahan='$prd_Bahan',
        prd_Ukuran='$prd_Ukuran',
        prd_Dokumen='$prd_Dokumen'
        WHERE prd_Id='$prd_Id'");

    header("Location: inputproduk.php");
    exit();
}

$query = mysqli_query($con, "SELECT * FROM produk");

if (isset($_POST["kirim"])) {

    $search = $_POST["search"];
    $query = mysqli_query($con, "SELECT * FROM produk 
        WHERE prd_Nama LIKE '%$search%'
        OR prd_Bahan LIKE '%$search%' ");
}
?>

<body class="sb-nav-fixed">

<?php include "bagiankode/menunav.php"; ?>

<div id="layoutSidenav">
    <?php include "bagiankode/menu.php"; ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">

                <h1 class="mt-4">Produk</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Perbarui Data Produk</li>
                </ol>

                <form method="POST" enctype="multipart/form-data">

                    <div class="row mb-3 mt-2">
                        <label class="col-sm-2 col-form-label">ID Produk</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control"
                                   value="<?= $data['prd_Id']; ?>" readonly>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Nama Produk</label>
                        <div class="col-sm-10">
                            <input type="text" name="prd_Nama" class="form-control"
                                   value="<?= $data['prd_Nama']; ?>" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Bahan</label>
                        <div class="col-sm-10">
                            <input type="text" name="prd_Bahan" class="form-control"
                                   value="<?= $data['prd_Bahan']; ?>" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Ukuran</label>
                        <div class="col-sm-10">
                            <input type="text" name="prd_Ukuran" class="form-control"
                                   value="<?= $data['prd_Ukuran']; ?>" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Dokumen</label>
                        <div class="col-sm-10">
                            <input type="file" class="form-control" name="prd_Dokumen" accept="image/*">
                            <small>File saat ini: <?= $data['prd_Dokumen']; ?></small>
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <div class="col-2"></div>
                        <div class="col-10">
                            <button type="submit" name="Ubah" class="btn btn-success">Ubah</button>
                            <a href="inputproduk.php" class="btn btn-secondary">Kembali</a>
                        </div>
                    </div>

                </form>

                <hr class="my-4">

                <h4 class="mb-3">Daftar Produk</h4>

                <form method="POST" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Cari Nama Produk / Bahan">
                        <button type="submit" name="kirim" class="btn btn-primary">Cari</button>
                    </div>
                </form>

                <table class="table table-success table-hover align-middle">
                    <thead class="table-success text-center">
                        <tr>
                            <th>ID</th>
                            <th>Nama Produk</th>
                            <th>Bahan</th>
                            <th>Ukuran</th>
                            <th>Dokumen</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php while ($r = mysqli_fetch_array($query)) { ?>
                        <tr>
                            <td><?= $r['prd_Id']; ?></td>
                            <td><?= $r['prd_Nama']; ?></td>
                            <td><?= $r['prd_Bahan']; ?></td>
                            <td><?= $r['prd_Ukuran']; ?></td>
                            <td class="text-center">
                                <img src="images/<?= $r['prd_Dokumen'] ?: 'No_Image_Available.png'; ?>"
                                     width="70" alt="Foto Produk">
                            </td>
                            <td class="text-center">
                                <a href="editproduk.php?edit=1&prd_Id=<?= $r['prd_Id']; ?>" 
                                   class="btn btn-success btn-sm" title="EDIT">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <a href="hapusproduk.php?hapus=1&prd_Id=<?= $r['prd_Id']; ?>" 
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
