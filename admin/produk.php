<?php

include "header.php";

$data = mysqli_query(
$koneksi,
"
SELECT
produk.*,
users.nama,
kategori.nama_kategori

FROM produk

JOIN users
ON users.id = produk.user_id

JOIN kategori
ON kategori.id = produk.kategori_id

ORDER BY produk.id DESC
"
);

?>

<div class="container-fluid">

<div class="row">

<div class="col-md-2">
<?php include "sidebar.php"; ?>
</div>

<div class="col-md-10">

<h3 class="mt-3">
Data Produk
</h3>

<table
id="produk"
class="table table-bordered table-striped">

<thead>

<tr>

<th>No</th>
<th>Gambar</th>
<th>Produk</th>
<th>Pemilik</th>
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
width="80">

</td>

<td>

<?= $d['nama_produk']; ?>

</td>

<td>

<?= $d['nama']; ?>

</td>

<td>

<?= $d['nama_kategori']; ?>

</td>

<td>

<a
href="../detail.php?id=<?= $d['id']; ?>"
target="_blank"
class="btn btn-info btn-sm">

Detail

</a>

<a
href="hapus_produk.php?id=<?= $d['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Hapus produk?')">

Hapus

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

<script>
$(document).ready(function(){
$('#produk').DataTable();
});
</script>