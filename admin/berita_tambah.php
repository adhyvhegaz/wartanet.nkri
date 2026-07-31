<?php
include "../config/koneksi.php";

if(isset($_POST['simpan'])){

    $judul=$_POST['judul'];
    $isi=$_POST['isi'];
    $kategori=$_POST['kategori'];

    $foto=$_FILES['foto']['name'];
    $tmp=$_FILES['foto']['tmp_name'];

    $namaBaru=date('YmdHis')."-".$foto;

    $path="../public/img/berita/".$namaBaru;

    if($foto!=""){
        move_uploaded_file($tmp,$path);
    }

    mysqli_query($conn,"
    INSERT INTO berita(judul,isi,tanggal,kategori_id,foto)
    VALUES('$judul','$isi',NOW(),'$kategori','$namaBaru')
    ");

    header("location:berita_list.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Berita</title>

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
    rgba(255,255,255,.55)),
    url("../public/img/bc.png");

    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
    background-attachment:fixed;

}

.overlay{

    min-height:100vh;

    display:flex;

    align-items:center;

    justify-content:center;

    padding:30px;

}

.card-custom{

    width:100%;

    max-width:700px;

    background:rgba(255,255,255,.90);

    backdrop-filter:blur(10px);

    border-radius:20px;

    border:none;

    box-shadow:0 20px 45px rgba(0,0,0,.2);

    overflow:hidden;

}

.header{

    background:#B30000;

    color:white;

    text-align:center;

    padding:18px;

}

.card-body{

    padding:30px;

}

.form-control,
.form-select{

    border-radius:10px;

    padding:10px;

}

textarea{

    resize:none;

}

.btn{

    border-radius:10px;

    padding:8px 20px;

}

</style>

</head>

<body>

<div class="overlay">

<div class="card-custom">

<div class="header">

<h3>📰 Tambah Berita</h3>

</div>

<div class="card-body">

<form method="post" enctype="multipart/form-data">

<div class="mb-3">

<label class="form-label fw-bold">
Judul Berita
</label>

<input
type="text"
name="judul"
class="form-control"
placeholder="Masukkan judul berita..."
required>

</div>

<div class="mb-3">

<label class="form-label fw-bold">
Kategori
</label>

<select
name="kategori"
class="form-select"
required>

<option value="">-- Pilih Kategori --</option>

<?php
$kat=mysqli_query($conn,"SELECT * FROM kategori");

while($k=mysqli_fetch_assoc($kat)){
?>

<option value="<?= $k['id']; ?>">

<?= $k['nama_kategori']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label class="form-label fw-bold">
Isi Berita
</label>

<textarea
name="isi"
rows="8"
class="form-control"
placeholder="Tulis isi berita..."
required></textarea>

</div>

<div class="mb-4">

<label class="form-label fw-bold">
Foto Berita
</label>

<input
type="file"
name="foto"
class="form-control"
accept="image/*"
required>

</div>

<div class="d-flex justify-content-between">

<a href="berita_list.php"
class="btn btn-secondary">

← Kembali

</a>

<button
name="simpan"
class="btn btn-danger">

💾 Simpan Berita

</button>

</div>

</form>

</div>

</div>

</div>

</body>
</html>