<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-widht, initial-scale=1">
        <title></title>

        <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
</head>
<body>
<?php include 'includes/frontmenu.php'; ?>

<div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="images/landscape1.jpg" class="d-block w-100" alt="no picture">
      <div class="carousel-caption d-none d-md-block">
        <h5>First slide label</h5>
        <p>Some representative placeholder content for the first slide.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="images/landscape4.jpg" class="d-block w-100" alt="no picture">
      <div class="carousel-caption d-none d-md-block">
        <h5>Second slide label</h5>
        <p>Some representative placeholder content for the second slide.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="images/landscape3.jpg" class="d-block w-100" alt="no picture">
      <div class="carousel-caption d-none d-md-block">
        <h5>Third slide label</h5>
        <p>Some representative placeholder content for the third slide.</p>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<!-- grid -->
<div class="container">
<div class="row atas mt-5">
    <!-- Kiri -->
    <div class="col-sm-8">
        <div class="d-flex">
            <div class="flex-shrink-0">
                <img src="images/landscape7.jpg" width="110" height="85" alt="...">
            </div>
            <div class="flex-grow-1 ms-3" style="margin-left: 10px; text-align: justify;">
                <h2>GILBERT/825240070</h2>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit...</p>
            </div>
        </div>

        <div class="d-flex mt-3">
            <div class="flex-shrink-0">
                <img src="images/landscape6.jpg" width="110" height="85" alt="...">
            </div>
            <div class="flex-grow-1 ms-3" style="margin-left: 10px; text-align: justify;">
                <h2>PROJEK UAS</h2>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit...</p>
            </div>
        </div>

        <br>

       
        <?php foreach ($mahasiswa as $m) : ?>
            <?php
                $foto = !empty($m['foto_final']) ? $m['foto_final'] : 'No_Image_Available.png';
            ?>

            <div class="d-flex mt-3">
                <div class="flex-shrink-0">
                    <img src="../admin/images/<?= $foto; ?>" 
                        width="110" height="85"
                        style="object-fit: cover; border-radius: 5px;"
                        alt="Foto Skripsi">
                </div>

                <div class="flex-grow-1 ms-3" style="margin-left: 10px;">
                    <h2>Mahasiswa (<?= $m['mhs_NPM']; ?>)</h2>
                    <p>
                        <strong>Judul:</strong> <?= $m['peserta_judul']; ?><br>
                        <strong>Penjelasan:</strong> <?= $m['peserta_penjelasan']; ?><br> 
                        <strong>Semester:</strong> <?= $m['peserta_SEMT']; ?><br>
                        <strong>Tahun Akademik:</strong> <?= $m['peserta_THAKD']; ?><br>
                        <strong>Tanggal Daftar:</strong> <?= $m['peserta_TGLDAFTAR']; ?>
                    </p>
                </div>
            </div>
        <?php endforeach; ?>


    </div>

<!-- Kanan: Jadwal Ujian -->
<div class="col-sm-4">
    <h4 class="mb-3">Jadwal Ujian</h4>
    <div class="list-group">
        <?php if (!empty($jadwal)): ?>
            <?php foreach ($jadwal as $j): ?>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong><?= $j['mhs_NPM']; ?></strong><br>
                        <?= $j['nama_mhs']; ?><br>
                        <small class="text-muted">Pembimbing: <?= $j['pembimbing']; ?></small>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-primary"><?= date("d M Y", strtotime($j['tanggal_ujian'])); ?></span><br>
                        <small><?= substr($j['waktu_ujian'], 0, 5); ?> WIB</small>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
        <p class="text-muted">Belum ada jadwal ujian.</p>
        <?php endif; ?>
    </div>
</div>
</div> <!-- penutup class row atas -->
<br><br>

<!-- Bagian Galeri Foto dan Konten Tengah -->
<h1 class="mt-15 mb-15 text-center">Galeri Foto Ujian Skripsi</h1>

<div class="galerifoto row g-4">
    
