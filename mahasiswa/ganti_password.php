<?php

include "auth.php";
include "../config/koneksi.php";

$success = "";
$error = "";

if(isset($_POST['ubah']))
{
    $id_user = $_SESSION['id_user'];

    $password_lama = $_POST['password_lama'];

    $password_baru = $_POST['password_baru'];

    $konfirmasi = $_POST['konfirmasi'];

    $query = mysqli_query(
        $koneksi,
        "SELECT * FROM users
        WHERE id='$id_user'"
    );

    $user = mysqli_fetch_assoc($query);

    if(!password_verify(
    $password_lama,
    $user['password']
))
{
    $error = "Password lama tidak sesuai";
}
elseif(strlen($password_baru) < 8)
{
    $error = "Password minimal 8 karakter";
}
elseif($password_baru != $konfirmasi)
{
    $error = "Konfirmasi password tidak cocok";
}
else
{
    $password_hash = password_hash(
        $password_baru,
        PASSWORD_DEFAULT
    );

    mysqli_query(
        $koneksi,
        "UPDATE users SET
        password='$password_hash'
        WHERE id='$id_user'"
    );

    $success = "Password berhasil diubah";
}
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Ganti Password</title>

<link rel="stylesheet"
href="../assets/css/style.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="password-page">

<div class="password-card">

<div class="password-header">

<i class="fa-solid fa-lock"></i>

<h3>Ganti Password</h3>

<p>
Jaga keamanan akun Anda dengan password yang kuat
</p>

</div>

<div class="password-body">

<?php if($error != ""){ ?>

<div class="alert alert-danger">

<?= $error; ?>

</div>

<?php } ?>

<?php if($success != ""){ ?>

<div class="alert alert-success">

<?= $success; ?>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label>Password Lama</label>

<input
type="password"
name="password_lama"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Password Baru</label>

<input
type="password"
name="password_baru"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Konfirmasi Password Baru</label>

<input
type="password"
name="konfirmasi"
class="form-control"
required>

</div>

<div class="d-flex gap-2">

<button
type="submit"
name="ubah"
class="btn btn-save">

Simpan Password

</button>

<a
href="dashboard.php"
class="btn btn-outline-secondary">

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