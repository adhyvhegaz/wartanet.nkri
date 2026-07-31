<?php
include "../config/koneksi.php";

$arsip = mysqli_query($conn,"
SELECT
DATE_FORMAT(tanggal,'%M %Y') AS bulan,
COUNT(*) AS jumlah,
MONTH(tanggal) AS bln,
YEAR(tanggal) AS thn
FROM berita
GROUP BY YEAR(tanggal),MONTH(tanggal)
ORDER BY tanggal DESC
");
?>

<!DOCTYPE html>
<html>

<head>

<title>Arsip Berita</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h2>Arsip Berita</h2>

<hr>

<div class="list-group">

<?php

while($a=mysqli_fetch_assoc($arsip)){

?>

<a
class="list-group-item list-group-item-action"

href="arsip_detail.php?bulan=<?= $a['bln']; ?>&tahun=<?= $a['thn']; ?>">

<?= $a['bulan']; ?>

<span class="badge bg-danger float-end">

<?= $a['jumlah']; ?>

</span>

</a>

<?php } ?>

</div>

</div>

</body>

</html>