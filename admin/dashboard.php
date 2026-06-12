<?php

include "auth.php";
include "../config/koneksi.php";

/*
|--------------------------------------------------------------------------
| Statistik
|--------------------------------------------------------------------------
*/

$total_mahasiswa = mysqli_num_rows(
    mysqli_query(
        $koneksi,
        "SELECT *
        FROM users
        WHERE role='mahasiswa'"
    )
);

$total_produk = mysqli_num_rows(
    mysqli_query(
        $koneksi,
        "SELECT *
        FROM produk"
    )
);

$total_kategori = mysqli_num_rows(
    mysqli_query(
        $koneksi,
        "SELECT *
        FROM kategori"
    )
);

$total_favorit = mysqli_num_rows(
    mysqli_query(
        $koneksi,
        "SELECT *
        FROM favorit"
    )
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard Admin</title>
<link
rel="stylesheet"
href="../assets/css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container-fluid">

<div class="row">

<div class="col-md-2">

<?php include "sidebar.php"; ?>

</div>

<div class="col-md-10">

<h2 class="mt-4">

Dashboard Admin

</h2>

<hr>

<div class="row">

<!-- MAHASISWA -->

<div class="col-md-3 mb-3">

<div class="card text-center shadow">

<div class="card-body">

<h5>Mahasiswa</h5>

<h2>

<?= $total_mahasiswa; ?>

</h2>

</div>

</div>

</div>

<!-- PRODUK -->

<div class="col-md-3 mb-3">

<div class="card text-center shadow">

<div class="card-body">

<h5>Produk</h5>

<h2>

<?= $total_produk; ?>

</h2>

</div>

</div>

</div>

<!-- KATEGORI -->

<div class="col-md-3 mb-3">

<div class="card text-center shadow">

<div class="card-body">

<h5>Kategori</h5>

<h2>

<?= $total_kategori; ?>

</h2>

</div>

</div>

</div>

<!-- FAVORIT -->

<div class="col-md-3 mb-3">

<div class="card text-center shadow">

<div class="card-body">

<h5>Favorit</h5>

<h2>

<?= $total_favorit; ?>

</h2>

</div>

</div>

</div>

</div>

<hr>

<h4>Selamat Datang, <?= $_SESSION['nama']; ?></h4>

<p>

Anda login sebagai Administrator KampusPreneur.

</p>

</div>

</div>

</div>
<script src="../assets/js/script.js"></script>
</body>
</html>