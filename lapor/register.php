<?php
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

// cek user sudah ada
$cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

if(mysqli_num_rows($cek) > 0){
    echo "<script>
        alert('Username sudah dipakai!');
        window.location.href='register.html';
    </script>";
    exit;
}

// simpan user baru
mysqli_query($conn,
"INSERT INTO users (username,password,role)
VALUES ('$username','$password','user')"
);

echo "<script>
    alert('Akun berhasil dibuat!');
    window.location.href='login.html';
</script>";
?>