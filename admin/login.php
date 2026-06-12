<?php

session_start();

include "../config/koneksi.php";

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
        AND role='admin'"
    );

    $admin = mysqli_fetch_assoc($query);

    if($admin)
    {
        if(
            password_verify(
                $password,
                $admin['password']
            )
        )
        {

            $_SESSION['login'] = true;
            $_SESSION['id_user'] = $admin['id'];
            $_SESSION['nama'] = $admin['nama'];
            $_SESSION['role'] = 'admin';

            header("Location: dashboard.php");
            exit;
        }
    }

    $error = "Email atau Password Salah";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login Admin</title>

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
#0F172A,
#1E293B
);

min-height:100vh;

display:flex;
justify-content:center;
align-items:center;

font-family:'Poppins',sans-serif;

}

.admin-card{

width:100%;
max-width:450px;

border:none;
border-radius:20px;

overflow:hidden;

box-shadow:
0 15px 40px rgba(0,0,0,.25);

}

.admin-header{

background:#111827;

color:white;

text-align:center;

padding:25px;

}

.admin-header i{

font-size:55px;

color:#F59E0B;

margin-bottom:10px;

}

.admin-header h3{

font-weight:700;

margin-bottom:5px;

}

.form-control{

height:50px;

border-radius:10px;

}

.btn-admin{

background:#F59E0B;

border:none;

height:50px;

font-weight:600;

color:white;

}

.btn-admin:hover{

background:#D97706;
color:white;

}

.back-home{

text-decoration:none;

}

</style>

</head>

<body>

<div class="card admin-card">

<div class="admin-header">

<i class="fa-solid fa-user-shield"></i>

<h3>Admin KampusPreneur</h3>

<p class="mb-0">

Panel Administrator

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

<label>Email Admin</label>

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
class="btn btn-admin w-100">

<i class="fa-solid fa-right-to-bracket"></i>

Login Admin

</button>

</form>

<div class="text-center mt-3">

<a
href="../index.php"
class="back-home">

← Kembali ke Beranda

</a>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>