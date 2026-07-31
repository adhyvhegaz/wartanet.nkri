<?php
session_start();
include "../config/koneksi.php";

if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = md5($_POST['password']);

    $cek = mysqli_query($conn,"SELECT * FROM admin 
                               WHERE username='$user' AND password='$pass'");
    if(mysqli_num_rows($cek) > 0){
        $_SESSION['admin'] = $user;
        header("location:dashboard.php");
    } else {
        echo "<script>alert('Username atau Password salah');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login Admin - Wartanet</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background: linear-gradient(rgba(0,0,0,.6), rgba(0,0,0,.6)),
    url('../assets/img/1.jpeg') center/cover no-repeat;
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    font-family: 'Segoe UI', sans-serif;
}
.card{
    width:360px;
    border-radius:15px;
}
button{
    background:#0d6efd;
    border:none;
}
button:hover{
    background:#084298;
}
</style>

</head>
<body>

<div class="card shadow-lg p-4">
    <h4 class="text-center mb-3">Login Admin Wartanet</h4>

    <form method="post">
        <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
        <button name="login" class="btn btn-primary w-100">Login</button>
    </form>
</div>

</body>
</html>
