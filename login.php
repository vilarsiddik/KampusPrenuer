<?php

session_start();

include "config/koneksi.php";

$error = "";

if(isset($_POST['login']))
{

$email = mysqli_real_escape_string(
    $koneksi,
    $_POST['email']
);

$password = $_POST['password'];

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM users
    WHERE email='$email'
    AND role='mahasiswa'"
);

$user = mysqli_fetch_assoc($query);

if($user)
{
    if(
        password_verify(
            $password,
            $user['password']
        )
    )
    {

        $_SESSION['login'] = true;

        $_SESSION['id_user'] =
        $user['id'];

        $_SESSION['nama'] =
        $user['nama'];

        $_SESSION['role'] =
        $user['role'];

        header(
            "Location: index.php"
        );

        exit;
    }
}

$error =
"Email atau Password salah";

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login Mahasiswa</title>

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

.login-card{

    width:100%;
    max-width:450px;

    border:none;
    border-radius:20px;

    overflow:hidden;

    box-shadow:
    0 15px 40px rgba(0,0,0,.2);
}

.login-header{

    background:#111827;

    color:white;

    text-align:center;

    padding:25px;
}

.login-header i{

    font-size:50px;
    margin-bottom:10px;

    color:#14B8A6;
}

.btn-login{

    background:#14B8A6;
    border:none;
}

.btn-login:hover{

    background:#0F766E;
}

.form-control{

    height:50px;
    border-radius:10px;
}

.back-home{

    text-decoration:none;
}

</style>

</head>

<body>

<div class="card login-card">

<div class="login-header">

<i class="fa-solid fa-user-graduate"></i>

<h3>KampusPreneur</h3>

<p class="mb-0">

Login Mahasiswa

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
name="login"
class="btn btn-login text-white w-100">

<i class="fa-solid fa-right-to-bracket"></i>

Login

</button>

</form>

<div class="text-center mt-3">

<a
href="index.php"
class="back-home">

← Kembali ke Beranda

</a>

</div>

</div>

</div>

</body>
</html>