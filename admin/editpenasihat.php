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
?>

<body class="sb-nav-fixed">

<?php include "bagiankode/menunav.php"; ?>

<div id="layoutSidenav">

    <?php include "bagiankode/menu.php"; ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4">Penasihat Akademik</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Perbarui Data Penasihat</li>
                </ol>

<?php
include("../frontend/includes/config.php");

if (!isset($_GET['mhs_NPM']) || !isset($_GET['dosen_NIDN'])) {
    echo "<div class='alert alert-danger'>Parameter tidak ditemukan!</div>";
    exit;
}

$mhs_NPM_LAMA = $_GET['mhs_NPM'];
$dosen_NIDN_LAMA = $_GET['dosen_NIDN'];

$q = mysqli_query($con, "SELECT * FROM penasihat WHERE mhs_NPM='$mhs_NPM_LAMA' AND dosen_NIDN='$dosen_NIDN_LAMA'");
$data = mysqli_fetch_array($q);

if (!$data) {
    echo "<div class='alert alert-danger'>Data tidak ditemukan!</div>";
    exit;
}

if (isset($_POST['Ubah'])) {
    $mhs_NPM_BARU     = $_POST['npmMHS'];
    $dosen_NIDN_BARU  = $_POST['nidnDosen'];
    $penasihat_FILE   = $_POST['filePenasihat'];
    $penasihat_KET    = $_POST['ketPenasihat'];

    mysqli_query($con, "UPDATE penasihat SET 
        mhs_NPM='$mhs_NPM_BARU',
        dosen_NIDN='$dosen_NIDN_BARU',
        penasihat_FILE='$penasihat_FILE',
        penasihat_KET='$penasihat_KET'
        WHERE mhs_NPM='$mhs_NPM_LAMA' AND dosen_NIDN='$dosen_NIDN_LAMA'
    ");

    echo header("Location: inputpenasihat.php");;
    exit();
}

if (isset($_POST["kirim"])) {
    $search = $_POST["search"];
    $query = mysqli_query($con, "SELECT * FROM penasihat
        JOIN dosen ON penasahit.dosen_NIDN = dosen.dosen_NIDN
        JOIN mahasiswa ON mahasiswa.mhs_NPM = penasihat.mhs_NPM
        WHERE mahasiswa.mhs_NPM LIKE '%$search%' 
        OR mahasiswa.mhs_Nama LIKE '%$search%'");
} else {
    $query = mysqli_query($con, "SELECT * FROM penasihat
        JOIN dosen ON penasihat.dosen_NIDN = dosen.dosen_NIDN
        JOIN mahasiswa ON mahasiswa.mhs_NPM = penasihat.mhs_NPM
        ORDER BY penasihat.mhs_NPM ASC");
}
?>

<div class="container-fluid px-1">
    <form method="POST">
        <div class="row mb-3 mt-1">
            <label class="col-sm-2 col-form-label">NPM Mahasiswa</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" name="npmMHS"
                       value="<?= $data['mhs_NPM']; ?>" required>
            </div>
        </div>

        <div class="row mb-3">
            <label class="col-sm-2 col-form-label">Dosen NIDN</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" name="nidnDosen"
                       value="<?= $data['dosen_NIDN']; ?>" required>
            </div>
        </div>

        <div class="row mb-3">
            <label class="col-sm-2 col-form-label">File Penasihat</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" name="filePenasihat"
                       value="<?= $data['penasihat_FILE']; ?>">
            </div>
        </div>

        <div class="row mb-3">
            <label class="col-sm-2 col-form-label">Keterangan</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" name="ketPenasihat"
                       value="<?= $data['penasihat_KET']; ?>">
            </div>
        </div>

        <div class="form-group row mb-4">
            <div class="col-2"></div>
            <div class="col-10">
                <input type="submit" class="btn btn-success" value="Ubah" name="Ubah">
                <a href="inputpenasihat.php" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </form>

    <hr class="my-4">

    <h4>Daftar Penasihat Akademik</h4>

    <form method="POST" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Cari NPM atau Nama Mahasiswa">
            <button type="submit" name="kirim" class="btn btn-primary">Cari</button>
        </div>
    </form>

    <table class="table table-success table-hover align-middle">
        <tr>
            <th>NPM</th>
            <th>Nama Mahasiswa</th>
            <th>NIDN</th>
            <th>Nama Dosen</th>
            <th>Dokumen</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>

        <tbody>
        <?php while ($r = mysqli_fetch_array($query)) { ?>
        <tr>
            <td><?= $r['mhs_NPM']; ?></td>
            <td><?= $r['mhs_Nama']; ?></td>
            <td><?= $r['dosen_NIDN']; ?></td>
            <td><?= $r['dosen_Nama']; ?></td>
            <td><img src="images/<?= $r['penasihat_FILE'] ?: 'No_Image_Available.png'; ?>" width="70"></td>
            <td><?= $r['penasihat_KET']; ?></td>
            <td class="text-center">
                <a href="editpenasihat.php?edit=1&mhs_NPM=<?= $r['mhs_NPM']; ?>&dosen_NIDN=<?= $r['dosen_NIDN']; ?>" 
                    class="btn btn-success btn-sm" title="EDIT">

                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-pencil-square" viewBox="0 0 16 16">
                        <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                        <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                    </svg>
                </a>
                <a href="hapuspenasihat.php?hapus=1&mhs_NPM=<?= $r['mhs_NPM']; ?>&dosen_NIDN=<?= $r['dosen_NIDN']; ?>" 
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

            </div>
        </main>

        <?php include "bagiankode/footer.php"; ?>
    </div>
</div>

<?php include "bagiankode/jsscript.php"; ?>

</body>
</html>
