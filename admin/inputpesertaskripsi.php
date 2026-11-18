<?php
session_start(); 
if (!isset($_SESSION['useremail'])) {
    header("Location: login.php");
    exit;
}
?>

<?php
include('../frontend/includes/config.php');

$mhs_NPM = "";
$peserta_SEMT = "";
$peserta_THAKD = "";
$peserta_TGLDAFTAR = "";
$peserta_judul = "";
$peserta_penjelasan = "";
$peserta_dokument = "";
$edit_mode = false;


if (isset($_POST['Simpan'])) {
  $mhs_NPM = $_POST['npmMHS'];
  $peserta_SEMT = $_POST['pesertaSEMT'];
  $peserta_THAKD = $_POST['pesertaTHAKD'];
  $peserta_TGLDAFTAR = $_POST['pesertaTGL'];
  $peserta_judul = $_POST['pesertaJudul'];
  $peserta_penjelasan = $_POST['pesertaPenjelasan'];

  $peserta_dokument = $_FILES['pesertaFILE']['name'];
  $tmp = $_FILES['pesertaFILE']['tmp_name'];

  if ($peserta_dokument != "") {
    move_uploaded_file($tmp, "images/$peserta_dokument");
  } else {
    $peserta_dokument = "No_Image_Available.png";
  }

  mysqli_query($con, "INSERT INTO pesertaskripsi VALUES(
    '$mhs_NPM', 
    '$peserta_SEMT', 
    '$peserta_THAKD', 
    '$peserta_TGLDAFTAR',
    '$peserta_judul',
    '$peserta_penjelasan',
    '$peserta_dokument')");

  header("Location: inputpesertaskripsi.php");
  exit;
}


