<?php

include "auth.php";
include "../config/koneksi.php";

if(isset($_POST['simpan']))
{
    $user_id = $_SESSION['id_user'];

    $nama_produk = mysqli_real_escape_string(
        $koneksi,
        $_POST['nama_produk']
    );

    $kategori_id = $_POST['kategori'];

    $deskripsi = mysqli_real_escape_string(
        $koneksi,
        $_POST['deskripsi']
    );

    $kontak = mysqli_real_escape_string(
        $koneksi,
        $_POST['kontak']
    );

    $sosial_media = mysqli_real_escape_string(
        $koneksi,
        $_POST['sosial_media']
    );

    $allowed = ['jpg','jpeg','png','webp'];

$ext = strtolower(
    pathinfo(
        $_FILES['gambar']['name'],
        PATHINFO_EXTENSION
    )
);

if(!in_array($ext,$allowed))
{
    die("Format gambar tidak didukung");
}

if($_FILES['gambar']['size'] > 15728640)
{
    die("Ukuran maksimal 15MB");
}
$gambar = time() . "_" . rand(1000,9999) . "." . $ext;

$tmp = $_FILES['gambar']['tmp_name'];

move_uploaded_file(
    $tmp,
    "../uploads/".$gambar
);

    mysqli_query(
        $koneksi,
        "INSERT INTO produk
        (
        user_id,
        kategori_id,
        nama_produk,
        gambar,
        deskripsi,
        kontak,
        sosial_media
        )
        VALUES
        (
        '$user_id',
        '$kategori_id',
        '$nama_produk',
        '$gambar',
        '$deskripsi',
        '$kontak',
        '$sosial_media'
        )"
    );

    header("Location: produk.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Produk</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"rel="stylesheet">
</head>

<body>

<div class="container page-form">

<div class="card form-card">

<div class="form-header">

<h3>
Tambah Produk
</h3>

<p class="mb-0">
Promosikan usaha Anda kepada seluruh civitas kampus
</p>

</div>

<div class="form-body">

<form
method="POST"
enctype="multipart/form-data">

<div class="mb-3">

<label>Pemilik</label>

<input
type="text"
class="form-control"
value="<?= $_SESSION['nama']; ?>"
readonly>

</div>

<div class="mb-3">

<label>Nama Produk</label>

<input
type="text"
name="nama_produk"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Kategori</label>

<select
name="kategori"
class="form-control"
required>

<option value="">
Pilih Kategori
</option>

<?php

$kategori = mysqli_query(
$koneksi,
"SELECT * FROM kategori"
);

while($k=mysqli_fetch_assoc($kategori))
{
?>

<option value="<?= $k['id']; ?>">

<?= $k['nama_kategori']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Gambar Produk</label>

<input
type="file"
name="gambar"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Deskripsi</label>

<textarea
name="deskripsi"
class="form-control"
rows="5"
required></textarea>

</div>

<div class="mb-3">

<label>Kontak</label>

<input
type="text"
name="kontak"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Sosial Media</label>

<textarea
name="sosial_media"
class="form-control"
rows="3"></textarea>

</div>

<div class="form-action">

<button
type="submit"
name="simpan"
class="btn btn-save">
<i class="bi bi-check-circle"></i>
Simpan Produk

</button>

<a
href="../index.php"
class="btn btn-outline-secondary btn-back">

Kembali

</a>

</div>

</form>

</div>

</div>
</div>
<script src="../assets/js/script.js"></script>
</body>
</html>