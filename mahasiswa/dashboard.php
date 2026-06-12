<?php

include "auth.php";
include "../config/koneksi.php";

$id_user = $_SESSION['id_user'];

$data = mysqli_query(
$koneksi,
"
SELECT
produk.*,
kategori.nama_kategori
FROM produk

JOIN kategori
ON kategori.id = produk.kategori_id

WHERE produk.user_id='$id_user'

ORDER BY produk.id DESC
"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Kelola Produk</title>
<link
rel="stylesheet"
href="../assets/css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<div class="d-flex justify-content-between align-items-center mb-3">

<h2>

Kelola Produk Saya

</h2>

<div>

<a
href="../index.php"
class="btn btn-secondary">

Beranda

</a>

<a
href="tambah_produk.php"
class="btn btn-success">

Tambah Produk

</a>

</div>

</div>

<p>

Selamat datang,
<b><?= $_SESSION['nama']; ?></b>

</p>

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th width="5%">No</th>
<th width="15%">Gambar</th>
<th>Produk</th>
<th>Kategori</th>
<th width="20%">Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no = 1;

while($d = mysqli_fetch_assoc($data))
{
?>

<tr>

<td><?= $no++; ?></td>

<td>

<img
src="../uploads/<?= $d['gambar']; ?>"
width="100"
class="img-thumbnail">

</td>

<td>

<?= $d['nama_produk']; ?>

</td>

<td>

<?= $d['nama_kategori']; ?>

</td>

<td>

<a
href="edit_produk.php?id=<?= $d['id']; ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a
href="hapus_produk.php?id=<?= $d['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus produk ini?')">

Hapus

</a>

</td>

</tr>

<?php } ?>

<?php
if(mysqli_num_rows($data) == 0)
{
?>
<tr>

<td colspan="5" class="text-center">

Belum ada produk yang ditambahkan

</td>

</tr>
<?php } ?>

</tbody>

</table>

</div>
<script src="../assets/js/script.js"></script>
</body>
</html>