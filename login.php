<?php
session_start();

$pesan = "";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "admin" && $password == "admin123"){

        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;

        header("Location: index.php");
        exit;

    }else{

        $pesan = "Username atau Password Salah!";

    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="shortcut icon" href="data/img/favicon.png" type="image/x-icon">
    <meta name="description" content="NightWing adalah Website Perpustakaan Sederhana yang ...">

<title>Login Admin</title>

<link rel="stylesheet" href="css/style.css">
<style>
    body {
        height: 80dvh;
    }
    .container-login {
        height: 100%;
        display: flex;
        align-items: center;
    }
</style>

</head>
<body>

<?php include "partials/navbar.php"; ?>

<div class="container-login">

    <div class="login-box">
    
    <h2>Login Admin</h2>
    
    <?php
    if($pesan!=""){
        echo "<div class='error'>$pesan</div>";
    }
    ?>
    
    <form method="POST">
    
    <label>Username</label>
    
    <input type="text"
    name="username"
    placeholder="Masukkan Username"
    required>
    
    <label>Password</label>
    
    <input type="password"
    name="password"
    placeholder="Masukkan Password"
    required>
    
    <input
    type="submit"
    name="login"
    value="Login">
    
    </form>
    
    <br>
    
    <div class="card">
    
    <h3>Informasi Login</h3>
    
    <p><b>Username :</b> admin</p>
    
    <p><b>Password :</b> admin123</p>
    
    </div>
    
    </div>
</div>

<?php include "partials/footer.php"; ?>

</body>
</html>