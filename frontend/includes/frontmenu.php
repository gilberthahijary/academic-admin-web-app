<?php
include 'config.php';

$query = mysqli_query($con, "SELECT * FROM dosen");
$dosen = [];
while ($row = mysqli_fetch_assoc($query) ){
    $dosen[] = $row;
}

$query_mhs = mysqli_query($con, "SELECT * FROM pesertaskripsi"); 
$mahasiswa = [];
while ($row = mysqli_fetch_assoc($query_mhs) ){
    $mahasiswa[] = $row;
}

// Ambil data jadwal ujian skripsi
$query_mhs = mysqli_query($con, "
    SELECT 
        p.*, 
        p.peserta_dokument AS foto_final,
        m.mhs_Nama
    FROM pesertaskripsi p
    LEFT JOIN mahasiswa m ON p.mhs_NPM = m.mhs_NPM
");
$mahasiswa = mysqli_fetch_all($query_mhs, MYSQLI_ASSOC);

$query = mysqli_query($con, "
    SELECT 
        u.mhs_NPM,
        u.foto_ujian,
        m.mhs_Nama AS nama_mhs,
        d.dosen_Nama AS pembimbing,
        u.tanggal_ujian,
        u.waktu_ujian
    FROM ujianskripsi u
    LEFT JOIN mahasiswa m ON u.mhs_NPM = m.mhs_NPM
    LEFT JOIN dosen d ON u.dosen_NIDN = d.dosen_NIDN
    ORDER BY u.tanggal_ujian DESC
");
$jadwal = mysqli_fetch_all($query, MYSQLI_ASSOC);

$galeri = mysqli_query($con, "
    SELECT 
        u.foto_ujian,
        p.peserta_judul,
        m.mhs_Nama
    FROM ujianskripsi u
    LEFT JOIN pesertaskripsi p ON p.mhs_NPM = u.mhs_NPM
    LEFT JOIN mahasiswa m ON m.mhs_NPM = u.mhs_NPM
");

//produk
$query_produk = mysqli_query($con, "SELECT * FROM produk");
$produk = mysqli_fetch_all($query_produk, MYSQLI_ASSOC);

// ==== QUERY PELANGGAN ====
$query_pelanggan = mysqli_query($con, "SELECT * FROM pelanggan");
$pelanggan = mysqli_fetch_all($query_pelanggan, MYSQLI_ASSOC);

//pesanan
$query_pesanan = mysqli_query($con, "
    SELECT 
        ps.pes_Id,
        pl.pel_Nama,
        pr.prd_Nama,
        ps.pes_Tanggal,
        ps.pes_Qty,
        ps.pes_Dokumen
    FROM pesanan ps
    LEFT JOIN pelanggan pl ON pl.pel_Id = ps.pel_Id
    LEFT JOIN produk pr ON pr.prd_Id = ps.prd_Id
    ORDER BY ps.pes_Id ASC
");
$pesanan = mysqli_fetch_all($query_pesanan, MYSQLI_ASSOC);
?>


<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">

   <a class="navbar-brand" href="#">
    <img src="../frontend/images/gilbert.jpg" alt="Logo" style="height:30px; width:30px; border-radius:50%; object-fit:cover;">
  </a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="https://untar.ac.id/" target="_blank">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="https://www.google.com/maps/place/Tarumanagara+University/@-6.1696239,106.7876544,685m/data=!3m1!1e3!4m6!3m5!1s0x2e69f65c8572640d:0xc0a066d78372614e!8m2!3d-6.1691793!4d106.7895017!16s%2Fg%2F1v387bls?entry=ttu&g_ep=EgoyMDI1MTExNy4wIKXMDSoASAFQAw%3D%3D"
          target="_blank">Peta</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Dosen
          </a>
          <ul class="dropdown-menu">
            <?php foreach ($dosen as $d) : ?>
            <li><a class="dropdown-item" href="#"><?= $d['dosen_Nama']; ?></a></li>
            <?php endforeach; ?>
          </ul>
        </li>

          <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Peserta Skripsi
          </a>
          <ul class="dropdown-menu">
            <?php foreach ($mahasiswa as $m) : ?>
            <li><a class="dropdown-item" href="#"><?= $m['mhs_NPM']; ?></a></li>
            <?php endforeach; ?>
            </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Disabled</a>
        </li>
      </ul>
      <form class="d-flex">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>
<!-- penutup navbar -->

 <script>
document.querySelectorAll('.nav-item.dropdown').forEach(function(item) {
    item.addEventListener('mouseover', function() {
        let menu = this.querySelector('.dropdown-menu');
        menu.classList.add('show');
    });

    item.addEventListener('mouseout', function() {
        let menu = this.querySelector('.dropdown-menu');
        menu.classList.remove('show');
    });
});
</script>
