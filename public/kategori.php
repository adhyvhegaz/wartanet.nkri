<?php
include "../config/koneksi.php";

if(!isset($_GET['kat'])){
    header("location:index.php");
    exit;
}

$nama_kategori = mysqli_real_escape_string($conn, $_GET['kat']);

$data = mysqli_query($conn,"
    SELECT berita.*, kategori.nama_kategori
    FROM berita
    JOIN kategori ON berita.kategori_id = kategori.id
    WHERE kategori.nama_kategori = '$nama_kategori'
    ORDER BY berita.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title><?= $nama_kategori; ?> | WARTANET.NKRI</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f8;
    font-family:'Segoe UI', Arial, sans-serif;
}
.card{
    border:none;
    border-radius:12px;
}
.card img{
    height:200px;
    object-fit:cover;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container">
<a class="navbar-brand fw-bold" href="index.php">WARTANET.NKRI</a>
</div>
</nav>

<div class="container my-5">

<h3 class="mb-4">📂 Kategori: <?= $nama_kategori; ?></h3>

<div class="row">

<?php if(mysqli_num_rows($data)==0){ ?>
    <p>Belum ada berita pada kategori ini.</p>
<?php } ?>

<?php while($b=mysqli_fetch_assoc($data)){ ?>
<div class="col-md-4 mb-4">
<div class="card shadow-sm">

<?php if(!empty($b['foto'])){ ?>
<img src="img/berita/<?= $b['foto']; ?>" class="card-img-top">
<?php } ?>

<div class="card-body">
<h5><?= $b['judul']; ?></h5>

<p class="text-muted small">
<?= date('d M Y', strtotime($b['tanggal'])); ?>
</p>

<p><?= substr(strip_tags($b['isi']),0,100); ?>...</p>

<a href="detail.php?id=<?= $b['id']; ?>" class="btn btn-primary btn-sm">
Baca Selengkapnya
</a>
</div>

</div>
</div>
<?php } ?>

</div>
</div>

<footer class="text-center text-muted py-4">
<?= date('Y'); ?> WARTANET.NKRI
</footer>

</body>
</html>
