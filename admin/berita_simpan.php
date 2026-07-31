<?php
include '../config/koneksi.php';

$judul      = $_POST['judul'];
$deskripsi  = $_POST['deskripsi'];
$isi        = $_POST['isi'];
$kategori   = $_POST['kategori'];

$foto = $_FILES['foto']['name'];
$tmp  = $_FILES['foto']['tmp_name'];

$folder = "../uploads/";
move_uploaded_file($tmp, $folder.$foto);

$query = mysqli_query($conn,"
  INSERT INTO berita 
  (judul, deskripsi, isi, foto, tanggal, kategori_id)
  VALUES
  ('$judul','$deskripsi','$isi','$foto',NOW(),'$kategori')
");

header("location:berita_list.php");
