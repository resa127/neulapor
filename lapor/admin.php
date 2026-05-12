<?php
include "koneksi.php";
session_start();

// CEK LOGIN ADMIN
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    die("Khusus Admin!");
}

// AMBIL DATA
$data = mysqli_query($conn, "SELECT * FROM parkiraceh ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#0f172a;
    color:white;
}

.card{
    background:#1e293b;
    border:none;
}

.logout{
    float:right;
    background:#ef4444;
    color:white;
    padding:8px 12px;
    border-radius:8px;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="container mt-4">

<!-- LOGOUT -->
<a href="logout.php" class="logout">🚪 Logout</a>

<h2 class="text-center mb-4">🛡️ ADMIN DASHBOARD</h2>

<div class="card p-3">

<table class="table table-bordered text-center align-middle bg-white">

<tr class="table-primary">
    <th>Nama</th>
    <th>Lokasi</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php while($d = mysqli_fetch_array($data)) { 

// badge warna status
$warna = "secondary";

if($d['status']=="Belum Diproses") $warna="danger";
if($d['status']=="Diproses") $warna="warning";
if($d['status']=="Selesai") $warna="success";

?>

<tr>
    <td><?= $d['nama'] ?></td>
    <td><?= $d['lokasi'] ?></td>

    <td>
        <span class="badge bg-<?= $warna ?>">
            <?= $d['status'] ?>
        </span>
    </td>

    <td>

        <a class="btn btn-sm btn-danger"
           href="update_status.php?id=<?= $d['id'] ?>&status=Belum Diproses">
           Belum
        </a>

        <a class="btn btn-sm btn-warning"
           href="update_status.php?id=<?= $d['id'] ?>&status=Diproses">
           Proses
        </a>

        <a class="btn btn-sm btn-success"
           href="update_status.php?id=<?= $d['id'] ?>&status=Selesai">
           Selesai
        </a>

        <a class="btn btn-sm btn-dark"
           href="hapus.php?id=<?= $d['id'] ?>"
           onclick="return confirm('Yakin mau hapus?')">
           Hapus
        </a>

    </td>
</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>