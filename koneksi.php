<?php
$h = 'localhost';
$u = 'root';
$p = '';
$db = 'db_registrasi_sistem';

$conn = mysqli_connect("localhost","root","","db_registrasi_sistem");

if (!$conn){
  die("Koneksi Gagal: " . mysqli_connect_error());
}
?>