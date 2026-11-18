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

if (!isset($_GET['mhs_NPM']) || !isset($_GET['dosen_NIDN'])) {
    echo "<script>alert('Parameter tidak ditemukan!'); document.location='inputbimbinganskripsi.php';</script>";
    exit();
}

$mhs_NPM     = $_GET['mhs_NPM'];
$dosen_NIDN  = $_GET['dosen_NIDN'];

$q = mysqli_query($con, "SELECT * FROM bimbinganskripsi
    JOIN dosen ON dosen.dosen_NIDN = bimbinganskripsi.dosen_NIDN
    JOIN mahasiswa ON mahasiswa.mhs_NPM = bimbinganskripsi.mhs_NPM
    WHERE bimbinganskripsi.mhs_NPM='$mhs_NPM'
      AND bimbinganskripsi.dosen_NIDN='$dosen_NIDN'");

if (!$q) {
    die("<div class='alert alert-danger'>Query Error: ".mysqli_error($con)."</div>");
}

if (mysqli_num_rows($q) == 0) {
    die("<div class='alert alert-danger'>Data tidak ditemukan!</div>");
}

$data = mysqli_fetch_array($q);

if (isset($_POST['Ubah'])) {

    $tanggal_bimbingan = $_POST['tanggal_bimbingan'];
    $isi_bimbingan     = $_POST['isi_bimbingan'];

    if (!empty($_FILES['file_dokumen']['name'])) {
        $file_dokumen = $_FILES['file_dokumen']['name'];
        move_uploaded_file($_FILES['file_dokumen']['tmp_name'], 'dokumen/'.$file_dokumen);
    } else {
        $file_dokumen = $data['file_dokumen'];
    }

    mysqli_query($con, "UPDATE bimbinganskripsi SET
            tanggal_bimbingan='$tanggal_bimbingan',
            isi_bimbingan='$isi_bimbingan',
            file_dokumen='$file_dokumen'
        WHERE mhs_NPM='$mhs_NPM'
        AND dosen_NIDN='$dosen_NIDN'");

    header("Location: inputbimbinganskripsi.php");
    exit();
}

if (isset($_POST["kirim"])) {
    $search = $_POST["search"];
    $data_join = mysqli_query($con, 
        "SELECT * FROM bimbinganskripsi
         JOIN dosen ON dosen.dosen_NIDN = bimbinganskripsi.dosen_NIDN
         JOIN mahasiswa ON mahasiswa.mhs_NPM = bimbinganskripsi.mhs_NPM
         WHERE mahasiswa.mhs_NPM LIKE '%$search%' 
            OR mahasiswa.mhs_Nama LIKE '%$search%' 
            OR dosen.dosen_Nama LIKE '%$search%' ");
} else {
    $data_join = mysqli_query($con, 
        "SELECT * FROM bimbinganskripsi
         JOIN dosen ON dosen.dosen_NIDN = bimbinganskripsi.dosen_NIDN
         JOIN mahasiswa ON mahasiswa.mhs_NPM = bimbinganskripsi.mhs_NPM");
}


?>

<body class="sb-nav-fixed">

<?php include "bagiankode/menunav.php"; ?>

<div id="layoutSidenav">
    <?php include "bagiankode/menu.php"; ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">

                <h1 class="mt-4">Bimbingan Skripsi</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Perbarui Data Bimbingan Skripsi</li>
                </ol>

                <form method="POST" enctype="multipart/form-data">

                    <div class="row mb-3 mt-2">
                        <label class="col-sm-2 col-form-label">NIDN Dosen</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control"
                                   value="<?= $data['dosen_NIDN'].' - '.$data['dosen_Nama']; ?>" readonly>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">NPM Mahasiswa</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control"
                                   value="<?= $data['mhs_NPM'].' - '.$data['mhs_Nama']; ?>" readonly>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Tanggal Bimbingan</label>
                        <div class="col-sm-10">
                            <input type="date" name="tanggal_bimbingan" class="form-control"
                                   value="<?= $data['tanggal_bimbingan']; ?>" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Isi Bimbingan</label>
                        <div class="col-sm-10">
                            <textarea name="isi_bimbingan" class="form-control" rows="2" required><?= $data['isi_bimbingan']; ?></textarea>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Unggah Dokumen</label>
                        <div class="col-sm-10">
                            <input type="file" name="file_dokumen" class="form-control" accept="application/pdf">
                            <small>File saat ini: <?= $data['file_dokumen']; ?></small>
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <div class="col-2"></div>
                        <div class="col-10">
                            <button type="submit" name="Ubah" class="btn btn-success">Ubah</button>
                            <a href="inputbimbinganskripsi.php" class="btn btn-secondary">Kembali</a>
                        </div>
                    </div>

                </form>

                <hr class="my-5">
                <h4>Daftar Bimbingan Skripsi</h4>

                <form method="POST" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Cari NPM / Nama Mahasiswa / Nama Dosen">
                        <button type="submit" name="kirim" class="btn btn-primary">Cari</button>
                    </div>
                </form>

                
                <table class="table table-success table-hover align-middle">
                <thead class="table-success text-center">
                <tr>
                    <th>Dosen (NIDN)</th>
                    <th>Nama Dosen</th>
                    <th>NPM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Tanggal</th>
                    <th>Isi Bimbingan</th>
                    <th>Dokumen</th>
                    <th>Aksi</th>
                </tr>
                </thead>

                <tbody>

                <?php while ($r = mysqli_fetch_array($data_join)) { 
                    
                    $dok = $r['file_dokumen'] ?: 'No_File.pdf';
                    $dok_safe = htmlspecialchars($dok);

                ?>

                <tr>
                    <td><?= htmlspecialchars($r['dosen_NIDN']) ?></td>
                    <td><?= htmlspecialchars($r['dosen_Nama']) ?></td>
                    <td><?= htmlspecialchars($r['mhs_NPM']) ?></td>
                    <td><?= htmlspecialchars($r['mhs_Nama']) ?></td>
                    <td><?= htmlspecialchars($r['tanggal_bimbingan']) ?></td>
                    <td class="text-start"><?= htmlspecialchars($r['isi_bimbingan']) ?></td>
                    <td class="text-center">
                        <a href="dokumen/<?= $dok_safe ?>" target="_blank">Lihat</a>
                    </td>
                    <td class="text-center">
                        <a href="editbimbinganskripsi.php?edit=1&mhs_NPM=<?= $r['mhs_NPM']; ?>&dosen_NIDN=<?= $r['dosen_NIDN']; ?>" 
                        class="btn btn-success btn-sm" title="EDIT">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-pencil-square" viewBox="0 0 16 16">
                                <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                <path fill-rule="evenodd"
                                    d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                            </svg>
                        </a>
                        <a href="hapusbimbinganskripsi.php?hapus=1&mhs_NPM=<?= $r['mhs_NPM']; ?>&dosen_NIDN=<?= $r['dosen_NIDN']; ?>" 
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
