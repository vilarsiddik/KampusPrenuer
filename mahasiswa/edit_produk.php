<?php

include "auth.php";
include "../config/koneksi.php";

$id = (int)$_GET['id'];

$user_id = $_SESSION['id_user'];

$data = mysqli_query(
$koneksi,
"SELECT * FROM produk
WHERE id='$id'
AND user_id='$user_id'"
);

$produk = mysqli_fetch_assoc($data);

if(!$produk)
{
    die("Produk tidak ditemukan");
}

if(isset($_POST['update']))
{
    $nama_produk = mysqli_real_escape_string(
        $koneksi,
        $_POST['nama_produk']
    );

    $kategori = $_POST['kategori'];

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

    if($_FILES['gambar']['name'] != '')
    {
        $ext = strtolower(
            pathinfo(
                $_FILES['gambar']['name'],
                PATHINFO_EXTENSION
            )
        );

        $gambar =
        time().
        rand(1000,9999).
        ".".
        $ext;

        move_uploaded_file(
            $_FILES['gambar']['tmp_name'],
            "../uploads/".$gambar
        );

        if(file_exists(
            "../uploads/".$produk['gambar']
        ))
        {
            unlink(
                "../uploads/".$produk['gambar']
            );
        }

        mysqli_query(
            $koneksi,
            "UPDATE produk SET

            kategori_id='$kategori',
            nama_produk='$nama_produk',
            gambar='$gambar',
            deskripsi='$deskripsi',
            kontak='$kontak',
            sosial_media='$sosial_media'

            WHERE id='$id'"
        );
    }
    else
    {
        mysqli_query(
            $koneksi,
            "UPDATE produk SET

            kategori_id='$kategori',
            nama_produk='$nama_produk',
            deskripsi='$deskripsi',
            kontak='$kontak',
            sosial_media='$sosial_media'

            WHERE id='$id'"
        );
    }

    header("Location: tambah_produk.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Produk</title>
<link
rel="stylesheet"
href="../assets/css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h3>Edit Produk</h3>

<form
method="POST"
enctype="multipart/form-data">

<div class="mb-3">

<label>Nama Produk</label>

<input
type="text"
name="nama_produk"
class="form-control"
value="<?= $produk['nama_produk']; ?>"
required>

</div>

<div class="mb-3">

<label>Kategori</label>

<select
name="kategori"
class="form-control">

<?php

$kategori = mysqli_query(
$koneksi,
"SELECT * FROM kategori"
);

while($k=mysqli_fetch_assoc($kategori))
{
?>

<option
value="<?= $k['id']; ?>"
<?= $produk['kategori_id']==$k['id']
? 'selected' : ''; ?>>

<?= $k['nama_kategori']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Gambar Lama</label><br>

<img
src="../uploads/<?= $produk['gambar']; ?>"
width="150">

</div>

<div class="mb-3">

<label>Ganti Gambar</label>

<input
type="file"
name="gambar"
class="form-control">

</div>

<div class="mb-3">

<label>Deskripsi</label>

<textarea
name="deskripsi"
class="form-control"
rows="5"><?= $produk['deskripsi']; ?></textarea>

</div>

<div class="mb-3">

<label>Kontak</label>

<input
type="text"
name="kontak"
class="form-control"
value="<?= $produk['kontak']; ?>">

</div>

<div class="mb-3">

<label>Sosial Media</label>

<textarea
name="sosial_media"
class="form-control"><?= $produk['sosial_media']; ?></textarea>

</div>

<button
name="update"
class="btn btn-primary">

Update Produk

</button>

</form>

</div>
<script src="../assets/js/script.js"></script>
</body>
</html>