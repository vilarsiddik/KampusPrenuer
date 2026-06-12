<?php

include "template/header.php";
include "template/navbar.php";

if(!isset($_SESSION['login']))
{
    header("Location:login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

$query = mysqli_query(
$koneksi,
"SELECT
produk.*

FROM favorit

JOIN produk
ON produk.id=favorit.produk_id

WHERE favorit.user_id='$id_user'"
);
?>

<div class="container mt-4">

<h3>Produk Favorit</h3>

<div class="row">

<?php while($p=mysqli_fetch_assoc($query)){ ?>

<div class="col-md-4 mb-3">

<div class="card">

<img
src="uploads/<?= $p['gambar']; ?>"
height="250"
style="object-fit:cover;">

<div class="card-body">

<h5>
<?= $p['nama_produk']; ?>
</h5>

<a
href="detail.php?id=<?= $p['id']; ?>"
class="btn btn-primary">

Detail

</a>

<a
href="hapus_favorite.php?id=<?= $p['id']; ?>"
class="btn btn-danger">

Hapus

</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>