<?php
session_start();
if (!isset($_SESSION['useremail'])) {
    header("Location: login.php");
    exit;
}

include('../frontend/includes/config.php');

$pes_Id = "";
$pel_Id = "";
$prd_Id = "";
$pes_Tanggal = "";
$pes_Qty = "";
$pes_Dokumen = "";
$edit_mode = false;

$datapelanggan = mysqli_query($con, "SELECT * FROM pelanggan");
$dataproduk = mysqli_query($con, "SELECT * FROM produk");


if (isset($_POST['Simpan'])) {
    $pel_Id = $_POST['pel_Id'];
    $prd_Id = $_POST['prd_Id'];
    $pes_Tanggal = $_POST['pes_Tanggal'];
    $pes_Qty = $_POST['pes_Qty'];

    $pes_Dokumen = $_FILES['pes_Dokumen']['name'];
    $tmp = $_FILES['pes_Dokumen']['tmp_name'];

    if ($pes_Dokumen != "") {
        move_uploaded_file($tmp, "images/$pes_Dokumen");
    } else {
        $pes_Dokumen = "No_Image_Available.png";
    }

    mysqli_query($con, "INSERT INTO pesanan VALUES(
        NULL,
        '$pel_Id',
        '$prd_Id',
        '$pes_Tanggal',
        '$pes_Qty',
        '$pes_Dokumen'
    )");

    header("Location: inputpesanan.php");
    exit;
}


if (isset($_POST["kirim"])) {
    $search = $_POST["search"];
    $query = mysqli_query($con, "SELECT * FROM pesanan
        LEFT JOIN pelanggan ON pelanggan.pel_Id = pesanan.pel_Id
        LEFT JOIN produk ON produk.prd_Id = pesanan.prd_Id
        WHERE pesanan.pel_Id LIKE '%$search%' 
        OR pelanggan.pel_Nama LIKE '%$search%'
        OR produk.prd_Nama LIKE '%$search%'");
} else {
    $query = mysqli_query($con, "SELECT * FROM pesanan
        LEFT JOIN pelanggan ON pelanggan.pel_Id = pesanan.pel_Id
        LEFT JOIN produk ON produk.prd_Id = pesanan.prd_Id
        ORDER BY pesanan.pes_Id ASC");
}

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
  <?= $edit_mode ? 'Edit Pesanan' : 'Input Pesanan'; ?>
</h3>

<form method="POST" enctype="multipart/form-data">

  <div class="row mb-3">
    <label class="col-sm-2 col-form-label">Pelanggan</label>
    <div class="col-sm-10">
      <select class="form-control" name="pel_Id" required>
          <option value="">Pilih Pelanggan</option>
          <?php while ($p = mysqli_fetch_array($datapelanggan)) { ?>
            <option value="<?= $p['pel_Id']; ?>">
              <?= $p['pel_Id'] . ' - ' . $p['pel_Nama']; ?>
            </option>
          <?php } ?>
      </select>
    </div>
  </div>

  <div class="row mb-3">
    <label class="col-sm-2 col-form-label">Produk</label>
    <div class="col-sm-10">
      <select class="form-control" name="prd_Id" required>
          <option value="">Pilih Produk</option>
          <?php while ($pr = mysqli_fetch_array($dataproduk)) { ?>
            <option value="<?= $pr['prd_Id']; ?>">
              <?= $pr['prd_Id'] . ' - ' . $pr['prd_Nama']; ?>
            </option>
          <?php } ?>
      </select>
    </div>
  </div>

  <div class="row mb-3">
    <label class="col-sm-2 col-form-label">Tanggal Pesanan</label>
    <div class="col-sm-10">
      <input type="date" class="form-control" name="pes_Tanggal" required>
    </div>
  </div>

  <div class="row mb-3">
    <label class="col-sm-2 col-form-label">Jumlah</label>
    <div class="col-sm-10">
      <input type="number" class="form-control" name="pes_Qty" placeholder="Qty Pesanan" required>
    </div>
  </div>

  <div class="row mb-3">
    <label class="col-sm-2 col-form-label">Unggah Dokumen</label>
    <div class="col-sm-10">
      <input type="file" class="form-control" name="pes_Dokumen">
    </div>
  </div>

  <button type="submit" name="Simpan" class="btn btn-success px-4">Simpan</button>
  <a href="inputpesanan.php" class="btn btn-danger px-4">Batal</a>

</form>

<hr class="my-5">

<h4 class="mb-3">Daftar Pesanan</h4>

<form method="POST" class="mb-3">
  <div class="input-group">
    <input type="text" name="search" class="form-control" placeholder="Cari Pelanggan atau Produk">
    <button type="submit" name="kirim" class="btn btn-primary">Cari</button>
  </div>
</form>

<table class="table table-success table-hover align-middle">
  <tr>
    <th>ID</th>
    <th>Pelanggan</th>
    <th>Produk</th>
    <th>Tanggal</th>
    <th>Qty</th>
    <th>Dokumen</th>
    <th>Aksi</th>
  </tr>

  <tbody>
  <?php while ($r = mysqli_fetch_array($query)) { ?>
    <tr>
      <td><?= $r['pes_Id']; ?></td>
      <td><?= $r['pel_Nama']; ?></td>
      <td><?= $r['prd_Nama']; ?></td>
      <td><?= $r['pes_Tanggal']; ?></td>
      <td><?= $r['pes_Qty']; ?></td>

      <td class="text-center">
        <img src="images/<?= $r['pes_Dokumen'] ?: 'No_Image_Available.png'; ?>" width="70">
      </td>

     <td class="text-center">
        <a href="editpesanan.php?pes_Id=<?= $r['pes_Id']; ?>" 
          class="btn btn-success btn-sm" title="EDIT">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                class="bi bi-pencil-square" viewBox="0 0 16 16">
                <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                <path fill-rule="evenodd"
                    d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
            </svg>
        </a>
        <a href="hapuspesanan.php?pes_Id=<?= $r['pes_Id']; ?>" 
          class="btn btn-danger btn-sm" title="HAPUS"
          onclick="return confirm('Hapus data ini?')">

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
