<?php

$id = isset($_GET['id']) ? $_GET['id'] : null;
if($id == null) :
    header('HTTP/1.1 403 Forbidden');die();
endif;

require_once 'create.php';

if(count(cekResep($id)) > 1 or count(cekResep($id)) < 1 ) :
    header('HTTP/1.1 403 Forbidden');die();
endif;

if (deleteResep($id)) :
    echo "<script>alert('Data Resep Berhasil Dihapus.'); location.href = 'view.php'; </script>";
else:
    echo "<script>alert('Data Resep Gagal Dihapus.'); location.href = 'view.php'; </script>";
endif;

?>