<?php 
 
session_start();
 
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}
 
?>
<?php
require_once 'create.php';

$resep = getAllResep();
$kategori =getAllKategori();

$cari = isset( $_GET['cari'] ) ? $_GET['cari'] : null;
$kategoriID = isset( $_GET['kategori'] ) ? $_GET['kategori'] : null;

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
                        <li class="active"><a  href="view.php" style="text-decoration: none">Home</a></li>
                        <li class=""><a  href="buat.php" style="text-decoration: none">Buat Resep</a></li>                        
                        <li><a  href="logout.php"style="text-decoration: none"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
                    </ul>
                </nav>
            </div>
            <div id="mobile-menu-wrap"></div>
        </div>
    </header>
    <!-- Header End -->
    
    <!-- Hero Search Section Begin -->
    <div class="hero-search set-bg" data-setbg="img/search-bg.jpg">
        <center>
        <div class="container">
            <div class="filter-table">
                <form action="view.php" class="filter-search" method="GET">
                    <input type="text" placeholder="Cari Resep..." name="cari"> 
                    <select name="kategori" id="category">
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach( $kategori as $category ) : ?>
                        <option value="<?= $category['id'] ?>" <?php if($category['id'] == $kategoriID): echo ' selected'; endif;  ?>><?= $category['nama_kategori'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" value="cari"><i class="fas fa-search"></i></button>
                </form>
            </div>
        </div>        
        </center> 
    </div>
    <!-- Hero Search Section End -->
    <br>
    <center>
        <?php echo "<h3>Selamat Datang, " . $_SESSION['username'] ."!". "</h3>"; ?>
    </center>

    <!-- Recipe Section Begin -->
    <section class="recipe-section spad">
        <div class="container "> 
            <div class="row">

                <?php foreach($resep as $recipe) : ?>
                    <div class="col-lg-4 col-sm-6 " style="width: 18rem;">
                        <div class="recipe-item border-0 rounded-lg shadow">                            
                        <img src="img/<?= $recipe['foto']?>" class="card-img-top">
                            <div class="card-body">
                                <h4 class="card-title"><b><?= $recipe['nama_resep']?></b></h4>
                                <p class="card-text mb-0">Oleh : <?= $recipe['user_name']?></p>
                                <p class="card-text">Kategori : <?= $recipe['nama_kategori']?></p>
                                <p class="card-text"><?= $recipe['deskripsi']?></p> 
                                <center>
                                <div class="recipe-item mb-0  ">
                                    <div class="ri-text mb-0 ">                            
                                        <a href="resep.php?id=<?= $recipe['id'] ?>">
                                            <div class="cat-name sm-6 border-0 rounded-lg">Detail Resep</div>
                                        </a>
                                    </div>                                    
                                </div>  
                                </center>
                                <div class="row g-2 mb-0">
                                    <div class="col-6 mb-0 border-none ">
                                        <div class="p-0 "><a href="update.php?id=<?= $recipe['id']; ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Update Resep</a></div>
                                    </div>
                                    <div class="col-6 mb-0 border-none">
                                        <div class="p-0"><a href="delete.php?id=<?= $recipe['id'];?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda ingin menghapus resep ini?')"><i class="fa-solid fa-trash-can"></i> Delete Resep</a></div>
                                    </div>
                                </div>
                                
                            </div>
                            
                        </div>
                    </div>

                
                <?php endforeach; ?>  

            </div>      
                                                
                

            <div class="row">
                
                
            </div>
        </div>
         
    </section>
    <!-- Recipe Section End -->

    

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
</body>

</html>