<?php
session_start();
var_dump($_SESSION);
if (!isset($_SESSION['useremail'])) {
    header("Location: login.php");
    exit;
}

include('../frontend/includes/config.php');

$prd_Id = "";
$prd_Nama = "";
$prd_Bahan = "";
$prd_Ukuran = "";
$prd_Dokumen = "";
$edit_mode = false;


if (isset($_POST['Simpan'])) {
    $prd_Id = $_POST['prd_Id'];
    $prd_Nama = $_POST['prd_Nama'];
    $prd_Bahan = $_POST['prd_Bahan'];
    $prd_Ukuran = $_POST['prd_Ukuran'];

    $prd_Dokumen = $_FILES['prd_Dokumen']['name'];
    $tmp = $_FILES['prd_Dokumen']['tmp_name'];

    if ($prd_Dokumen != "") {
        move_uploaded_file($tmp, "images/$prd_Dokumen");
    } else {
        $prd_Dokumen = "No_Image_Available.png";
    }

    mysqli_query($con, "INSERT INTO produk (
        prd_Id, prd_Nama, prd_Bahan, prd_Ukuran, prd_Dokumen
    ) VALUES (
        '$prd_Id', '$prd_Nama', '$prd_Bahan', '$prd_Ukuran', '$prd_Dokumen'
    )");

    header("Location: inputproduk.php");
    exit;
}

if (isset($_POST['Ubah'])) {
    $prd_Id_lama = $_POST['prd_Id_lama'];
    $prd_Id = $_POST['prd_Id'];
    $prd_Nama = $_POST['prd_Nama'];
    $prd_Bahan = $_POST['prd_Bahan'];
    $prd_Ukuran = $_POST['prd_Ukuran'];

    if (!empty($_FILES['prd_Dokumen']['name'])) {
        $prd_Dokumen = $_FILES['prd_Dokumen']['name'];
        move_uploaded_file($_FILES['prd_Dokumen']['tmp_name'], "images/$prd_Dokumen");
    } else {
        $prd_Dokumen = $_POST['fileLAMA'] ?: "No_Image_Available.png";
    }

    mysqli_query($con, "UPDATE produk SET 
        prd_Id='$prd_Id',
        prd_Nama='$prd_Nama',
        prd_Bahan='$prd_Bahan',
        prd_Ukuran='$prd_Ukuran',
        prd_Dokumen='$prd_Dokumen'
        WHERE prd_Id='$prd_Id_lama'");

    header("Location: inputproduk.php");
    exit;
}


if (isset($_POST["kirim"])) {
    $search = $_POST["search"];
    $query = mysqli_query($con, "SELECT * FROM produk
        WHERE prd_Id LIKE '%$search%' OR prd_Nama LIKE '%$search%'");
} else {
    $query = mysqli_query($con, "SELECT * FROM produk");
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

                <div class="container mt-5 mb-5">
                    <h3 class="mb-4 text-center">
                        <?= $edit_mode ? 'Edit Data Produk' : 'Input Data Produk'; ?>
                    </h3>
                    <form method="POST" enctype="multipart/form-data">

                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label">ID Produk</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="prd_Id"
                                value="<?= $prd_Id ?>" <?= $edit_mode ? 'readonly' : '' ?> required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label">Nama Produk</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="prd_Nama"
                                value="<?= $prd_Nama ?>" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label">Bahan</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="prd_Bahan"
                                value="<?= $prd_Bahan ?>" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label">Ukuran</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="prd_Ukuran"
                                value="<?= $prd_Ukuran ?>" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label">Dokumen</label>
                            <div class="col-sm-10">
                                <input type="file" class="form-control" name="prd_Dokumen">
                                <?php if ($edit_mode): ?>
                                    <small>File lama: <?= $prd_Dokumen ?></small>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php if ($edit_mode): ?>
                            <input type="hidden" name="prd_Id_lama" value="<?= $prd_Id; ?>">
                            <input type="hidden" name="fileLAMA" value="<?= $prd_Dokumen; ?>">

                            <button type="submit" name="Ubah" class="btn btn-success px-4">Ubah</button>
                            <a href="inputproduk.php" class="btn btn-danger px-4">Batal</a>

                        <?php else: ?>
                            <button type="submit" name="Simpan" class="btn btn-success px-4">Simpan</button>
                            <a href="inputproduk.php" class="btn btn-danger px-4">Batal</a>
                        <?php endif; ?>

                    </form>

                    <hr class="my-5">
                    <h4>Daftar Produk</h4>
                    
                    <form method="POST" class="mb-3">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Cari ID atau Nama Produk">
                            <button type="submit" name="kirim" class="btn btn-primary">Cari</button>
                        </div>
                    </form>

                    <table class="table table-success table-hover align-middle">
                        <thead class="table-success text-center">
                            <tr>
                                <th>ID</th>
                                <th>Nama Produk</th>
                                <th>Bahan</th>
                                <th>Ukuran</th>
                                <th>Dokumen</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                        <?php while ($r = mysqli_fetch_array($query)) { 
                            $id = htmlspecialchars($r['prd_Id']);
                            $nama = htmlspecialchars($r['prd_Nama']);
                            $bahan = htmlspecialchars($r['prd_Bahan']);
                            $uk = htmlspecialchars($r['prd_Ukuran']);
                            $dok = htmlspecialchars($r['prd_Dokumen']);
                            $imgfile = $dok !== '' ? $dok : 'No_Image_Available.png';
                        ?>
                            <tr>
                                <td><?= $id ?></td>
                                <td><?= $nama ?></td>
                                <td><?= $bahan ?></td>
                                <td><?= $uk ?></td>
                                <td class="text-center">
                                    <img src="images/<?= $imgfile ?>" width="70" onerror="this.src='images/No_Image_Available.png'">
                                </td>
                                <td class="text-center">
                                    <a href="editproduk.php?edit=1&prd_Id=<?= $r['prd_Id']; ?>" 
                                    class="btn btn-success btn-sm" title="EDIT">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <a href="hapusproduk.php?hapus=1&prd_Id=<?= $r['prd_Id']; ?>" 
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
