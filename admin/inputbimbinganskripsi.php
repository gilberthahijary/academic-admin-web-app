<?php
session_start();
if (!isset($_SESSION['useremail'])) {
    header("Location: login.php");
    exit;
}

include('../frontend/includes/config.php');

$dosen_NIDN = "";
$mhs_NPM = "";
$tanggal_bimbingan = "";
$isi_bimbingan = "";
$file_dokumen = "";
$edit_mode = false;

if (isset($_POST['Simpan'])) {
    $dosen_NIDN = $_POST['dosenNIDN'];
    $mhs_NPM = $_POST['npmMHS'];
    $tanggal_bimbingan = $_POST['tanggal_bimbingan'];
    $isi_bimbingan = $_POST['isi_bimbingan'];

    $file_dokumen = $_FILES['file_dokumen']['name'];
$tmp = $_FILES['file_dokumen']['tmp_name'];

if (!empty($file_dokumen)) {

    $mime = mime_content_type($tmp);

    if ($mime !== 'application/pdf') {
        echo "<script>alert('File harus berformat PDF!');history.back();</script>";
        exit;
    }

    move_uploaded_file($tmp, "dokumen/$file_dokumen");

} else {
    $file_dokumen = "No_File.pdf";
}


    mysqli_query($con, "INSERT INTO bimbinganskripsi 
        (dosen_NIDN, mhs_NPM, tanggal_bimbingan, isi_bimbingan, file_dokumen) VALUES
        ('$dosen_NIDN', '$mhs_NPM', '$tanggal_bimbingan', '$isi_bimbingan', '$file_dokumen')");

    header("Location: inputbimbinganskripsi.php");
    exit;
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

$datadosen = mysqli_query($con, "SELECT * FROM dosen");
$datapeserta = mysqli_query($con, "SELECT * FROM pesertaskripsi 
                                   JOIN mahasiswa ON mahasiswa.mhs_NPM = pesertaskripsi.mhs_NPM");
?>

<!DOCTYPE html>
<html lang="en">

<?php include "bagiankode/head.php"; ?>

<body class="sb-nav-fixed">

<?php include "bagiankode/menunav.php"; ?>

<div id="layoutSidenav">
<?php include "bagiankode/menu.php"; ?>

<div id="layoutSidenav_content">
<main>
<div class="container-fluid px-4">
<h1 class="mt-4">Dashboard</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Dashboard</li>
</ol>

<div class="container mt-5 mb-5">
<h3 class="mb-4 text-center">
    <?= $edit_mode ? 'Edit Bimbingan Skripsi' : 'Input Bimbingan Skripsi'; ?>
</h3>

<form method="POST" enctype="multipart/form-data">

<div class="row mb-3">
    <label class="col-sm-2 col-form-label">Dosen Pembimbing</label>
    <div class="col-sm-10">
        <select class="form-control" name="dosenNIDN" <?= $edit_mode ? "readonly" : "" ?> required>
            <?php if ($edit_mode): ?>
                <option value="<?= $dosen_NIDN ?>"><?= $dosen_NIDN ?></option>
            <?php else: ?>
                <option value="">Pilih Dosen</option>
                <?php while ($d = mysqli_fetch_array($datadosen)) { ?>
                    <option value="<?= $d['dosen_NIDN'] ?>">
                        <?= $d['dosen_NIDN'].' - '.$d['dosen_Nama'] ?>
                    </option>
                <?php } ?>
            <?php endif; ?>
        </select>
    </div>
</div>

<div class="row mb-3">
    <label class="col-sm-2 col-form-label">Mahasiswa</label>
    <div class="col-sm-10">
        <select class="form-control" name="npmMHS" <?= $edit_mode ? "readonly" : "" ?> required>
            <?php if ($edit_mode): ?>
                <option value="<?= $mhs_NPM ?>"><?= $mhs_NPM ?></option>
            <?php else: ?>
                <option value="">Pilih Mahasiswa</option>
                <?php while ($m = mysqli_fetch_array($datapeserta)) { ?>
                    <option value="<?= $m['mhs_NPM'] ?>">
                        <?= $m['mhs_NPM'].' - '.$m['mhs_Nama'] ?>
                    </option>
                <?php } ?>
            <?php endif; ?>
        </select>
    </div>
</div>

<div class="row mb-3">
    <label class="col-sm-2 col-form-label">Tanggal Bimbingan</label>
    <div class="col-sm-10">
        <input type="date" class="form-control" name="tanggal_bimbingan"
               value="<?= $edit_mode ? $tanggal_bimbingan : '' ?>" required>
    </div>
</div>

<div class="row mb-3">
    <label class="col-sm-2 col-form-label">Isi Bimbingan</label>
    <div class="col-sm-10">
        <textarea class="form-control" name="isi_bimbingan" rows="1" required><?= $edit_mode ? $isi_bimbingan : '' ?></textarea>
    </div>
</div>

<div class="row mb-3">
    <label class="col-sm-2 col-form-label">Dokumen</label>
    <div class="col-sm-10">
        <input type="file" class="form-control" name="file_dokumen" accept="application/pdf">
        <?php if ($edit_mode): ?>
            <small>File lama: <?= $file_dokumen ?></small>
        <?php endif; ?>
    </div>
</div>

<?php if ($edit_mode): ?>
    <input type="hidden" name="nidnLAMA" value="<?= $dosen_NIDN ?>">
    <input type="hidden" name="npmLAMA" value="<?= $mhs_NPM ?>">
    <input type="hidden" name="fileLAMA" value="<?= $file_dokumen ?>">
    <button type="submit" name="Ubah" class="btn btn-success px-4">Ubah</button>
    <a href="inputbimbinganskripsi.php" class="btn btn-danger px-4">Batal</a>
    
<?php else: ?>
    <button type="submit" name="Simpan" class="btn btn-success px-4">Simpan</button>
    <a href="inputbimbinganskripsi.php" class="btn btn-danger px-4">Batal</a>
<?php endif; ?>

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

</div>
</main>

<?php include "bagiankode/footer.php"; ?>

</div>
</div>

<?php include "bagiankode/jsscript.php"; ?>

</body>
</html>
