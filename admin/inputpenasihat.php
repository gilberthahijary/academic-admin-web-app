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
$dosen_NIDN = "";
$penasihat_KET = "";
$penasihat_FILE = "";
$edit_mode = false;


if (isset($_POST['Simpan'])) {
  $mhs_NPM = $_POST['npmMHS'];
  $dosen_NIDN = $_POST['nidnDOSEN'];
  $penasihat_KET = $_POST['penasihatKET'];
  $penasihat_FILE = $_FILES['penasihatFILE']['name'];
  $tmp = $_FILES['penasihatFILE']['tmp_name'];

  if ($penasihat_FILE != "") {
    move_uploaded_file($tmp, "images/$penasihat_FILE");
  } else {
    $penasihat_FILE = "No_Image_Available.png";
  }

  mysqli_query($con, "INSERT INTO penasihat VALUES('$mhs_NPM', '$dosen_NIDN', '$penasihat_FILE', '$penasihat_KET')");
  header("Location: inputpenasihat.php");
  exit;
}

if (isset($_POST['Ubah'])) {
  $npm_lama = $_POST['npmLAMA'];
  $nidn_lama = $_POST['nidnLAMA'];
  $mhs_NPM = $_POST['npmMHS'];
  $dosen_NIDN = $_POST['nidnDOSEN'];
  $penasihat_KET = $_POST['penasihatKET'];

  if (!empty($_FILES['penasihatFILE']['name'])) {
    $penasihat_FILE = $_FILES['penasihatFILE']['name'];
    move_uploaded_file($_FILES['penasihatFILE']['tmp_name'], "images/$penasihat_FILE");
  } else {
    $penasihat_FILE = $_POST['fileLAMA'] ?: "No_Image_Available.png";
  }

  mysqli_query($con, "UPDATE penasihat SET 
      mhs_NPM='$mhs_NPM',
      dosen_NIDN='$dosen_NIDN',
      penasihat_FILE='$penasihat_FILE',
      penasihat_KET='$penasihat_KET'
      WHERE mhs_NPM='$npm_lama' AND dosen_NIDN='$nidn_lama'");

  header("Location: inputpenasihat.php");
  exit;
}


if (isset($_POST["kirim"])) {
  $search = $_POST["search"];
  $query = mysqli_query($con, "SELECT * FROM penasihat
    JOIN dosen ON penasihat.dosen_NIDN = dosen.dosen_NIDN
    JOIN mahasiswa ON mahasiswa.mhs_NPM = penasihat.mhs_NPM
    WHERE mahasiswa.mhs_NPM LIKE '%$search%' OR mahasiswa.mhs_Nama LIKE '%$search%'");
} else {
  $query = mysqli_query($con, "SELECT * FROM penasihat
    JOIN dosen ON penasihat.dosen_NIDN = dosen.dosen_NIDN
    JOIN mahasiswa ON mahasiswa.mhs_NPM = penasihat.mhs_NPM
    ORDER BY penasihat.mhs_NPM ASC");
    
}

$datamhs = mysqli_query($con, "SELECT * FROM mahasiswa");
$datadosen = mysqli_query($con, "SELECT * FROM dosen");
?>

<!DOCTYPE html>
<html lang="en">
<?php
include "bagiankode/head.php";
?>

<body class="sb-nav-fixed">
     <?php 
    include "bagiankode/menunav.php";
    ?>
        <div id="layoutSidenav">
            <?php
            include "bagiankode/menu.php";
            ?>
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
  <title>Data Penasihat Akademik</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css">
</head>
<body>



<div class="container mt-5 mb-5">
  <h3 class="mb-4 text-center">
    <?= $edit_mode ? 'Edit Data Penasihat Akademik' : 'Input Penasihat Akademik'; ?>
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
      <label class="col-sm-2 col-form-label">NIDN Dosen</label>
      <div class="col-sm-10">
        <select class="form-control" name="nidnDOSEN" required>
          <?php if ($edit_mode): ?>
            <option value="<?= $dosen_NIDN; ?>"><?= $dosen_NIDN; ?></option>
          <?php else: ?>
            <option value="">Pilih Dosen</option>
          <?php endif; ?>
          <?php while ($d = mysqli_fetch_array($datadosen)) { ?>
            <option value="<?= $d['dosen_NIDN']; ?>"><?= $d['dosen_NIDN'].' - '.$d['dosen_Nama']; ?></option>
          <?php } ?>
        </select>
      </div>
    </div>

    <div class="row mb-3">
      <label class="col-sm-2 col-form-label">Unggah Dokumen</label>
      <div class="col-sm-10">
        <input type="file" class="form-control" name="penasihatFILE">
        <?php if ($edit_mode): ?>
          <small>File lama: <?= $penasihat_FILE; ?></small>
        <?php endif; ?>
      </div>
    </div>

    <div class="row mb-3">
      <label class="col-sm-2 col-form-label">Keterangan</label>
      <div class="col-sm-10">
        <input type="text" class="form-control" name="penasihatKET"
               value="<?= $edit_mode ? $penasihat_KET : ''; ?>">
      </div>
    </div>

    <?php if ($edit_mode): ?>
      <input type="hidden" name="npmLAMA" value="<?= $mhs_NPM; ?>">
      <input type="hidden" name="nidnLAMA" value="<?= $dosen_NIDN; ?>">
      <input type="hidden" name="fileLAMA" value="<?= $penasihat_FILE; ?>">
      <button type="submit" name="Ubah" class="btn btn-success">Ubah</button>
      <a href="inputpenasihat.php" class="btn btn-secondary">Batal</a>

<?php else: ?>
  <button type="submit" name="Simpan" class="btn btn-success px-4">
    <i ></i> Simpan
  </button>
  <a href="inputpesertaskripsi.php" class="btn btn-danger px-4">
    <i ></i> Batal
  </a>
<?php endif; ?>

  </form>

  <hr class="my-5">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Daftar Penasihat Akademik</h4>
  </div>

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
        <td class="text-center">
          <img src="images/<?= $r['penasihat_FILE'] ?: 'No_Image_Available.png'; ?>" width="70">
        </td>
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
                </main>
               <?php 
               include "bagiankode/footer.php";
                ?>
            </div>
        </div>
        <?php 
        include "bagiankode/jsscript.php";
        ?>
    </body>
</html>
