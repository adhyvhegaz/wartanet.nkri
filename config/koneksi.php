<?php
$conn = mysqli_connect("localhost","root","","wartanet");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>