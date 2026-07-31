<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("location:login.php");
    exit;
}

include "../config/koneksi.php";

/* VALIDASI ID */
if(!isset($_GET['id'])){
    header("location:berita_list.php");
    exit;
}

$id = $_GET['id'];

/* CEK DATA ADA ATAU TIDAK */
$cek = mysqli_query($conn,"SELECT id FROM berita WHERE id='$id'");
if(mysqli_num_rows($cek) == 0){
    header("location:berita_list.php");
    exit;
}

/* HAPUS DATA */
mysqli_query($conn,"DELETE FROM berita WHERE id='$id'");

/* KEMBALI KE LIST */
header("location:berita_list.php");
exit;
?>
