<?php
session_start(); 
if (!isset($_SESSION['useremail'])) {
    header("Location: login.php");
    exit;
}
?>

<?php
include ("../frontend/includes/config.php");

if (isset($_POST['Simpan'])) 
{
    if (isset($_POST['npmMHS']) && !empty($_POST['npmMHS'])) {
        $mhs_NPM   = $_POST['npmMHS'];
        $mhs_Nama  = $_POST['namaMHS'];
        $mhs_Alamat = $_POST['alamatMHS'];
        $mhs_DOB   = $_POST['lahirMHS'];
        $MHS_Ket   = $_POST['ketMHS'];

        mysqli_query($con, "INSERT INTO mahasiswa 
            VALUES ('$mhs_NPM', '$mhs_Nama', '$mhs_Alamat', '$mhs_DOB', '$MHS_Ket')");

        header("location: inputmhs.php");
        exit;
    } else {
        echo "<h1>Maaf Anda Salah Input</h1>";
        die("Anda harus mengisi NPM");
    }


mysqli_query($con, "insert into mahasiswa values ('$mhs_NPM', '$mhs_Nama', '$mhs_Alamat', '$mhs_DOB', '$MHS_Ket')");

header("location: inputmhs.php");
}

$query = mysqli_query($con, "select * from mahasiswa");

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
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <title></title>
</head>
<body>




<div class="row">
<div class="col-1"></div>
<div class="col-10">  
    <div class="jumbotron mt-5 mb-3">
        <h1 class="display-5">Daftar Mahasiswa</h1>
    </div> 
    <form method="POST">
        <div class="row mb-3">
            <label for="inputEmail3" class="col-sm-2 col-form-label">NPM Mahasiswa</label>
            <div class="col-sm-10">
            <input type="text" class="form-control" id="npmMHS" name="npmMHS" placeholder="Nomor Pokok Mahasiswa" maxlength="9" required="">
            </div>
        </div>

        <div class="row mb-3">
            <label for="inputEmail3" class="col-sm-2 col-form-label">Nama Mahasiswa</label>
            <div class="col-sm-10">
            <input type="text" class="form-control" id="namaMHS" name="namaMHS" placeholder="Isi Nama Mahasiswa">
            </div>
        </div>

        <div class="row mb-3">
            <label for="inputEmail3" class="col-sm-2 col-form-label">Alamat Mahasiswa</label>
            <div class="col-sm-10">
            <input type="text" class="form-control" id="alamatMHS" name="alamatMHS" placeholder="Isi Alamat Mahasiswa">
            </div>
        </div>

        <div class="row mb-3">
            <label for="inputEmail3" class="col-sm-2 col-form-label">Lahir Mahasiswa</label>
            <div class="col-sm-10">
            <input type="date" class="form-control" id="lahirMHS" name="lahirMHS" placeholder="Isi Tanggal Lahir Mahasiswa">
            </div>
        </div>

        <div class="row mb-3">
            <label for="inputEmail3" class="col-sm-2 col-form-label">Keterangan Mahasiswa</label>
            <div class="col-sm-10">
            <input type="text" class="form-control" id="ketMHS" name="ketMHS" placeholder="Isi Keterangan Mahasiswa">
            </div>
        </div>

        <div class="form-group row mb-4">
            <div class="col-2"></div>
            <div class="col-10">
                <input type="submit" class="btn btn-success" value="Simpan" name="Simpan">
                <input type="reset" class="btn btn-danger" value="Batal" name="Batal">
            </div>
        </div>
        <div class="1"></div>

        <h4>Daftar Mahasiswa</h4>

        <form method="POST" class="mb-3">
            <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Cari NPM atau Nama Mahasiswa">
            <button type="submit" name="kirim" class="btn btn-primary">Cari</button>
            </div>
        </form>
    </form> <br>
</div>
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

