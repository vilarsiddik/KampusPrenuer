<?php

include "auth.php";
include "../config/koneksi.php";

$id = (int)$_GET['id'];

$user = $_SESSION['id_user'];

$cek = mysqli_query(
$koneksi,
"SELECT * FROM produk
WHERE id='$id'
AND user_id='$user'"
);

if(mysqli_num_rows($cek) > 0)
{
    mysqli_query(
        $koneksi,
        "DELETE FROM produk
        WHERE id='$id'"
    );
}

header("Location: produk_saya.php");