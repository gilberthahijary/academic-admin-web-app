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

if (!isset($_GET['dosen_NIDN'])) {
    echo "<script>alert('Parameter NIDN tidak ditemukan!'); document.location='inputdosen.php';</script>";
    exit();
}

$dosen_NIDN_LAMA = $_GET['dosen_NIDN'];

$q = mysqli_query($con, "SELECT * FROM dosen WHERE dosen_NIDN='$dosen_NIDN_LAMA'");
$data = mysqli_fetch_array($q);


if (isset($_POST['Ubah'])) {
    $dosen_NIDN_BARU = $_POST['nidnDSN'];
    $dosen_NIK       = $_POST['nikDSN'];
    $dosen_Nama      = $_POST['namaDSN'];
    $dosen_Ket       = $_POST['ketDSN'];

    mysqli_query($con, "UPDATE dosen SET 
            dosen_NIDN='$dosen_NIDN_BARU',
            dosen_NIK='$dosen_NIK',
            dosen_Nama='$dosen_Nama',
            dosen_Ket='$dosen_Ket'
        WHERE dosen_NIDN='$dosen_NIDN_LAMA'");

    header("Location: inputdosen.php");
    exit();
}

if (isset($_POST["kirim"])) {
    $search = $_POST["search"];
    $query = mysqli_query($con, "SELECT * FROM dosen 
        WHERE dosen_NIDN LIKE '%$search%' 
        OR dosen_Nama LIKE '%$search%'");
} else {
    $query = mysqli_query($con, "SELECT * FROM dosen");
}
?>

<body class="sb-nav-fixed">

<?php include "bagiankode/menunav.php"; ?>

<div id="layoutSidenav">
    <?php include "bagiankode/menu.php"; ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">

                <h1 class="mt-4">Dosen</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Perbarui Data Dosen</li>
                </ol>

                <form method="POST">

                    <div class="row mb-3 mt-2">
                        <label class="col-sm-2 col-form-label">NIDN Dosen</label>
                        <div class="col-sm-10">
                            <input type="text" name="nidnDSN" class="form-control"
                                   value="<?= $data['dosen_NIDN']; ?>" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">NIK Dosen</label>
                        <div class="col-sm-10">
                            <input type="text" name="nikDSN" class="form-control"
                                   value="<?= $data['dosen_NIK']; ?>">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Nama Dosen</label>
                        <div class="col-sm-10">
                            <input type="text" name="namaDSN" class="form-control"
                                   value="<?= $data['dosen_Nama']; ?>">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Keterangan</label>
                        <div class="col-sm-10">
                            <input type="text" name="ketDSN" class="form-control"
                                   value="<?= $data['dosen_Ket']; ?>">
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <div class="col-2"></div>
                        <div class="col-10">
                            <button type="submit" name="Ubah" class="btn btn-success">Ubah</button>
                            <a href="inputdosen.php" class="btn btn-secondary">Kembali</a>
                        </div>
                    </div>

                </form>

                <hr class="my-4">

                <h4>Daftar Dosen</h4>

                <form method="POST" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Cari NIDN / Nama Dosen">
                        <button type="submit" name="kirim" class="btn btn-primary">Cari</button>
                    </div>
                </form>

                <table class="table table-success table-hover align-middle">
                    <thead class="table-success text-center">
                        <tr>
                            <th>NIDN</th>
                            <th>NIK</th>
                            <th>Nama Dosen</th>
                            <th>Keterangan</th>
                            <th>Dokumen</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_array($query)) { ?>
                            <tr>
                                <td><?= $row['dosen_NIDN']; ?></td>
                                <td><?= $row['dosen_NIK']; ?></td>
                                <td><?= $row['dosen_Nama']; ?></td>
                                <td><?= $row['dosen_Ket']; ?></td>
                                <td class="text-center">
                                    <img src="images/<?= !empty($row['dosen_FILE']) ? $row['dosen_FILE'] : 'No_Image_Available.png'; ?>"
                                         width="70" alt="Foto Dosen">
                                </td>
                                <td class="text-center">
                                    <a href="editdosen.php?edit=1&dosen_NIDN=<?= $row['dosen_NIDN']; ?>" 
                                       class="btn btn-success btn-sm">Edit</a>
                                    <a href="hapusdosen.php?hapus=1&dosen_NIDN=<?= $row['dosen_NIDN']; ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Hapus data dosen ini?')">Hapus</a>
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
