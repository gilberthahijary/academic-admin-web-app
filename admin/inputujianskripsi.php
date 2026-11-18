<?php
session_start();
var_dump($_SESSION); 
if (!isset($_SESSION['useremail'])) {
    header("Location: login.php");
    exit;
}
?>

<?php
include('../frontend/includes/config.php');

$mhs_NPM = "";
$dosen_NIDN = "";
$tanggal_ujian = "";
$waktu_ujian = "";
$foto_ujian = "";
$edit_mode = false;


if (isset($_POST['Simpan'])) {
  $mhs_NPM = $_POST['npmMHS'];
  $dosen_NIDN = $_POST['dosenNIDN'];
  $tanggal_ujian = $_POST['tanggalUJIAN'];
  $waktu_ujian = $_POST['waktuUJIAN'];

  $foto_ujian = $_FILES['fotoujian']['name'];
  $tmp = $_FILES['fotoujian']['tmp_name'];

  if ($foto_ujian != "") {
    move_uploaded_file($tmp, "images/$foto_ujian");
  } else {
    $foto_ujian = "No_Image_Available.png";
  }

  mysqli_query($con, "INSERT INTO ujianskripsi (
    mhs_NPM, dosen_NIDN, tanggal_ujian, waktu_ujian, foto_ujian
) VALUES (
    '$mhs_NPM', '$dosen_NIDN', '$tanggal_ujian', '$waktu_ujian', '$foto_ujian'
)");

  header("Location: inputujianskripsi.php");
  exit;
}


if (isset($_POST["kirim"])) {
  $search = $_POST["search"];
  $query = mysqli_query($con, "SELECT * FROM ujianskripsi
    JOIN mahasiswa ON mahasiswa.mhs_NPM = ujianskripsi.mhs_NPM
    WHERE mahasiswa.mhs_NPM LIKE '%$search%' OR mahasiswa.mhs_Nama LIKE '%$search%'");
} else {
  $query = mysqli_query($con, "SELECT * FROM ujianskripsi
    LEFT JOIN mahasiswa ON mahasiswa.mhs_NPM = ujianskripsi.mhs_NPM");
}

$datamhs = mysqli_query($con, "SELECT * FROM mahasiswa");
$datadosen = mysqli_query($con, "SELECT * FROM dosen");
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

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Ujian Skripsi</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css">
</head>

<body>

<div class="container mt-5 mb-5">
  <h3 class="mb-4 text-center">
    <?= $edit_mode ? 'Edit Data Ujian Skripsi' : 'Input Ujian Skripsi'; ?>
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
      <label class="col-sm-2 col-form-label">Dosen Penguji</label>
      <div class="col-sm-10">
        <select class="form-control" name="dosenNIDN" required>
          <?php if ($edit_mode): ?>
            <option value="<?= $dosen_NIDN; ?>"><?= $dosen_NIDN; ?></option>
          <?php else: ?>
            <option value="">Pilih Dosen</option>
            <?php while ($d = mysqli_fetch_array($datadosen)) { ?>
              <option value="<?= $d['dosen_NIDN']; ?>"><?= $d['dosen_NIDN'].' - '.$d['dosen_Nama']; ?></option>
            <?php } ?>
          <?php endif; ?>
        </select>
      </div>
    </div>

    
    <div class="row mb-3">
      <label class="col-sm-2 col-form-label">Tanggal Ujian</label>
      <div class="col-sm-10">
        <input type="date" class="form-control" name="tanggalUJIAN" value="<?= $edit_mode ? $tanggal_ujian : ''; ?>" required>
      </div>
    </div>


    <div class="row mb-3">
      <label class="col-sm-2 col-form-label">Waktu Ujian</label>
      <div class="col-sm-10">
        <input type="time" class="form-control" name="waktuUJIAN" value="<?= $edit_mode ? $waktu_ujian : ''; ?>" required>
      </div>
    </div>

    
  <div class="row mb-3">
      <label class="col-sm-2 col-form-label">Foto Ujian</label>
      <div class="col-sm-10">
          <input type="file" class="form-control" name="fotoujian" accept="image/jpeg">
          <?php if ($edit_mode): ?>
              <small>File lama: <?= $foto_ujian ?></small>
          <?php endif; ?>
      </div>
  </div>


    
    <?php if ($edit_mode): ?>
      <input type="hidden" name="npmLAMA" value="<?= $mhs_NPM; ?>">
      <input type="hidden" name="fileLAMA" value="<?= $foto_ujian; ?>">
      <button type="submit" name="Ubah" class="btn btn-success px-4">Ubah</button>
      <a href="inputujianskripsi.php" class="btn btn-danger px-4">Batal</a>
    <?php else: ?>
      <button type="submit" name="Simpan" class="btn btn-success px-4">Simpan</button>
      <a href="inputujianskripsi.php" class="btn btn-danger px-4">Batal</a>
    <?php endif; ?>
  </form>

  
  <hr class="my-5">
  <h4 class="mb-3">Daftar Ujian Skripsi</h4>
  <form method="POST" class="mb-3">
    <div class="input-group">
      <input type="text" name="search" class="form-control" placeholder="Cari NPM atau Nama Mahasiswa">
      <button type="submit" name="kirim" class="btn btn-primary">Cari</button>
    </div>
  </form>


  <table class="table table-success table-hover align-middle">
    <thead class="table-success text-center">
      <tr>
        <th>NPM</th>
        <th>Nama Mahasiswa</th>
        <th>Dosen Penguji</th>
        <th>Tanggal</th>
        <th>Waktu</th>
        <th>Foto</th>
        <th>Aksi</th>
      </tr>
    </thead>

    <tbody>
<?php 
while ($r = mysqli_fetch_array($query)) {

    $npm   = htmlspecialchars($r['mhs_NPM']);
    $nama  = htmlspecialchars($r['mhs_Nama']);
    $dosen = htmlspecialchars($r['dosen_NIDN']);
    $tgl   = htmlspecialchars($r['tanggal_ujian']);
    $wkt   = htmlspecialchars($r['waktu_ujian']);

    $foto  = htmlspecialchars($r['foto_ujian'] ?: 'No_Image_Available.png');
?>
  <tr>
    <td><?= $npm; ?></td>
    <td><?= $nama; ?></td>
    <td><?= $dosen; ?></td>
    <td><?= $tgl; ?></td>
    <td><?= $wkt; ?></td>

    <td class="text-center">
      <a href="images/<?= $foto ?>" target="_blank">
          <img src="images/<?= $foto ?>" width="70" style="cursor: zoom-in;" 
              onerror="this.src='images/No_Image_Available.png'">
      </a>
    </td>

    <td class="text-center">
      <a href="editujianskripsi.php?edit=1&mhs_NPM=<?= $r['mhs_NPM']; ?>" 
          class="btn btn-success btn-sm" title="EDIT">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
              class="bi bi-pencil-square" viewBox="0 0 16 16">
              <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
              <path fill-rule="evenodd"
                  d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
          </svg>
      </a>

      <a href="hapusujianskripsi.php?hapus=1&mhs_NPM=<?= $r['mhs_NPM']; ?>" 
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
