<?php

include "template/header.php";
include "template/navbar.php";

$id = (int)$_GET['id'];

$query = mysqli_query(
$koneksi,
"SELECT
produk.*,
users.nama,
kategori.nama_kategori

FROM produk

JOIN users
ON users.id=produk.user_id

JOIN kategori
ON kategori.id=produk.kategori_id

WHERE produk.id='$id'"
);

$data = mysqli_fetch_assoc($query);

if(!$data)
{
    die("Produk tidak ditemukan");
}
?>

<div class="container mt-5">

<div class="row">

<div class="col-md-5">

<img
src="uploads/<?= $data['gambar']; ?>"
class="img-fluid rounded">

</div>

<div class="col-md-7">

<h2>
<?= $data['nama_produk']; ?>
</h2>

<hr>

<p>

<b>Pemilik :</b>

<?= $data['nama']; ?>

</p>

<p>

<b>Kategori :</b>

<?= $data['nama_kategori']; ?>

</p>

<p>

<b>Kontak :</b>

<?= $data['kontak']; ?>

</p>

<p>

<b>Sosial Media :</b>

<?= nl2br(
$data['sosial_media']
); ?>

</p>

<p>

<b>Deskripsi :</b>

</p>

<p>

<?= nl2br(
$data['deskripsi']
); ?>

</p>

</div>

</div>

</div>

<?php include "template/footer.php"; ?>