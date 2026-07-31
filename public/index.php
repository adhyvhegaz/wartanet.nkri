<?php
include "../config/koneksi.php";

$keyword  = isset($_GET['q']) ? $_GET['q'] : '';
$kategori = isset($_GET['kategori']) ? intval($_GET['kategori']) : 0;

$where = "WHERE 1";

if($keyword!=""){
    $where .= " AND judul LIKE '%$keyword%'";
}

if($kategori>0){
    $where .= " AND kategori_id='$kategori'";
}

$data = mysqli_query($conn,"
    SELECT berita.*, kategori.nama_kategori 
    FROM berita 
    LEFT JOIN kategori ON berita.kategori_id = kategori.id
    $where
    ORDER BY berita.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>WARTANET.NKRI | Portal Berita</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    font-family:'Segoe UI',sans-serif;

    background:
    linear-gradient(rgba(255, 0, 0, 0.55),rgba(0, 153, 255, 0.55)),
    url("img/bc.png");

    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
    background-attachment:fixed;
}

.logo-header{
    max-width:320px;
    width:100%;
    height:auto;
    transition:0.3s;
}

.logo-header:hover{
    transform:scale(1.03);
}

/* HEADER */
.header{

background:#B30000;

position:sticky;

top:0;

z-index:9999;

box-shadow:0 3px 10px rgba(0,0,0,.2);

}

.header a{
    color:white;
    text-decoration:none;
    font-weight:bold;
}

/* HERO */
.hero{

background:url("img/logot.png") center center;

background-size:cover;

height:380px;

border-radius:20px;

position:relative;

overflow:hidden;

box-shadow:0 15px 40px rgba(0,0,0,.25);

margin-top:20px;

}

.hero::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,.45);
    border-radius:10px;
}

.hero-text{

position:absolute;

left:50px;

bottom:50px;

color:white;

z-index:2;

animation:fadeUp 1.2s;

}

.hero-text h2{

font-size:50px;

font-weight:bold;

}

.hero-text p{

font-size:20px;

}

@keyframes fadeUp{

from{

opacity:0;

transform:translateY(40px);

}

to{

opacity:1;

transform:translateY(0);

}

}

.news-card{

border:none;

border-radius:20px;

overflow:hidden;

transition:.4s;

box-shadow:0 10px 30px rgba(0,0,0,.08);

background:white;

}

.news-card:hover{

transform:translateY(-10px);

box-shadow:0 20px 45px rgba(0,0,0,.2);

}

.news-card img{
    width:100%;
    aspect-ratio:16/9;
    object-fit:cover;
    transition:.4s;
}

.news-card:hover img{

transform:scale(1.08);

}

.berita-thumb{
    width:120px;
    height:90px;
    object-fit:cover;
    border-radius:8px;
}

.news-card{
    padding:8px;
    border-radius:10px;
}

.card-body{
    padding:12px;
}

.card-body h5{
    font-size:20px;
    margin-bottom:5px;
}

.card-body p{
    font-size:14px;
    margin-bottom:8px;
}

</style>
</head>

<body>
<!-- LOGO -->
<div class="bg-white py-3 text-center shadow-sm">
    <img src="img/logo2.jpeg" alt="Logo WARTANET.NKRI" class="logo-header">
</div>
<!-- HEADER -->
<div class="header py-2">
<div class="container d-flex justify-content-between align-items-center">
<h4 class="m-0 text-white">WARTANET.NKRI</h4>

<form class="d-flex" method="get">
<input type="text" name="q" class="form-control form-control-sm me-2" placeholder="Cari berita..." value="<?= htmlspecialchars($keyword); ?>">
<button class="btn btn-light btn-sm">🔍</button>
</form>
</div>
</div>

<!-- HERO -->
<div class="container">

<div class="hero">

<div class="hero-text">

<h2>WARTANET.NKRI</h2>

<p>Portal Berita Online Terpercaya</p>

</div>

</div>

</div>

<!-- MENU KATEGORI -->
<div class="bg-white border-bottom py-2 shadow-sm">
<div class="container">

<a href="index.php"
class="btn btn-sm btn-danger me-2 mb-2">
Semua Berita
</a>

<?php
$kategori = mysqli_query($conn,"SELECT * FROM kategori ORDER BY nama_kategori ASC");

while($k=mysqli_fetch_assoc($kategori)){
?>

<a href="index.php?kategori=<?= $k['id']; ?>"
class="btn btn-outline-danger btn-sm me-2 mb-2">
<?= $k['nama_kategori']; ?>
</a>

<?php } ?>

<!-- Tombol Arsip cukup SATU KALI -->
<a href="arsip.php"
class="btn btn-outline-primary btn-sm me-2 mb-2">
📁 Arsip Berita
</a>

</div>
</div>

<!-- CONTENT -->
<div class="container my-4 bg-white p-4 rounded-4 shadow-lg">
<div class="row">

<?php if(mysqli_num_rows($data) == 0){ ?>
<div class="col-12">
<div class="alert alert-warning">Berita tidak ditemukan</div>
</div>
<?php } ?>

<?php while($b=mysqli_fetch_assoc($data)){ ?>
<div class="col-lg-3 col-md-6 mb-3">
<div class="card news-card shadow-sm border-0">


<div class="row g-0 align-items-center">

<div class="col-md-3">

<img src="img/berita/<?= $b['foto']; ?>" class="img-fluid berita-thumb">

</div>

<div class="col-md-9">

<div class="card-body">

<span class="badge badge-kategori">
<?= $b['nama_kategori']; ?>
</span>

<h5 class="mt-2">

<a href="detail.php?id=<?= $b['id']; ?>"
class="text-dark text-decoration-none">

<?= $b['judul']; ?>

</a>

</h5>

<small class="text-muted">

<?= date('d M Y', strtotime($b['tanggal'])); ?>

|

👁 <?= $b['viewers']; ?> Pembaca

</small>

<p class="mt-2">

<?= substr(strip_tags($b['isi']),0,120); ?>...

</p>

<a href="detail.php?id=<?= $b['id']; ?>"
class="text-danger fw-bold">

Baca selengkapnya →

</a>

</div>

</div>

</div>

</div>
</div>
<?php } ?>

</div>
</div>

</div> <!-- row -->
</div> <!-- container -->

<!-- FOOTER -->
<footer class="text-white text-center py-3 mt-5" style="background:#B30000;">
    © <?= date('Y'); ?> WARTANET.NKRI — Media Online
</footer>

<script>

const card=document.querySelectorAll(".news-card");

const obs=new IntersectionObserver(entries=>{

entries.forEach(e=>{

if(e.isIntersecting){

e.target.style.opacity=1;

e.target.style.transform="translateY(0)";

}

});

});

card.forEach(c=>{

c.style.opacity=0;

c.style.transform="translateY(50px)";

c.style.transition=".6s";

obs.observe(c);

});

</script>

</body>
</html>
