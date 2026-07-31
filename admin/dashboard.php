<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("location:login.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin - Wartanet</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(rgba(0,0,0,.6), rgba(0,0,0,.6)),
    url('../assets/img/2.jpeg') center/cover no-repeat;
    min-height:100vh;
    font-family:'Segoe UI', sans-serif;
}
.card{
    border-radius:15px;
}
</style>

</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg p-4 text-center">
                <h3>Dashboard Admin</h3>
                <p class="text-muted">
                    Selamat datang, <b><?=$_SESSION['admin'];?></b>
                </p>

                <hr>

                <div class="d-grid gap-3">
                    <a href="berita_list.php" class="btn btn-primary">
                        📰 Kelola Berita
                    </a>
                    <a href="logout.php" class="btn btn-danger">
                        🚪 Logout
                    </a>
                </div>

            </div>

        </div>
    </div>
</div>

</body>
</html>
