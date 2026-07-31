<?php
include "../config/koneksi.php";

/* VALIDASI ID */
if(!isset($_GET['id'])){
    header("location:berita_list.php");
    exit;
}

$id = $_GET['id'];

/* AMBIL DATA BERITA */
$q = mysqli_query($conn,"SELECT * FROM berita WHERE id='$id'");
if(mysqli_num_rows($q)==0){
    echo "Data tidak ditemukan";
    exit;
}
$b = mysqli_fetch_assoc($q);

/* SIMPAN PERUBAHAN */
if(isset($_POST['update'])){
    $judul    = $_POST['judul'];
    $isi      = $_POST['isi'];
    $kategori = $_POST['kategori'];

    mysqli_query($conn,"
        UPDATE berita SET
        judul='$judul',
        isi='$isi',
        kategori_id='$kategori'
        WHERE id='$id'
    ");

    header("location:berita_list.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Berita</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-4">

<h4>Edit Berita</h4>

<form method="post">
<div class="mb-2">
<label>Judul</label>
<input type="text" name="judul" class="form-control"
value="<?= $b['judul']; ?>" required>
</div>

<div class="mb-2">
<label>Kategori</label>
<select name="kategori" class="form-control" required>
<?php
$kat = mysqli_query($conn,"SELECT * FROM kategori");
while($k=mysqli_fetch_assoc($kat)){
    $selected = ($k['id']==$b['kategori_id']) ? "selected" : "";
    echo "<option value='$k[id]' $selected>$k[nama_kategori]</option>";
}
?>
</select>
</div>

<div class="mb-2">
<label>Isi Berita</label>
<textarea name="isi" class="form-control" rows="6" required><?= $b['isi']; ?></textarea>
</div>

<button name="update" class="btn btn-primary">Update</button>
<a href="berita_list.php" class="btn btn-secondary">Kembali</a>
</form>

</div>
</body>
</html>
