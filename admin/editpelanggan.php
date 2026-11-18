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

if (!isset($_GET['pel_Id'])) {
    echo "<script>alert('Parameter ID tidak ditemukan!'); document.location='inputpelanggan.php';</script>";
    exit();
}

$pel_Id = $_GET['pel_Id'];

$q = mysqli_query($con, "SELECT * FROM pelanggan WHERE pel_Id='$pel_Id'");
$data = mysqli_fetch_array($q);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); document.location='inputpelanggan.php';</script>";
    exit();
}

if (isset($_POST['Ubah'])) {

    $pel_Nama   = $_POST['pel_Nama'];
    $pel_Telp   = $_POST['pel_Telp'];
    $pel_Alamat = $_POST['pel_Alamat'];

    if (!empty($_FILES['pel_Dokumen']['name'])) {
        $file_name = $_FILES['pel_Dokumen']['name'];
        move_uploaded_file($_FILES['pel_Dokumen']['tmp_name'], "images/" . $file_name);
        $pel_Dokumen = $file_name;
    } else {
        $pel_Dokumen = $data['pel_Dokumen'];
    }

    mysqli_query($con, "UPDATE pelanggan SET 
        pel_Nama='$pel_Nama',
        pel_Telp='$pel_Telp',
        pel_Alamat='$pel_Alamat',
        pel_Dokumen='$pel_Dokumen'
        WHERE pel_Id='$pel_Id'");

    header("Location: inputpelanggan.php");
    exit();
}

$query = mysqli_query($con, "SELECT * FROM pelanggan");

if (isset($_POST["kirim"])) {
    $search = $_POST["search"];
    $query = mysqli_query($con, "SELECT * FROM pelanggan 
        WHERE pel_Id LIKE '%$search%' OR pel_Nama LIKE '%$search%'");
}
?>

<body class="sb-nav-fixed">

<?php include "bagiankode/menunav.php"; ?>

<div id="layoutSidenav">
<?php include "bagiankode/menu.php"; ?>

<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">

        <h1 class="mt-4">Pelanggan</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Perbarui Data Pelanggan</li>
        </ol>

        <form method="POST" enctype="multipart/form-data">

            <div class="row mb-3 mt-2">
                <label class="col-sm-2 col-form-label">ID Pelanggan</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control"
                           value="<?= $data['pel_Id']; ?>" readonly>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Nama Pelanggan</label>
                <div class="col-sm-10">
                    <input type="text" name="pel_Nama" class="form-control"
                           value="<?= $data['pel_Nama']; ?>" required>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Telepon</label>
                <div class="col-sm-10">
                    <input type="text" name="pel_Telp" class="form-control"
                           value="<?= $data['pel_Telp']; ?>" required>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Alamat</label>
                <div class="col-sm-10">
                    <input type="text" name="pel_Alamat" class="form-control"
                           value="<?= $data['pel_Alamat']; ?>" required>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Dokumen</label>
                <div class="col-sm-10">
                    <input type="file" class="form-control" name="pel_Dokumen" accept="image/*">
                    <small>File saat ini: <?= $data['pel_Dokumen']; ?></small>
                </div>
            </div>

            <div class="form-group row mb-3">
                <div class="col-2"></div>
                <div class="col-10">
                    <button type="submit" name="Ubah" class="btn btn-success">Ubah</button>
                    <a href="inputpelanggan.php" class="btn btn-secondary">Kembali</a>
                </div>
            </div>

        </form>

        <hr class="my-4">

        <h4 class="mb-3">Daftar Pelanggan</h4>

        <form method="POST" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari nama atau telepon">
                <button type="submit" name="kirim" class="btn btn-primary">Cari</button>
            </div>
        </form>

        <table class="table table-success table-hover align-middle">
            <thead class="table-success text-center">
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Telepon</th>
                    <th>Alamat</th>
                    <th>Dokumen</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php while ($r = mysqli_fetch_array($query)) { ?>
                <tr>
                    <td><?= $r['pel_Id']; ?></td>
                    <td><?= $r['pel_Nama']; ?></td>
                    <td><?= $r['pel_Telp']; ?></td>
                    <td><?= $r['pel_Alamat']; ?></td>

                    <td class="text-center">
                        <img src="images/<?= $r['pel_Dokumen'] ?: 'No_Image_Available.png'; ?>"
                             width="70"
                             onerror="this.src='images/No_Image_Available.png'">
                    </td>

                    <td class="text-center">
                        <a href="editpelanggan.php?edit=1&pel_Id=<?= $r['pel_Id']; ?>"
                           class="btn btn-success btn-sm" title="EDIT">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        <a href="hapuspelanggan.php?hapus=1&pel_Id=<?= $r['pel_Id']; ?>"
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
