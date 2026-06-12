<?php

include "auth.php";
include "../config/koneksi.php";

$id = (int)$_GET['id'];

mysqli_query(
$koneksi,
"DELETE FROM kategori
WHERE id='$id'"
);

header("Location:kategori.php");