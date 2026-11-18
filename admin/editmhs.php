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

if (!isset($_GET['mhs_NPM'])) {
    echo "<script>alert('Parameter NPM tidak ditemukan!'); document.location='inputmhs.php';</script>";
    exit();
}

$mhs_NPM_LAMA = $_GET['mhs_NPM'];

$q = mysqli_query($con, "SELECT * FROM mahasiswa WHERE mhs_NPM='$mhs_NPM_LAMA'");
$data = mysqli_fetch_array($q);

if (isset($_POST['Ubah'])) {
    $mhs_Nama   = $_POST['namaMHS'];
    $mhs_Alamat = $_POST['alamatMHS'];
    $mhs_DOB    = $_POST['lahirMHS'];
    $mhs_Ket    = $_POST['ketMHS'];

    mysqli_query($con, "UPDATE mahasiswa SET
            mhs_Nama='$mhs_Nama',
            mhs_Alamat='$mhs_Alamat',
            mhs_DOB='$mhs_DOB',
            mhs_Ket='$mhs_Ket'
        WHERE mhs_NPM='$mhs_NPM_LAMA'");

    header("Location: inputmhs.php");
    exit();
}

$query = mysqli_query($con, "SELECT * FROM mahasiswa");

?>

<body class="sb-nav-fixed">

<?php include "bagiankode/menunav.php"; ?>

<div id="layoutSidenav">
    <?php include "bagiankode/menu.php"; ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">

                <h1 class="mt-4">Mahasiswa</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Perbarui Data Mahasiswa</li>
                </ol>

                <form method="POST">

                    <div class="row mb-3 mt-2">
                        <label class="col-sm-2 col-form-label">NPM Mahasiswa</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control"
                                   value="<?= $data['mhs_NPM']; ?>" readonly>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Nama Mahasiswa</label>
                        <div class="col-sm-10">
                            <input type="text" name="namaMHS" class="form-control"
                                   value="<?= $data['mhs_Nama']; ?>">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Alamat Mahasiswa</label>
                        <div class="col-sm-10">
                            <input type="text" name="alamatMHS" class="form-control"
                                   value="<?= $data['mhs_Alamat']; ?>">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Tanggal Lahir</label>
                        <div class="col-sm-10">
                            <input type="date" name="lahirMHS" class="form-control"
                                   value="<?= $data['mhs_DOB']; ?>">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Keterangan</label>
                        <div class="col-sm-10">
                            <input type="text" name="ketMHS" class="form-control"
                                   value="<?= $data['mhs_Ket']; ?>">
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <div class="col-2"></div>
                        <div class="col-10">
                            <button type="submit" name="Ubah" class="btn btn-success">Ubah</button>
                            <a href="inputmhs.php" class="btn btn-secondary">Kembali</a>
                        </div>
                    </div>

                </form>

                <h4>Daftar Mahasiswa</h4>

                    <table class="table table-striped table-success">
                    <tr class="info">
                        <th>NPM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Alamat Mahasiswa</th>
                        <th>Tanggal Lahir</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>

                    <?php while ($row = mysqli_fetch_array($query)) { ?>
                        <tr class="danger">
                        <td><?= $row['mhs_NPM']; ?></td>
                        <td><?= $row['mhs_Nama']; ?></td>
                        <td><?= $row['mhs_Alamat']; ?></td>
                        <td><?= $row['mhs_DOB']; ?></td>
                        <td><?= $row['mhs_Ket']; ?></td>
                         <td class="text-center">
                                <a href="editmhs.php?mhs_NPM=<?= $row['mhs_NPM']; ?>" class="btn btn-success btn-sm" title="EDIT">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                        class="bi bi-pencil-square" viewBox="0 0 16 16">
                                        <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                        <path fill-rule="evenodd"
                                            d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                                    </svg>
                                </a>
                                <a href="hapusmhs.php?mhs_NPM=<?= $row['mhs_NPM']; ?>" class="btn btn-danger btn-sm" title="HAPUS">
                                    <i class="bi bi-trash3"></i>
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                    </table>


            </div>
        </main>

        <?php include "bagiankode/footer.php"; ?>
    </div>
</div>

<?php include "bagiankode/jsscript.php"; ?>

</body>
</html>
