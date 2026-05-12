<?php
include "koneksi.php";
session_start();

// ambil user yang login
$username = $_SESSION['username'];

$nama = $_POST['nama'];
$lokasi = $_POST['lokasi'];
$tanggal = $_POST['tanggal'];
$jenis = $_POST['jenis'];
$deskripsi = $_POST['deskripsi'];

// upload foto
$foto = time() . "_" . $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];

// pastikan folder upload ada
if (!file_exists("upload")) {
    mkdir("upload", 0777, true);
}

move_uploaded_file($tmp, "upload/" . $foto);

// simpan ke database
mysqli_query($conn, "
INSERT INTO parkiraceh 
(nama, lokasi, tanggal, jenis, deskripsi, foto, status, username)
VALUES 
('$nama','$lokasi','$tanggal','$jenis','$deskripsi','$foto','Belum Diproses','$username')
");

// kembali ke user page
header("Location: user.php");
exit;
?>