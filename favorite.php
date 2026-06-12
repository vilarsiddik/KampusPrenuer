<?php

session_start();
include "config/koneksi.php";

if(!isset($_SESSION['login']))
{
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['id_user'];

$produk_id = (int)$_GET['id'];

$cek = mysqli_query(
$koneksi,
"SELECT * FROM favorit
WHERE user_id='$user_id'
AND produk_id='$produk_id'"
);

if(mysqli_num_rows($cek) == 0)
{
    mysqli_query(
    $koneksi,
    "INSERT INTO favorit
    (user_id,produk_id)
    VALUES
    ('$user_id','$produk_id')"
    );
}

header("Location:index.php");