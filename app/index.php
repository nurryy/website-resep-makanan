<?php 
 
include 'create.php';
 
//error_reporting(0);
 
//session_start();
//$_SESSION['username'] = 'admin';
//header("Location: view.php");
//exit;
 
if (isset($_SESSION['username'])) {
    header("Location: view.php");
}
 
if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = md5($_POST['password']);
 
    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($koneksi, $sql);
    if ($result->num_rows > 0) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['username'] = $row['username'];
        header("Location: view.php");
    } else {
        echo "<script>alert('Email atau password Anda salah. Silahkan coba lagi!')</script>";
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
    <div class="alert alert-warning" role="alert">
        <?php echo $_SESSION['error']?>
    </div>
    <div class="container">
        <div class="login">
            <form action="" method="POST" class="login-email">
                <h1>Login</h1>
                <hr>
                <p>Silakan Login Terlebih Dahulu</p>
                <label for="">Email</label>
                <input type="text" name="email" placeholder="example@gmail.com">
                <label for="">Password</label>
                <input type="password" name="password" placeholder="Password">
                <button name="submit" class="btn">Login</button>
                <p>Belum punya akun?</p> 
                <p><a href="register.php">Daftar Sekarang</a></p>               
            </form>
        </div>
        <div class="right">
            <img src="img/yummy2.png" alt="">
        </div>
    </div>
</body>
</html>