if (isset($_POST["kirim"])) {
  $search = $_POST["search"];
  $query = mysqli_query($con, "SELECT * FROM pesertaskripsi 
    JOIN mahasiswa ON mahasiswa.mhs_NPM = pesertaskripsi.mhs_NPM
    WHERE pesertaskripsi.mhs_NPM LIKE '%$search%' 
    OR mahasiswa.mhs_Nama LIKE '%$search%'");
} else {
  $query = mysqli_query($con, "SELECT * FROM pesertaskripsi
    JOIN mahasiswa ON mahasiswa.mhs_NPM = pesertaskripsi.mhs_NPM
    ORDER BY pesertaskripsi.mhs_NPM ASC");
}

$datamhs = mysqli_query($con, "SELECT * FROM mahasiswa");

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

<h3 class="mb-4 text-center">
  <?= $edit_mode ? 'Edit Peserta Skripsi' : 'Input Peserta Skripsi'; ?>
</h3>

<form method="POST" enctype="multipart/form-data">

  <div class="row mb-3">
    <label class="col-sm-2 col-form-label">NPM Mahasiswa</label>
    <div class="col-sm-10">
      <select class="form-control" name="npmMHS" <?= $edit_mode ? 'readonly' : ''; ?> required>
        <?php if ($edit_mode): ?>
          <option value="<?= $mhs_NPM; ?>"><?= $mhs_NPM; ?></option>
        <?php else: ?>
          <option value="">Pilih Mahasiswa</option>
          <?php while ($m = mysqli_fetch_array($datamhs)) { ?>
            <option value="<?= $m['mhs_NPM']; ?>"><?= $m['mhs_NPM'].' - '.$m['mhs_Nama']; ?></option>
          <?php } ?>
        <?php endif; ?>
      </select>
    </div>
  </div>

  <div class="row mb-3">
    <label class="col-sm-2 col-form-label">Semester</label>
    <div class="col-sm-10">
      <select class="form-control" name="pesertaSEMT" required>
          <option value="">Pilih Semester</option>
          <option value="Ganjil" <?= ($edit_mode && $peserta_SEMT == "Ganjil") ? "selected" : ""; ?>>Ganjil</option>
          <option value="Genap" <?= ($edit_mode && $peserta_SEMT == "Genap") ? "selected" : ""; ?>>Genap</option>
      </select>

    </div>
  </div>

  <div class="row mb-3">
    <label class="col-sm-2 col-form-label">Tahun Akademik</label>
    <div class="col-sm-10">
     <select class="form-control" name="pesertaTHAKD" required>
        <option value="">Pilih Tahun Akademik</option>
        <option value="2024-2025" <?= ($edit_mode && $peserta_THAKD == "2024-2025") ? "selected" : ""; ?>>2024-2025</option>
        <option value="2025-2026" <?= ($edit_mode && $peserta_THAKD == "2025-2026") ? "selected" : ""; ?>>2025-2026</option>
        <option value="2026-2027" <?= ($edit_mode && $peserta_THAKD == "2026-2027") ? "selected" : ""; ?>>2026-2027</option>
    </select>
    </div>
  </div>

  <div class="row mb-3">
    <label class="col-sm-2 col-form-label">Tanggal Daftar</label>
    <div class="col-sm-10">
      <input type="date" class="form-control" name="pesertaTGL"
             value="<?= $edit_mode ? $peserta_TGLDAFTAR : ''; ?>" required>
    </div>
  </div>

  <div class="row mb-3">
    <label class="col-sm-2 col-form-label">Judul Skripsi</label>
    <div class="col-sm-10">
      <input type="text" class="form-control" name="pesertaJudul"
             value="<?= $edit_mode ? $peserta_judul : 'Masukkan Judul Skripsi'; ?>" required>
    </div>
  </div>

  <div class="row mb-3">
    <label class="col-sm-2 col-form-label">Penjelasan</label>
    <div class="col-sm-10">
      <textarea class="form-control" name="pesertaPenjelasan" rows="1"><?= $edit_mode ? $peserta_penjelasan : 'Masukkan Penjelasan'; ?></textarea>
    </div>
  </div>

  <div class="row mb-3">
    <label class="col-sm-2 col-form-label">Unggah Dokumen</label>
    <div class="col-sm-10">
      <input type="file" class="form-control" name="pesertaFILE">
      <?php if ($edit_mode): ?>
        <small>File lama: <?= $peserta_dokument; ?></small>
      <?php endif; ?>
    </div>
  </div>


  <?php if ($edit_mode): ?>
    <input type="hidden" name="npmLAMA" value="<?= $mhs_NPM; ?>">
    <input type="hidden" name="fileLAMA" value="<?= $peserta_dokument; ?>">

    <button type="submit" name="Ubah" class="btn btn-success">Ubah</button>
    <a href="inputpesertaskripsi.php" class="btn btn-secondary">Batal</a>

  <?php else: ?>
    <button type="submit" name="Simpan" class="btn btn-success px-4">Simpan</button>
    <a href="inputpesertaskripsi.php" class="btn btn-danger px-4">Batal</a>
  <?php endif; ?>

</form>

<hr class="my-5">

<h4 class="mb-3">Daftar Peserta Skripsi</h4>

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
    <th>Semester</th>
    <th>Tahun Akademik</th>
    <th>Tanggal Daftar</th>
    <th>Judul</th>
    <th>Penjelasan</th>
    <th>Dokumen</th>
    <th>Aksi</th>
  </tr>

  <tbody>
  <?php while ($r = mysqli_fetch_array($query)) { ?>
    <tr>
      <td><?= $r['mhs_NPM']; ?></td>
      <td><?= $r['mhs_Nama']; ?></td>
      <td><?= $r['peserta_SEMT']; ?></td>
      <td><?= $r['peserta_THAKD']; ?></td>
      <td><?= $r['peserta_TGLDAFTAR']; ?></td>
      <td><?= $r['peserta_judul']; ?></td>
      <td><?= $r['peserta_penjelasan']; ?></td>

      <td class="text-center">
        <img src="images/<?= $r['peserta_dokument'] ?: 'No_Image_Available.png'; ?>" width="70">
      </td>


     <td class="text-center">
        <a href="editpesertaskripsi.php?edit=1&mhs_NPM=<?= $r['mhs_NPM']; ?>" 
            class="btn btn-success btn-sm" title="EDIT">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                class="bi bi-pencil-square" viewBox="0 0 16 16">
                <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                <path fill-rule="evenodd"
                    d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 
                      0v6a.5.5 0 0 1-.5.5h-11a.5.5 
                      0 0 1-.5-.5v-11a.5.5 
                      0 0 1 .5-.5H9a.5.5 0 0 0 
                      0-1H2.5A1.5 1.5 0 0 0 1 
                      2.5z"/>
            </svg>
        </a>

        <a href="hapuspesertaskripsi.php?hapus=1&mhs_NPM=<?= $r['mhs_NPM']; ?>" 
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
