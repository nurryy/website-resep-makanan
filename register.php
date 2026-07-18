<?php 
 
include 'create.php';
 
error_reporting(0);
 
session_start();
 
if (isset($_SESSION['username'])) {
    header("Location: index.php");
}
 
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $cpassword = md5($_POST['cpassword']);
 
    if ($password == $cpassword) {
        $sql = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($koneksi, $sql);
        if (!$result->num_rows > 0) {
            $sql = "INSERT INTO users (nama, username, email, password)
                    VALUES ('$nama', '$username', '$email', '$password')";
            $result = mysqli_query($koneksi, $sql);
            if ($result) {
                echo "<script>alert('Selamat, registrasi berhasil!')</script>";
                $nama = "";
                $username = "";
                $email = "";
                $_POST['password'] = "";
                $_POST['cpassword'] = "";
            } else {
                echo "<script>alert('Woops! Terjadi kesalahan.')</script>";
            }
        } else {
            echo "<script>alert('Woops! Email Sudah Terdaftar.')</script>";
        }
         
    } else {
        echo "<script>alert('Password Tidak Sesuai')</script>";
    }
}
 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="login">
            <form action="" method="POST" class="login-email">
                <h1>Register</h1>
                <hr>
                <p>Silakan Register Terlebih Dahulu</p>
                <label for="">Nama</label>
                <input type="text" name="nama" placeholder="Nama" value="<?php echo $nama; ?>" required>
                <label for="">Username</label>
                <input type="text" name="username" placeholder="Username" value="<?php echo $username; ?>" required>
                <label for="">Email</label>
                <input type="text" name="email" placeholder="example@gmail.com" value="<?php echo $email; ?>" required>
                <label for="">Password</label>
                <input type="password" name="password" placeholder="Password" value="<?php echo $_POST['password']; ?>" required>
                <label for="">Confirm Password</label>
                <input type="password" name="cpassword" placeholder="Confirm Password" value="<?php echo $_POST['cpassword']; ?>" required>
                <button name="submit" class="btn">Register</button>
                <p>Sudah punya akun?</p> 
                <p><a href="index.php">Login Sekarang</a></p>               
            </form>
        </div>
        <div class="right">
            <img src="img/yummy2.png" alt="">
        </div>
    </div>
</body>
</html>