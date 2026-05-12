<?php
include "koneksi.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM parkiraceh WHERE id=$id");

header("Location: admin.php");
?>