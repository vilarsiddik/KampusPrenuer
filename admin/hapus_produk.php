<?php

include "auth.php";
include "../config/koneksi.php";

$id = (int)$_GET['id'];

$cek = mysqli_query(
$koneksi,
"SELECT * FROM produk
WHERE id='$id'"
);

$data = mysqli_fetch_assoc($cek);

if($data)
{
    if(
    file_exists(
    "../uploads/".$data['gambar']
    ))
    {
        unlink(
        "../uploads/".$data['gambar']
        );
    }

    mysqli_query(
    $koneksi,
    "DELETE FROM produk
    WHERE id='$id'"
    );
}

header("Location: produk.php");