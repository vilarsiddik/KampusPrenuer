<?php

include "auth.php";
include "../config/koneksi.php";

if(isset($_POST['simpan']))
{
    $nama_kategori = mysqli_real_escape_string(
        $koneksi,
        $_POST['nama_kategori']
    );

    mysqli_query(
        $koneksi,
        "INSERT INTO kategori(nama_kategori)
        VALUES('$nama_kategori')"
    );

    header("Location: kategori.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Data Kategori</title>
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

<h3 class="mt-4">Data Kategori</h3>

<hr>

<form method="POST" class="mb-4">

<div class="row">

<div class="col-md-10">

<input
type="text"
name="nama_kategori"
class="form-control"
placeholder="Nama Kategori"
required>

</div>

<div class="col-md-2">

<button
name="simpan"
class="btn btn-success w-100">

Tambah

</button>

</div>

</div>

</form>

<table class="table table-bordered">

<thead>

<tr>

<th width="10%">No</th>
<th>Nama Kategori</th>
<th width="20%">Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no = 1;

$data = mysqli_query(
    $koneksi,
    "SELECT *
    FROM kategori
    ORDER BY id DESC"
);

while($k = mysqli_fetch_assoc($data))
{
?>

<tr>

<td><?= $no++; ?></td>

<td><?= $k['nama_kategori']; ?></td>

<td>

<a
href="edit_kategori.php?id=<?= $k['id']; ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a
href="hapus_kategori.php?id=<?= $k['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin hapus?')">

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
<script src="../assets/js/script.js"></script>
</body>
</html>