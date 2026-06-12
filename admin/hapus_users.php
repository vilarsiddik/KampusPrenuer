<?php

include "auth.php";
include "../config/koneksi.php";

$id = (int)$_GET['id'];

mysqli_query(
$koneksi,
"DELETE FROM users
WHERE id='$id'
AND role='mahasiswa'"
);

header("Location: users.php");