<!DOCTYPE html>
<html lang="en">
<?php
include "bagiankode/head.php";
?>
<?php
    ob_start();
    session_start();
    if(!isset($_SESSION['useremail']))
        header("location:login.php");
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

                <style>
                    #layoutSidenav_content main {
                        background-image: url('images/landscape1.jpg');
                        background-size: cover;      
                        background-repeat: no-repeat;
                        background-position: center; 
                        padding: 40px;               
                        min-height: 94vh;            
                        opacity: 0.95;               
                    }
                </style>

                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Dashboard</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>  
                    </div>
                    <br> <br> <br> 
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Selamat datang di halaman dasboard</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Buka menu pendaftaran untuk memilih pilihan</li>
                        </ol>  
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
