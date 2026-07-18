<?php

//create.php 

session_start();
include 'koneksi.php';

if (isset($_POST['submit'])) {

    $name       = $_POST['name'];
    $username      = $_POST['username'];
    $email  = $_POST['email'];
    $no_telp     = $_POST['no_telp'];
    $alamat     = $_POST['alamat'];
    $password     = $_POST['password'];

    $insert = mysqli_query($conn, "INSERT INTO users VALUES (
                                        '" . $name . "',
                                        '" . $username . "',
                                        '" . $email . "',
                                        '" . $no_telp . "',
                                        '" . $alamat . "',
                                        '" . $password . "'");

    if ($insert) {
        echo '<script>alert("Tambah data berhasil")</script>';
        echo '<script>window.location="index.php"</script>';
    } else {
        echo 'gagal ' . mysqli_error($conn);
    }
}
?>

<?php

//desain login 

session_start();
include 'koneksi.php';

if (isset($_POST['submit'])) {

    $name       = $_POST['name'];
    $username      = $_POST['username'];
    $email  = $_POST['email'];
    $no_telp     = $_POST['no_telp'];
    $alamat     = $_POST['alamat'];
    $password     = $_POST['password'];

    $insert = mysqli_query($conn, "INSERT INTO users VALUES (
                                        '" . $name . "',
                                        '" . $username . "',
                                        '" . $email . "',
                                        '" . $no_telp . "',
                                        '" . $alamat . "',
                                        '" . $password . "'");

    if ($insert) {
        echo '<script>alert("Tambah data berhasil")</script>';
        echo '<script>window.location="index.php"</script>';
    } else {
        echo 'gagal ' . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <title>Mariani & Digital Marketing Agency</title>

</head>

<body>
    <div class="container">
        <div class="login">
            <form action="" method="post">
                <h1>DAFTAR AKUN</h1>
                <hr>
                <p>Mariani & Digital Marketing Agency</p>
                <label for="">Nama</label>
                <input type="text" name="name" placeholder="nama kamu">
                <label for="">Username</label>
                <input type="text" name="username" placeholder="username">
                <label for="">Password</label>
                <input type="password" name="pass1" placeholder="*">
                <label for="">Confirm Password</label>
                <input type="password" name="pass2" placeholder="*">
                <button type="submit" value="submit" name="submit">Daftar</button>
                <p>
                    <a href="index.php"> Login kembali</a>
                </p>
        </div>

        <div class="rightplus">
            <label for="">Email</label>
            <input type="text" name="email" placeholder="*@gmail.com">
            <label for="">No. Telp</label>
            <input type="text" name="no_telp" placeholder="08***">
            <label for="">Alamat</label>
            <input type="text" name="alamat" placeholder="alamat">
            <hr>
        </div>
        </form>

    </div>
</body>

</html>

<?php 
//logout mariani
	session_start();

	session_unset();
	session_destroy();

	header("location: index.php");

//print resep nuri
    <div class="ingredient-list">
                            <center>
                            <div class="recipe-btn">
                                <a class="border-0 rounded-lg shadow" href="#">Print Recipe</a>
                            </div>
                            </center>
                            <div class="list-item">
                                <h5>Bahan - Bahan Masakan</h5>
                                <div class="salad-list">
                                    <p><?= $detail->bahan_makanan ?></p>
                                </div>
                            </div>
                        </div>