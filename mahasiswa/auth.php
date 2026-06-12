<?php

session_start();

if(
    !isset($_SESSION['login']) ||
    $_SESSION['role'] != 'mahasiswa'
)
{
    header("Location: ../login.php");
    exit;
}