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

$pel_Id = "";
$pel_Nama = "";
$pel_Telp = "";
$pel_Alamat = "";
$pel_Dokumen = "";
$edit_mode = false;


if (isset($_POST['Simpan'])) {
  $pel_Id = $_POST['pel_Id'];
  $pel_Nama = $_POST['pel_Nama'];
  $pel_Telp = $_POST['pel_Telp'];
  $pel_Alamat = $_POST['pel_Alamat'];

  $pel_Dokumen = $_FILES['pel_Dokumen']['name'];
  $tmp = $_FILES['pel_Dokumen']['tmp_name'];

  if ($pel_Dokumen != "") {
    move_uploaded_file($tmp, "images/$pel_Dokumen");
  } else {
    $pel_Dokumen = "No_Image_Available.png";
  }

  mysqli_query($con, "INSERT INTO pelanggan (
    pel_Id, pel_Nama, pel_Telp, pel_Alamat, pel_Dokumen
) VALUES (
    '$pel_Id', '$pel_Nama', '$pel_Telp', '$pel_Alamat', '$pel_Dokumen'
)");

  header("Location: inputpelanggan.php");
  exit;
}

if (isset($_POST['Ubah'])) {
  $id_lama = $_POST['pelLAMA'];
  $pel_Id = $_POST['pel_Id'];
  $pel_Nama = $_POST['pel_Nama'];
  $pel_Telp = $_POST['pel_Telp'];
  $pel_Alamat = $_POST['pel_Alamat'];

  if (!empty($_FILES['pel_Dokumen']['name'])) {
    $pel_Dokumen = $_FILES['pel_Dokumen']['name'];
    move_uploaded_file($_FILES['pel_Dokumen']['tmp_name'], "images/$pel_Dokumen");
  } else {
    $pel_Dokumen = $_POST['fileLAMA'] ?: "No_Image_Available.png";
  }

  mysqli_query($con, "UPDATE pelanggan SET 
      pel_Id='$pel_Id',
      pel_Nama='$pel_Nama',
      pel_Telp='$pel_Telp',
      pel_Alamat='$pel_Alamat',
      pel_Dokumen='$pel_Dokumen'
      WHERE pel_Id='$id_lama'");

  header("Location: inputpelanggan.php");
  exit;
}


if (isset($_POST["kirim"])) {
  $search = $_POST["search"];
  $query = mysqli_query($con, "SELECT * FROM pelanggan
    WHERE pel_Id LIKE '%$search%' OR pel_Nama LIKE '%$search%'");
} else {
  $query = mysqli_query($con, "SELECT * FROM pelanggan");
}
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


<body>
<div class="container mt-5 mb-5">
  <h3 class="mb-4 text-center">
    <?= $edit_mode ? 'Edit Data Pelanggan' : 'Input Data Pelanggan'; ?>
  </h3>

  <form method="POST" enctype="multipart/form-data">
    <div class="row mb-3">
      <label class="col-sm-2 col-form-label">ID Pelanggan</label>
      <div class="col-sm-10">
        <input type="text" class="form-control" name="pel_Id" value="<?= $pel_Id; ?>" <?= $edit_mode ? 'readonly' : ''; ?> required>
      </div>
    </div>

    <div class="row mb-3">
      <label class="col-sm-2 col-form-label">Nama Pelanggan</label>
      <div class="col-sm-10">
        <input type="text" class="form-control" name="pel_Nama" value="<?= $pel_Nama; ?>" required>
      </div>
    </div>

    <div class="row mb-3">
      <label class="col-sm-2 col-form-label">Telepon</label>
      <div class="col-sm-10">
        <input type="text" class="form-control" name="pel_Telp" value="<?= $pel_Telp; ?>" required>
      </div>
    </div>

    <div class="row mb-3">
      <label class="col-sm-2 col-form-label">Alamat</label>
      <div class="col-sm-10">
        <textarea class="form-control w-100" name="pel_Alamat" rows="1" required><?= $pel_Alamat; ?></textarea>
      </div>
    </div>

    <div class="row mb-3">
      <label class="col-sm-2 col-form-label">Unggah Dokumen</label>
      <div class="col-sm-10">
        <input type="file" class="form-control" name="pel_Dokumen">
        <?php if ($edit_mode): ?>
          <small>File lama: <?= $pel_Dokumen; ?></small>
        <?php endif; ?>
      </div>
    </div>

    <?php if ($edit_mode): ?>
  <input type="hidden" name="pelLAMA" value="<?= $pel_Id; ?>">
  <input type="hidden" name="fileLAMA" value="<?= $pel_Dokumen; ?>">
  <button type="submit" name="Ubah" class="btn btn-success px-4">
      <i ></i> Ubah
  </button>
  <a href="inputpelanggan.php" class="btn btn-danger px-4">
      <i ></i> Batal
  </a>

<?php else: ?>
  <button type="submit" name="Simpan" class="btn btn-success px-4">
    <i ></i> Simpan
  </button>
  <a href="inputpelanggan.php" class="btn btn-danger px-4">
    <i ></i> Batal
  </a>
<?php endif; ?>
</form>


  <hr class="my-5">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Daftar Pelanggan</h4>
  </div>

  <form method="POST" class="mb-3">
    <div class="input-group">
      <input type="text" name="search" class="form-control" placeholder="Cari ID atau Nama Pelanggan">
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
<?php while ($r = mysqli_fetch_array($query)) { 

    $id = htmlspecialchars($r['pel_Id']);
    $nama = htmlspecialchars($r['pel_Nama']);
    $telp = htmlspecialchars($r['pel_Telp']);
    $alamat = htmlspecialchars($r['pel_Alamat']);
    $dok = htmlspecialchars($r['pel_Dokumen']);

    $imgfile = $dok !== '' ? $dok : 'No_Image_Available.png';
?>
  <tr>
    <td><?= $id; ?></td>
    <td><?= $nama; ?></td>
    <td><?= $telp; ?></td>
    <td><?= $alamat; ?></td>
    <td class="text-center">
    <img src="images/<?= $imgfile; ?>" width="70" alt="dokumen"
         onerror="this.src='images/No_Image_Available.png'">
</td>

<td class="text-center">
    <a href="editpelanggan.php?edit=1&pel_Id=<?= $r['pel_Id']; ?>" 
       class="btn btn-success btn-sm" title="EDIT">

        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
            class="bi bi-pencil-square" viewBox="0 0 16 16">
            <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
            <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
        </svg>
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