<?php 
while ($g = mysqli_fetch_assoc($galeri)) {

    $foto = $g['foto_ujian'] ?: 'No_Image_Available.png';
    $judul = $g['peserta_judul'] ?: "Judul tidak tersedia";
    $nama = $g['mhs_Nama'] ?: "Nama tidak ditemukan";
?>
    <figure class="col-lg-4 col-sm-6 col-xs-12">
        <img style="width: 100%; height: auto;" 
             src="images/<?= $foto ?>" 
             class="figure-img img-fluid rounded"
             onerror="this.src='images/No_Image_Available.png'">

        <figcaption class="figure-caption text-center fw-bold">
            <?= htmlspecialchars($nama) ?><br>
            <small><?= htmlspecialchars($judul) ?></small>
        </figcaption>
    </figure>
<?php } ?>

</div>
 <!-- penutup class galeri foto -->

     <!-- tengah-->
    <div class="row tengah mt-5">
        
     <!-- kiri-->
        <div class="col-md-4">
            <?php
            $left_query = mysqli_query($con, "SELECT prd_Id, prd_Nama, prd_Bahan, prd_Ukuran FROM produk ORDER BY prd_Id ASC");
            ?>

            <div class="card" style="border-radius:0; height:350px; overflow:hidden; background-color: #FFF8DE;  border:1px solid #000000ff;">
                <div class="card-header" style="border-radius:0; background:#f8f9fa; background-color: #DDC57A; font-weight:bold; border-bottom:1px solid #000000ff;">
                    Daftar Produk
                </div>

                <div class="card-body p-2" style="height:294px; overflow-y:auto;">

                    <table class="w-100" style="font-size:14px;">
                        <thead>
                            <tr>
                                <th style="padding:6px 4px;">ID</th>
                                <th style="padding:6px 4px;">Nama</th>
                                <th style="padding:6px 4px;">Bahan</th>
                                <th style="padding:6px 4px;">Ukuran</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (mysqli_num_rows($left_query) == 0): ?>
                                <tr><td colspan="4" class="text-center p-2">Tidak ada produk</td></tr>
                            <?php else: ?>
                                <?php while ($p = mysqli_fetch_assoc($left_query)): ?>
                                    <tr>
                                        <td style="padding:6px 4px;"><?= htmlspecialchars($p['prd_Id']) ?></td>
                                        <td style="padding:6px 4px;"><?= htmlspecialchars($p['prd_Nama']) ?></td>
                                        <td style="padding:6px 4px;"><?= htmlspecialchars($p['prd_Bahan']) ?></td>
                                        <td style="padding:6px 4px;"><?= htmlspecialchars($p['prd_Ukuran']) ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </tbody>

                    </table> <br><br>
                    <button type="button" class="btn btn-danger" style="padding:6px 10px; margin-right:15px;">Danger</button>
                    <button type="button" class="btn btn-warning" style="padding:6px 10px; margin-right:15px;">Warning</button>
                    <button type="button" class="btn btn-info" style="padding:6px 10px; margin-right:15px;">Info</button>
                    <button type="button" class="btn btn-success" style="padding:6px 10px; margin-right:15px;">Success</button>

                </div>
            </div>

        </div>

        
        <!-- tengah-->
        <div class="col-md-4">

            <?php
            $pel_query = mysqli_query($con, 
                "SELECT pel_Id, pel_Nama, pel_Telp, pel_Alamat FROM pelanggan ORDER BY pel_Id ASC");
            ?>

            <div class="card" 
                style="border-radius:0; height:350px; overflow:hidden; background-color: #91C4C3; border:1px solid #000000ff;">
                
                <div class="card-header" 
                    style="border-radius:0; background-color: #80A1BA; font-weight:bold; border-bottom:1px solid #010101ff;">
                    Daftar Pelanggan
                </div>

                <div class="card-body p-2" style="height:294px; overflow-y:auto;">

                    <table class="w-100" style="font-size:14px;">
                        <thead>
                            <tr>
                                <th style="padding:6px 4px;">ID</th>
                                <th style="padding:6px 4px;">Nama</th>
                                <th style="padding:6px 4px;">Telepon</th>
                                <th style="padding:6px 4px;">Alamat</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (mysqli_num_rows($pel_query) == 0): ?>
                                <tr><td colspan="4" class="text-center p-2">Tidak ada pelanggan</td></tr>
                            <?php else: ?>
                                <?php while ($pl = mysqli_fetch_assoc($pel_query)): ?>
                                    <tr>
                                        <td style="padding:6px 4px;"><?= htmlspecialchars($pl['pel_Id']) ?></td>
                                        <td style="padding:6px 4px;"><?= htmlspecialchars($pl['pel_Nama']) ?></td>
                                        <td style="padding:6px 4px;"><?= htmlspecialchars($pl['pel_Telp']) ?></td>
                                        <td style="padding:6px 4px;"><?= htmlspecialchars($pl['pel_Alamat']) ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </tbody>

                         <div class="d-grid gap-2">
                            <button class="btn btn-secondary" type="button">======</button>
                            <button class="btn btn-success" type="button">==========</button>
                        </div>
                    </table>

                </div>
            </div>

        </div>


        <!-- kanan-->
        <div class="col-md-4">

        <div class="card" 
            style="border-radius:0; height:350px; overflow:hidden; background-color: #FFBDBD; border:1px solid #000000;">
            <div class="card-header" 
                style="border-radius:0; background-color: #FFA4A4; font-weight:bold; border-bottom:1px solid #000000;">
                Daftar Pesanan
            </div>
            <div class="card-body p-2" style="height:294px; overflow-y:auto;">
                <table class="w-100" style="font-size:14px;">
                    <thead>
                        <tr>
                            <th style="padding:6px 4px;">ID</th>
                            <th style="padding:6px 4px;">Pelanggan</th>
                            <th style="padding:6px 4px;">Produk</th>
                            <th style="padding:6px 4px;">Qty</th>
                            <th style="padding:6px 4px;">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($pesanan) == 0): ?>
                            <tr><td colspan="5" class="text-center p-2">Tidak ada pesanan</td></tr>
                        <?php else: ?>
                            <?php foreach ($pesanan as $ps): ?>
                                <tr>
                                    <td style="padding:6px 4px;"><?= $ps['pes_Id'] ?></td>
                                    <td style="padding:6px 4px;"><?= $ps['pel_Nama'] ?></td>
                                    <td style="padding:6px 4px;"><?= $ps['prd_Nama'] ?></td>
                                    <td style="padding:6px 4px;"><?= $ps['pes_Qty'] ?></td>
                                    <td style="padding:6px 4px;"><?= $ps['pes_Tanggal'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table><br>
                <div class="card-body" style="background: #FCF9EA">
                    <p class="card-text">Some quick example text to build on 
                        the card title and make up the bulk of the card's content. Some quick example text to build on 
                        the card title and make up the bulk of the card's content</p>
                </div>
            </div>
        </div>
    </div>
    </div> <!-- penutup class row tengah -->

    <!-- BAGIAN BAWAH -->
    <div class="row atas mt-5">

        <div class="col-sm-4">
            <div class="card" style="width: 26rem;">
            <img src="images/landscape2.jpg" class="card-img-top" alt="...">
            <div class="card-body">
                <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
            </div>
            </div>
        </div>

        <!-- bawah kanan 2 kotak-->
        <div class="col-sm-8">
            <div class="p-3 mb-2 bg-warning text-dark">
                KOTAK BAWAH SEBELAH KANAN
            </div>
            
            <div class="row">

                <div class="col-sm-8">
                
                <div class="bg-success p-4 rounded shadow">
                    <div class="card" style="width: 100%;">
                        <img src="images/landscape6.jpg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Card title</h5>
                            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                            <a href="#" class="btn btn-primary">Go somewhere</a>
                        </div>
                    </div>
                </div>
            </div>

                <div class="col-sm-4">
                    <div class="card" style="width: 17rem;">
                    <img src="images/gilbert.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">825240070</h5>
                        <p class="card-text">GIlbert Valentino Hahijary</p>
                        <a href="#" class="btn btn-primary">Kelas C</a>
                    </div>
                    </div>
                </div>

            </div>
        </div>
    </div> 
</div> <!--penutup class container -->
<!-- penutup grid system -->

 

</body>
<script type="text/javascript" src="js/bootstrap.bundle.min.js"></script>
</html>