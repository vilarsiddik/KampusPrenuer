<?php

include "config/koneksi.php";

$error = "";

if(isset($_POST['register']))
{

$nama = htmlspecialchars($_POST['nama']);

$email = htmlspecialchars($_POST['email']);

$password = password_hash(
$_POST['password'],
PASSWORD_DEFAULT
);

$cek = mysqli_query(
$koneksi,
"SELECT *
FROM users
WHERE email='$email'"
);

if(mysqli_num_rows($cek) > 0)
{
    $error = "Email sudah digunakan";
}
else
{

mysqli_query(
$koneksi,
"INSERT INTO users
(
nama,
email,
password,
role
)
VALUES
(
'$nama',
'$email',
'$password',
'mahasiswa'
)"
);

header("Location: login.php");
exit;

}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Register Mahasiswa</title>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
rel="stylesheet">

<style>

body{

background:
linear-gradient(
135deg,
#111827,
#1F2937
);

min-height:100vh;

display:flex;
justify-content:center;
align-items:center;

font-family:'Poppins',sans-serif;

}

.register-card{

width:100%;
max-width:500px;

border:none;
border-radius:20px;

overflow:hidden;

box-shadow:
0 15px 40px rgba(0,0,0,.2);

}

.register-header{

background:#111827;

color:white;

text-align:center;

padding:25px;

}

.register-header i{

font-size:50px;

margin-bottom:10px;

color:#14B8A6;

}

.form-control{

height:50px;

border-radius:10px;

}

.btn-register{

background:#14B8A6;

border:none;

height:50px;

}

.btn-register:hover{

background:#0F766E;

}

.link-login{

text-decoration:none;

}

</style>

</head>

<body>

<div class="card register-card">

<div class="register-header">

<i class="fa-solid fa-user-plus"></i>

<h3>KampusPreneur</h3>

<p class="mb-0">

Daftar Akun Mahasiswa

</p>

</div>

<div class="card-body p-4">

<?php if($error != ""){ ?>

<div class="alert alert-danger">

<?= $error; ?>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label>Nama Lengkap</label>

<input
type="text"
name="nama"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<button
type="submit"
name="register"
class="btn btn-register text-white w-100">

<i class="fa-solid fa-user-check"></i>

Daftar Sekarang

</button>

</form>

<div class="text-center mt-3">

Sudah punya akun?

<a
href="login.php"
class="link-login">

Login Disini

</a>

</div>

<div class="text-center mt-2">

<a
href="index.php"
class="text-decoration-none">

← Kembali ke Beranda

</a>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>