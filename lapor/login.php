<?php
session_start();
include "koneksi.php";

// cek method biar aman
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: login.html");
    exit;
}

// ambil input (aman dari undefined error)
$username = isset($_POST['username']) ? $_POST['username'] : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

// query user
$data = mysqli_query($conn,
"SELECT * FROM users 
WHERE username='$username' AND password='$password'"
);

$row = mysqli_fetch_array($data);

// jika login berhasil
if ($row) {

    // simpan session (PRO LEVEL)
    $_SESSION['role'] = $row['role'];
    $_SESSION['username'] = $row['username'];

    // redirect sesuai role
    if ($row['role'] == "admin") {

        header("Location: admin.php");
        exit;

    } else {

        header("Location: user.php");
        exit;

    }

} else {

    // login gagal (lebih smooth UI)
    echo "<script>
        alert('❌ Login gagal! Username atau password salah');
        window.location.href='login.html';
    </script>";
}
?>