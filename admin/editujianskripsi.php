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
    echo "<script>alert('Parameter NPM tidak ditemukan!'); document.location='inputujianskripsi.php';</script>";
    exit();
}

$mhs_NPM = mysqli_real_escape_string($con, $_GET['mhs_NPM']);

$q = mysqli_query($con, "SELECT * FROM ujianskripsi WHERE mhs_NPM='$mhs_NPM'");
$data = mysqli_fetch_array($q);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); document.location='inputujianskripsi.php';</script>";
    exit();
}

if (isset($_POST['Ubah'])) {
    $mhs_NPM_new      = mysqli_real_escape_string($con, $_POST['npmMHS']);
    $dosen_NIDN_new   = mysqli_real_escape_string($con, $_POST['dosenNIDN']);
    $tanggal_ujian_new= mysqli_real_escape_string($con, $_POST['tanggalUJIAN']);
    $waktu_ujian_new  = mysqli_real_escape_string($con, $_POST['waktuUJIAN']);

    if (!empty($_FILES['fotoujian']['name'])) {
        $foto_ujian_new = basename($_FILES['fotoujian']['name']);
        $tmp = $_FILES['fotoujian']['tmp_name'];

        if (!is_dir("images")) mkdir("images", 0755, true);
        move_uploaded_file($tmp, "images/$foto_ujian_new");
    } else {
        $foto_ujian_new = $_POST['fileLAMA'];
    }

    mysqli_query($con, "
        UPDATE ujianskripsi SET
            mhs_NPM='$mhs_NPM_new',
            dosen_NIDN='$dosen_NIDN_new',
            tanggal_ujian='$tanggal_ujian_new',
            waktu_ujian='$waktu_ujian_new',
            foto_ujian='$foto_ujian_new'
        WHERE mhs_NPM='$mhs_NPM'
    ");

    header("Location: inputujianskripsi.php");
    exit();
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


?>

<body class="sb-nav-fixed">

<?php include "bagiankode/menunav.php"; ?>

<div id="layoutSidenav">
    <?php include "bagiankode/menu.php"; ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">

                <h1 class="mt-4">Ujian Skripsi</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Perbarui Data Ujian Skripsi</li>
                </ol>

                <form method="POST" enctype="multipart/form-data">

                    <div class="row mb-3 mt-2">
                        <label class="col-sm-2 col-form-label">NPM Mahasiswa</label>
                        <div class="col-sm-10">
                            <input type="text" name="npmMHS" class="form-control"
                                   value="<?= $data['mhs_NPM']; ?>" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Dosen Penguji (NIDN)</label>
                        <div class="col-sm-10">
                            <input type="text" name="dosenNIDN" class="form-control"
                                   value="<?= $data['dosen_NIDN']; ?>" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Tanggal Ujian</label>
                        <div class="col-sm-10">
                            <input type="date" name="tanggalUJIAN" class="form-control"
                                   value="<?= $data['tanggal_ujian']; ?>" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Waktu Ujian</label>
                        <div class="col-sm-10">
                            <input type="time" name="waktuUJIAN" class="form-control"
                                   value="<?= $data['waktu_ujian']; ?>" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Foto Ujian</label>
                        <div class="col-sm-10">
                            <input type="file" name="fotoujian" class="form-control" accept="image/*">
                            <small>File saat ini: <?= $data['foto_ujian']; ?></small>
                        </div>
                    </div>

                    <input type="hidden" name="fileLAMA" value="<?= $data['foto_ujian']; ?>">

                    <div class="form-group row mb-3">
                        <div class="col-2"></div>
                        <div class="col-10">
                            <button type="submit" name="Ubah" class="btn btn-success">Ubah</button>
                            <a href="inputujianskripsi.php" class="btn btn-secondary">Kembali</a>
                        </div>
                    </div>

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
