<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("location:login.php");
    exit;
}
include "../config/koneksi.php";

$data = mysqli_query($conn,"
SELECT berita.*, kategori.nama_kategori
FROM berita
LEFT JOIN kategori ON berita.kategori_id=kategori.id
ORDER BY berita.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Kelola Berita</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{

    font-family:'Segoe UI',sans-serif;

    background:
    linear-gradient(
        rgba(255,255,255,.55),
        rgba(255,255,255,.55)
    ),
    url("../public/img/bc.png");

    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
    background-attachment:fixed;

}

/* Efek blur di belakang */

.container{

    backdrop-filter:blur(4px);

}

/* Header */

.header{

    background:#B30000;

    color:#fff;

    padding:18px 25px;

    border-radius:15px;

    margin-bottom:20px;

    box-shadow:0 10px 25px rgba(0,0,0,.25);

}

/* Card */

.card{

    background:rgba(255,255,255,.90);

    backdrop-filter:blur(12px);

    border:none;

    border-radius:18px;

    overflow:hidden;

    box-shadow:0 20px 45px rgba(0,0,0,.18);

}

/* Table */

.table{

    margin-bottom:0;

}

.table thead{

    background:#B30000;

    color:white;

}

.table thead th{

    color:white;

}

.table tbody tr{

    transition:.3s;

}

.table tbody tr:hover{

    background:#fff3f3;

    transform:scale(1.003);

}

/* Badge */

.badge{

    font-size:12px;

}

/* Button */

.btn{

    border-radius:8px;

}

.footer-btn{

    margin-top:20px;

}

</style>

</head>

<body>

<div class="container py-4">

<div class="header d-flex justify-content-between align-items-center">

<h3 class="m-0">
📰 Kelola Berita WARTANET.NKRI
</h3>

<a href="berita_tambah.php"
class="btn btn-light fw-bold">

+ Tambah Berita

</a>

</div>

<div class="card">

<div class="card-body">

<table class="table table-bordered table-hover align-middle">

<thead>

<tr>

<th width="5%">No</th>

<th>Judul Berita</th>

<th width="15%">Kategori</th>

<th width="15%">Tanggal</th>

<th width="15%">Aksi</th>

</tr>

</thead>

<tbody>

<?php
$no=1;
while($b=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++; ?></td>

<td><?= $b['judul']; ?></td>

<td>

<span class="badge bg-secondary">

<?= $b['nama_kategori']; ?>

</span>

</td>

<td><?= date('d M Y',strtotime($b['tanggal'])); ?></td>

<td>

<a href="berita_edit.php?id=<?= $b['id']; ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a href="berita_hapus.php?id=<?= $b['id']; ?>"
onclick="return confirm('Yakin ingin menghapus berita ini?')"
class="btn btn-danger btn-sm">

Hapus

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<a href="dashboard.php"
class="btn btn-secondary footer-btn">

← Kembali ke Dashboard

</a>

</div>

</body>
</html>