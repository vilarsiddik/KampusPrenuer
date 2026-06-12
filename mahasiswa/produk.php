<?php

include "auth.php";
include "../config/koneksi.php";

$id_user = $_SESSION['id_user'];

$data = mysqli_query(
$koneksi,
"SELECT
produk.*,
kategori.nama_kategori
FROM produk
JOIN kategori
ON kategori.id = produk.kategori_id
WHERE user_id='$id_user'
ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>

<title>Produk Saya</title>
<link
rel="stylesheet"
href="../assets/css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h3>Produk Saya</h3>

<a
href="tambah_produk.php"
class="btn btn-success mb-3">

Tambah Produk

</a>

<table class="table table-bordered">

<thead>

<tr>

<th>No</th>
<th>Gambar</th>
<th>Produk</th>
<th>Kategori</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no = 1;

while($d=mysqli_fetch_assoc($data))
{
?>

<tr>

<td><?= $no++; ?></td>

<td>

<img
src="../uploads/<?= $d['gambar']; ?>"
width="100">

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
onclick="return confirm('Yakin?')">

Hapus

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>
<script src="../assets/js/script.js"></script>
</body>
</html>