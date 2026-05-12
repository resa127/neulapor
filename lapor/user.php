<?php
include "koneksi.php";
session_start();

// CEK LOGIN USER
if (!isset($_SESSION['role']) || $_SESSION['role'] != "user") {
    die("Khusus User!");
}

$username = $_SESSION['username'];

// AMBIL DATA USER
$data = mysqli_query($conn, "
SELECT * FROM parkiraceh 
WHERE username='$username' 
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#0f172a,#1e293b);
    color:white;
}

.card{
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
    border:none;
    border-radius:15px;
    box-shadow:0 0 15px rgba(0,0,0,0.3);
}

.logout{
    float:right;
    background:#ef4444;
    color:white;
    padding:8px 12px;
    border-radius:8px;
    text-decoration:none;
    transition:0.3s;
}

.logout:hover{
    background:#dc2626;
    transform:scale(1.05);
}

/* tabel biar lebih enak dilihat */
table{
    border-radius:10px;
    overflow:hidden;
}

</style>
</head>

<body>

<div class="container mt-4">

<!-- LOGOUT -->
<a href="logout.php" class="logout">🚪 Logout</a>

<h2 class="text-center mb-4">📋 STATUS LAPORAN KAMU</h2>

<!-- 🔥 FORM LAPORAN -->
<div class="card p-3 mb-4">
<h4>📝 Buat Laporan</h4>

<form action="simpan.php" method="POST" enctype="multipart/form-data">

    <input type="text" name="nama" class="form-control mb-2" placeholder="Nama">

    <input type="text" name="lokasi" class="form-control mb-2" placeholder="Lokasi" required>

    <input type="date" name="tanggal" class="form-control mb-2" required>

    <select name="jenis" class="form-control mb-2">
        <option>Parkir Liar</option>
        <option>Pungli</option>
    </select>

    <textarea name="deskripsi" class="form-control mb-2" placeholder="Deskripsi kejadian" required></textarea>

    <input type="file" name="foto" class="form-control mb-3">

    <button class="btn btn-danger w-100">📩 Kirim Laporan</button>

</form>
</div>

<!-- 📋 TABEL STATUS -->
<div class="card p-3">

<table class="table table-bordered text-center align-middle bg-white">

<tr class="table-primary">
    <th>Nama</th>
    <th>Lokasi</th>
    <th>Deskripsi</th>
    <th>Status</th>
</tr>

<?php 
if (mysqli_num_rows($data) > 0) {

while($d = mysqli_fetch_array($data)) { 

$warna = "secondary";

if($d['status']=="Belum Diproses") $warna="danger";
if($d['status']=="Diproses") $warna="warning";
if($d['status']=="Selesai") $warna="success";

?>

<tr>
    <td><?= $d['nama'] ?></td>
    <td><?= $d['lokasi'] ?></td>
    <td><?= $d['deskripsi'] ?></td>

    <td>
        <span class="badge bg-<?= $warna ?>">
            <?= $d['status'] ?>
        </span>
    </td>
</tr>

<?php 
}
} else {
    echo "<tr><td colspan='4'>Belum ada laporan</td></tr>";
}
?>

</table>

</div>
</div>

</body>
</html>