<?php

$id = isset($_GET['id']) ? $_GET['id'] : null;
if($id == null) :
    header('HTTP/1.1 403 Forbidden');die();
endif;

require_once 'create.php';

if(count(cekResep($id)) > 1 or count(cekResep($id)) < 1 ) :
    header('HTTP/1.1 403 Forbidden');die();
endif;

if(isset($_POST['submit'])) :
    if(updateResep($_POST)) :
        //berhasil
        echo "<script>
        alert('Resep Berhasil Di Update');
        location.href = 'view.php';
        </script>";
    else:
        //gagal
        echo "<script>
        alert('Resep Gagal Di Update');
        location.href = 'view.php';
        </script>";
    endif;

endif;


$kategori =getAllKategori();
$update = getDetailResep();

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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" 
    rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" 
    crossorigin="anonymous">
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
                        <li><a style="text-decoration:none" href="view.php">Home</a></li>
                        <li><a style="text-decoration:none" href="buat.php">Buat Resep</a></li>
                        <li><i class="fa-solid fa-user"></i><a style="text-decoration:none" href="profil.php">Profile</a></li>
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
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card border-0 rounded-lg shadow text-left">
                        <div class="card-header text-white" style="background-color: #dc3545;">
                            <h3><center>Update Resep Makanan</center></h3> 
                        </div>
                        <div class="card-body">
                            <form method="post" action="" enctype="multipart/form-data" name="form">
                                <input type="hidden" name="id" value="<?= $update->id ?>">
                                <div class="row gy-3 p-8 ">

                                    <div class="col-sm-12">
                                        <label for="nama_resep" class="form-label"><b>Nama Resep</b></label>
                                        <input  type="text" class="form-control" autocomplete="off" 
                                        placeholder="Masukkan Nama Resep Makanan" name="nama_resep" value="<?= $update->nama_resep ?>">
                                    </div>

                                    <div class="col-sm-12">
                                        <label for="kategori_id" class="form-label"><b>Kategori Resep</b></label>
                                        <select class="form-select" name="kategori_id" id="kategori_id">
                                            <?php foreach($kategori as $category) : ?>
                                            <option value="<?= $category['id'] ?>" <?php if($category['id'] == $update->kategori_id) : echo 'selected'; else: echo ''; endif;  ?> ><?= $category['nama_kategori'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="col-sm-12">
                                        <label for="deskripsi" class="form-label"><b>Deskripsi Resep</b></label>
                                        <textarea type="text" class="form-control" autocomplete="off" name="deskripsi" id="deskripsi"><?= $update->deskripsi ?></textarea>
                                    </div>

                                    <div class="col-sm-12">
                                        <label for="durasi" class="form-label"><b>Durasi</b></label>
                                        <input type="text" class="form-control" autocomplete="off" 
                                        placeholder="Berapa Lama Durasi Memasak" name="durasi" value="<?= $update->durasi ?>">
                                    </div>  

                                    <div class="col-sm-12">
                                        <label for="porsi" class="form-label"><b>Porsi</b></label>
                                        <input type="text" class="form-control" autocomplete="off" 
                                        placeholder="Berapa Jumlah Porsi Makanan" name="porsi" value="<?= $update->porsi ?>">
                                    </div> 

                                    <div class="col-sm-12">
                                        <label for="bahan_makanan" class="form-label"><b>Bahan - Bahan</b></label>
                                        <textarea id="bahan_makanan" name="bahan_makanan"><?= $update->bahan_makanan ?></textarea>
                                    </div>

                                    <div class="col-sm-12">
                                        <label for="langkah_memasak" class="form-label"><b>Langkah - Langkah Memasak</b></label>
                                        <textarea id="langkah_memasak" name="langkah_memasak"><?= $update->langkah_memasak ?></textarea>
                                    </div>

                                    <div class="col-sm-12">
                                        <label for="foto" class="form-label"><b>Upload Foto Masakan</b></label> 
                                        <input  type="file" class="form-control" autocomplete="off" 
                                        placeholder="Upload Foto" name="foto" value="<?= $update->foto ?>">
                                    </div>

                                    <center>
                                    <div class="col-sm-5" >
                                        <button type="submit" name="submit" class="col-12 btn border-0 rounded-lg" style="background-color: #dc3545;">Update Resep</button>
                                    </div>
                                    </center> 

                                </div>
                            </form>
                        </div>
                    </div>
                </div>                
            </div>
        </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" 
integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" 
crossorigin="anonymous"></script>   
<script src="https://kit.fontawesome.com/f0843369da.js" crossorigin="anonymous"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/35.3.2/classic/ckeditor.js"></script>
<script>
    function createCKEditor(element)
    {
        ClassicEditor
        .create( element, {
            toolbar: [ 'heading', '|', 'bold', 'italic', 'bulletedList', 'numberedList'],
            heading: {
                options: [
                    { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                    { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                    { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' }
                ]
            }
        } )
        .catch( error => {
            console.error( error );
        } );
    }
    createCKEditor(document.querySelector('#bahan_makanan'));
    createCKEditor(document.querySelector('#langkah_memasak'));
</script>
    </section>
    <!-- Footer Section Begin -->
    <footer class="      footer-section">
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