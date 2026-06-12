<?php

session_start();

include "config/koneksi.php";

$user_id = $_SESSION['id_user'];

$produk_id = (int)$_GET['id'];

mysqli_query(
$koneksi,
"DELETE FROM favorit
WHERE user_id='$user_id'
AND produk_id='$produk_id'"
);

header("Location:favorit.php");