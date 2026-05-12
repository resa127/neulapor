<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Sistem Parkir & Pungli</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<script>
if (!localStorage.getItem("role")) {
    window.location.href = "login.html";
}
</script>

</head>

<body class="bg-light">

<div class="container mt-4">

<h3 class="text-center">🚨 Sistem Pelaporan Parkir & Pungli</h3>

<div class="text-end mb-2">
<button class="btn btn-dark btn-sm" onclick="logout()">Logout</button>
</div>

<!-- MAP -->
<div class="card p-3 mb-3">
<iframe width="100%" height="250"
src="https://www.google.com/maps?q=Aceh&output=embed"></iframe>
</div>

<!-- FORM -->
<div class="card p-4">

<form action="simpan.php" method="POST" enctype="multipart/form-data">

<input type="text" name="nama" class="form-control mb-2" placeholder="Nama">

<input type="text" name="lokasi" class="form-control mb-2" placeholder="Lokasi" required>

<input type="date" name="tanggal" class="form-control mb-2" required>

<select name="jenis" class="form-control mb-2">
<option>Parkir Liar</option>
<option>Pungutan Liar</option>
</select>

<textarea name="deskripsi" class="form-control mb-2" placeholder="Deskripsi"></textarea>

<input type="file" name="foto" class="form-control mb-2">

<button class="btn btn-danger w-100">Kirim</button>

</form>

</div>

</div>

<script src="script.js"></script>
</body>
</html>