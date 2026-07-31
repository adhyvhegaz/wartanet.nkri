<?php
include "../config/koneksi.php";

/* VALIDASI ID */
if(!isset($_GET['id'])){
    header("location:index.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

/* TAMBAH PEMBACA */
mysqli_query($conn,"UPDATE berita SET viewers=viewers+1 WHERE id='$id'");

/* SIMPAN KOMENTAR */
if(isset($_POST['kirim'])){

    $nama = mysqli_real_escape_string($conn,$_POST['nama']);
    $komentar = mysqli_real_escape_string($conn,$_POST['komentar']);

    mysqli_query($conn,"
        INSERT INTO komentar(berita_id,nama,komentar)
        VALUES('$id','$nama','$komentar')
    ");

    header("Location: detail.php?id=".$id);
    exit;
}

$q = mysqli_query($conn,"SELECT * FROM berita WHERE id='$id'");

if(!$q){
    die("Error Query: ".mysqli_error($conn));
}

if(mysqli_num_rows($q)==0){
    echo "<h3>Berita tidak ditemukan</h3>";
    exit;
}

$b = mysqli_fetch_assoc($q);

$dataKomentar = mysqli_query($conn,"
SELECT *
FROM komentar
WHERE berita_id='$id'
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title><?= $b['judul']; ?> | WARTANET.NKRI</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    font-family:'Segoe UI',sans-serif;

    background-image:url("img/wnn.jpeg");
    background-size:cover;
    background-position:center;
    background-attachment:fixed;

    margin:0;
    padding:0;
}

.overlay{
    background:rgba(0,0,0,.45);
    min-height:100vh;
    padding:50px 0;
}

.card-berita{
    background:white;
    border-radius:15px;
    padding:35px;
    box-shadow:0 8px 25px rgba(255, 0, 0, 0.15);
}
</style>
</head>

<body>

<div class="container my-5">

<a href="index.php" class="btn btn-outline-primary btn-sm mb-3">← Kembali</a>

<div class="card shadow-sm border-0 p-4">

<h2 class="fw-bold"><?= $b['judul']; ?></h2>
<p class="text-muted mb-3">
🗓 <?= date('d M Y', strtotime($b['tanggal'])); ?>
</p>

<p class="text-muted mb-3">
🗓 <?= date('d M Y', strtotime($b['tanggal'])); ?>

&nbsp;&nbsp; | &nbsp;&nbsp;

👁 <?= $b['viewers']; ?> Pembaca
</p>

<!-- FOTO BERITA -->
<?php if(!empty($b['foto'])){ ?>
<img src="img/berita/<?= $b['foto']; ?>?v=<?= time(); ?>" class="berita-img mb-12">
<?php } ?>

<!-- ISI BERITA -->
<p style="line-height:1.8;">
<?= nl2br($b['isi']); ?>
</p>

<hr>

<h4>Komentar</h4>

<form method="post">

<input
type="text"
name="nama"
class="form-control mb-2"
placeholder="Nama"
required>

<textarea
name="komentar"
class="form-control mb-2"
rows="4"
placeholder="Tulis komentar..."
required></textarea>

<button
name="kirim"
class="btn btn-danger">

Kirim Komentar

</button>

</form>

</div>

</div>

<hr>

<h5 class="text-primary fw-bold">Daftar Komentar</h5>

<?php
if(mysqli_num_rows($dataKomentar)==0){
    echo "<div class='alert alert-warning'>Belum ada komentar.</div>";
}

while($k=mysqli_fetch_assoc($dataKomentar)){
?>

<div class="card mb-3">

<div class="card-body">

<h6><?= htmlspecialchars($k['nama']); ?></h6>

<small class="text-muted">
<?= $k['tanggal']; ?>
</small>

<p class="mt-2">
<?= nl2br(htmlspecialchars($k['komentar'])); ?>
</p>

</div>

</div>

<?php } ?>

<footer class="text-center text-white py-10">
© <?= date('Y'); ?> WARTANET.NKRI
</footer>

</body>
</html>
