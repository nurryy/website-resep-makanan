<?php

$koneksi = mysqli_connect('localhost', 'root', '', 'resepmakanan');

function getAllResep()
{
    global $koneksi;
    $query = "SELECT * FROM vw_resep WHERE nama_resep LIKE'%%' ORDER BY id DESC";
    if( isset($_GET['cari'])) :
      $cari = $_GET['cari'];
      $query = "SELECT * FROM vw_resep WHERE nama_resep LIKE '%$cari%'";
    endif;
    if( isset($_GET['kategori'])) :
        $kategori = $_GET['kategori'];
        $query .= " AND kategori_id = '$kategori'";
    endif;
    $result = mysqli_query($koneksi, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result) ) {
        $rows[] = $row;
    }
    return $rows;
}

function getDetailResep()
{
    if(isset($_GET['id']) ) :
        $id = $_GET['id'];
        global $koneksi;
        $query = "SELECT * FROM vw_resep WHERE id=$id";
        $result = mysqli_query($koneksi, $query);        
        $row = mysqli_fetch_object($result);
        return $row;
    else :
        return null;
    endif;
}

function getAllKategori()
{
    global $koneksi;
    $query = "SELECT * FROM kategori";
    $result = mysqli_query($koneksi, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result) ) {
        $rows[] = $row;
    }
    return $rows;
}

function tambahResep($data)
{
    global $koneksi;
    $nama_resep = htmlspecialchars($data['nama_resep']);
    $kategori_id = $data['kategori_id'];
    $deskripsi = $data['deskripsi'];
    $durasi = $data['durasi'];
    $porsi = $data['porsi'];
    $bahan_makanan = $data['bahan_makanan'];
    $langkah_memasak = $data['langkah_memasak'];
    $user_id = 1;
    $foto = $_FILES['foto']['name'];
    $tmp_name = $_FILES['foto']['tmp_name'];
    move_uploaded_file($tmp_name, 'img/'.$foto);

    mysqli_query($koneksi, "INSERT INTO resep VALUES (NULL, '$nama_resep', '$user_id', '$kategori_id', '$deskripsi', '$durasi', '$porsi', '$bahan_makanan', '$langkah_memasak', '$foto', 1)  ");

    if(mysqli_affected_rows($koneksi) > 0) :
        return true;
    else:
        return false;
    endif;
}

function cekResep($id)
{
    global $koneksi;
    $query = "SELECT * FROM vw_resep WHERE id = $id";
    $result = mysqli_query($koneksi, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result) ) {
        $rows[] = $row;
    }
    return $rows;
}



function deleteResep($id)
{
    global $koneksi;
    $query = "DELETE FROM resep WHERE id = $id";
    mysqli_query($koneksi, $query);
    if(mysqli_affected_rows($koneksi) > 0 ) :
        return true;
    else:
        return false;
    endif;
}

function updateResep($data)
{
    global $koneksi;
    $id = $data['id'];
    $nama_resep = htmlspecialchars($data['nama_resep']);
    $kategori_id = $data['kategori_id'];
    $deskripsi = $data['deskripsi'];
    $durasi = $data['durasi'];
    $porsi = $data['porsi'];
    $bahan_makanan = $data['bahan_makanan'];
    $langkah_memasak = $data['langkah_memasak'];
    $foto = $_FILES['foto']['name'];
    $tmp_name = $_FILES['foto']['tmp_name'];
    move_uploaded_file($tmp_name, 'img/'.$foto);

    mysqli_query($koneksi, "UPDATE resep SET nama_resep = '$nama_resep', kategori_id = '$kategori_id', deskripsi = '$deskripsi', durasi = '$durasi', porsi = '$porsi', bahan_makanan = '$bahan_makanan', langkah_memasak = '$langkah_memasak', foto = '$foto' WHERE id = '$id' ");

    if(mysqli_affected_rows($koneksi) > 0) :
        return true;
    else:
        return false;
    endif;
}



?>