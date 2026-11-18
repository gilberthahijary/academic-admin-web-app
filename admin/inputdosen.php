<?php
session_start(); 
if (!isset($_SESSION['useremail'])) {
    header("Location: login.php");
    exit;
}
?>

<?php
include "bagiankode/head.php";
?>

<?php
include("../frontend/includes/config.php");

if (isset($_POST['Simpan'])) {
    if (empty($_POST['nidnDSN'])) {
        echo "<h1>Maaf anda salah input</h1>";
        die("Anda harus mengisi NIDN");
    }

    $dsn_NIDN = $_POST['nidnDSN'];
    $dsn_NIK = $_POST['nikDSN'];
    $dsn_Nama = $_POST['namaDSN'];
    $dsn_Ket = $_POST['ketDSN'];

    mysqli_query($con, "INSERT INTO dosen VALUES ('$dsn_NIDN', '$dsn_NIK', '$dsn_Nama', '$dsn_Ket')");
    header("location:inputdosen.php");
}
$query = mysqli_query($con, "SELECT * FROM dosen");

if (isset($_POST["kirim"])) {
    $search = $_POST["search"];
    $query = mysqli_query($con, "SELECT * FROM dosen 
        WHERE dosen_NIDN LIKE '%$search%' 
        OR dosen_Nama LIKE '%$search%'");
} else {
    $query = mysqli_query($con, "SELECT * FROM dosen");
}

?>

<!DOCTYPE html>
<html lang="en">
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


<div class="row">
<div class="col-1"></div>
<div class="col-10">
    <div class="jumbotron mt-5 mb-3">
        <h1 class="display-5"> Input Daftar Dosen</h1>
    </div>
        <form method="POST">
        <div class="row mb-3">
            <label for="inputEmail3" class="col-sm-2 col-form-label">NIDN Dosen</label>
            <div class="col-sm-10">
            <input type="text" class="form-control" id="nidnDSN" name="nidnDSN" placeholder="NIDN Dosen" maxlength="9">
            </div>
        </div>

        <div class="row mb-3">
            <label for="inputEmail3" class="col-sm-2 col-form-label">NIK Dosen</label>
            <div class="col-sm-10">
            <input type="text" class="form-control" id="nikDSN" name="nikDSN" placeholder="NIK Dosen" >
            </div>
        </div>

        <div class="row mb-3">
            <label for="inputEmail3" class="col-sm-2 col-form-label">Nama Dosen</label>
            <div class="col-sm-10">
            <input type="text" class="form-control" id="namaDSN" name="namaDSN" placeholder="Nama Dosen" >
            </div>
        </div>

        <div class="row mb-3">
            <label for="inputEmail3" class="col-sm-2 col-form-label">Keterangan Dosen</label>
            <div class="col-sm-10">
            <input type="text" class="form-control" id="ketDSN" name="ketDSN" placeholder="Keterangan Dosen" >
            </div>
        </div>
                
        <div class="form-group row mb-4">
            <div class="col-2"></div>
            <div class="col-10">
                <input type="submit" class="btn btn-success" value="Simpan" name="Simpan">
                <input type="reset" class="btn btn-danger" value="Batal" name="Batal">
            </div>
        </div>
        </form>

<h4>Daftar Dosen</h4>
     <form method="POST" class="mb-3">
        <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Cari NIDN Dosen">
        <button type="submit" name="kirim" class="btn btn-primary">Cari</button>
        </div>
     </form><br>
<div class="1"></div>

  <table class="table table-success table-hover align-middle">
  <thead class="table-success text-center">
    <tr>
      <th>NIDN</th>
      <th>NIK</th>
      <th>Nama Dosen</th>
      <th>Keterangan</th>
      <th>Dokumen</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php while ($row = mysqli_fetch_array($query)) { ?>
      <tr>
        <td><?= $row['dosen_NIDN']; ?></td>
        <td><?= $row['dosen_NIK']; ?></td>
        <td><?= $row['dosen_Nama']; ?></td>
        <td><?= $row['dosen_Ket']; ?></td>
        <td class="text-center">
          <img src="images/<?= isset($row['dosen_FILE']) && $row['dosen_FILE'] !== '' ? $row['dosen_FILE'] : 'No_Image_Available.png'; ?>" width="70" alt="Foto Dosen">
        </td>
        <td class="text-center">
            <a href="editdosen.php?edit=1&dosen_NIDN=<?= $row['dosen_NIDN']; ?>" 
                class="btn btn-success btn-sm" title="EDIT">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-pencil-square" viewBox="0 0 16 16">
                    <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                    <path fill-rule="evenodd"
                        d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                </svg>
            </a>
            <a href="hapusdosen.php?hapus=1&dosen_NIDN=<?= $row['dosen_NIDN']; ?>" 
                class="btn btn-danger btn-sm"
                onclick="return confirm('Hapus data dosen ini?')"
                title="HAPUS">
                <i class="bi bi-trash3"></i>
            </a>
        </td>
      </tr>
    <?php } ?>
  </tbody>
</table>


    </div>
</div>

</body>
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
