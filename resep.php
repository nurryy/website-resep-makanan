<?php
require_once 'create.php';

$detail = getDetailResep();



?>

<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Yoga Studio Template">
    <meta name="keywords" content="Yoga, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Halaman Utama</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=PT+Sans:400,700&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="css/nice-select.css" type="text/css">
    <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="css/style.css" type="text/css">
</head>

<body>
    
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <!-- Header Section Begin -->
    <header class="header-section-other">
        <div class="container-fluid">
            <div class="logo">
                <a href="view.php"><img src="img/littlelogo.png" alt=""></a>
            </div>
            <div class="nav-menu">
                <nav class="main-menu mobile-menu">
                    <ul>
                        <li><a href="view.php">Home</a></li>
                        <li><a href="buat.php">Buat Resep</a></li>
                    </ul>
                </nav>
            </div>
            <div id="mobile-menu-wrap"></div>
        </div>
    </header>
    <!-- Header End -->
    
    <!-- Hero Search Section Begin -->
    <div class="hero-search set-bg" data-setbg="img/search-bg.jpg">
        
    </div>
    <!-- Hero Search Section End -->
    <section class="single-page-recipe spad">
        <div class="recipe-top">
            <div class="container-fluid">
                <div class="recipe-title">
                    <h2><?= $detail->nama_resep ?></h2>
                    <p class="card-text mb-0">Oleh : <?= $detail->user_name ?></p>
                    <p>Kategori : <?= $detail->nama_kategori ?></p>
                </div>
                
                <center>
                <img class="rounded" src="img/<?= $detail->foto ?>" height="550" width="1000" alt="">
                </center>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <div class="ingredients-item border-0 rounded-lg shadow">
                        <div class="intro-item border-0 rounded-lg">
                            <img src="img/<?= $detail->foto ?>" alt="">
                            <h2><?= $detail->nama_resep ?></h2>
                            <div class="recipe-time">
                                <ul>
                                    <li>Durasi Memasak: <span><?= $detail->durasi ?></span></li>
                                    <li>Porsi Makanan: <span><?= $detail->porsi ?></span></li>
                                </ul>
                            </div>
                        </div>
                        <div class="ingredient-list">
                            <center>
                            <div class="recipe-btn">
                                <a class="border-0 rounded-lg shadow" type="submit" href="cetak.php">Print Recipe</a>
                            </div>
                            </center>
                            <div class="list-item">
                                <h5>Bahan - Bahan Masakan</h5>
                                <div class="salad-list">
                                    <p><?= $detail->bahan_makanan ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="ingredients-item border-0 rounded-lg shadow"> 
                        <div class="ingredient-list">
                            <h3><b>Deskripsi Makanan</b></h3>
                            <p><?= $detail->deskripsi ?></p>
                        </div>                                               
                        <div class="ingredient-list">
                            <h3><b>Langkah - Langkah Memasak</b></h3>
                            <div class="list-item">                                
                                <div class="salad-list">
                                    <p><?= $detail->langkah_memasak ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Footer Section Begin -->
    <footer class="footer-section">
        <div class="container">
            <div class="row">                
                    <div class="fs-left">
                        <div class="logo">
                            <a href="view.php">
                                <img src="img/loogoo.png" alt="">
                            </a>
                        </div>
                        <p>Temukan resep-resep kesukaan mu dan kreasikan resep sesuka mu. Mulai dari resep menu untuk breakfast, menu untuk makan siang, dan juga menu untuk dinner mu. Share resep yang telah kamu buat supaya pengguna lain bisa merasakan enaknya resep makanan yang kamu buat <i class="fa fa-heart-o" aria-hidden="true"></i> </p>
                    </div>                
                
            </div>
            <div class="row">
                <div class="col-lg-12"><center>
                    <div class="copyright-text">
                        <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | Nuri Iman Sari F55120045<i class="fa fa-heart-o" aria-hidden="true"></i> 
                    </div>
                </div></center>
            </div>
        </div>
    </footer>
    <!-- Footer Section End -->


    <!-- Js Plugins -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.slicknav.js"></script>
    <script src="js/jquery.nice-select.min.js"></script>
    <script src="js/mixitup.min.js"></script>
    <script src="js/main.js"></script>
    <script src="https://kit.fontawesome.com/f0843369da.js" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.3.min.js">
        function printArea(area)
        {
        var printPage = document.getElementById(area).innerHTML;
        var oriPage = document.body.innerHTML;
        document.body.innerHTML = printPage;
        window.print();
        document.body.innerHTML = oriPage;
        }
    </script>
</body>

</html>