<?php

include "../config/koneksi.php";

$bulan=$_GET['bulan'];

$tahun=$_GET['tahun'];

$data=mysqli_query($conn,"
SELECT *
FROM berita
WHERE MONTH(tanggal)='$bulan'
AND YEAR(tanggal)='$tahun'
ORDER BY tanggal DESC
");

?>

<!DOCTYPE html>

<html>

<head>

<title>Arsip</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Daftar Arsip Berita</h2>

<hr>

<?php

while($b=mysqli_fetch_assoc($data)){

?>

<div class="card mb-3">

<div class="card-body">

<h5>

<a href="detail.php?id=<?= $b['id']; ?>">

<?= $b['judul']; ?>

</a>

</h5>

<small>

<?= date('d M Y',strtotime($b['tanggal'])); ?>

</small>

</div>

</div>

<?php } ?>

</div>

</body>

</html>