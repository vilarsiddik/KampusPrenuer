<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">

<div class="container">

```
<!-- BRAND -->

<a class="navbar-brand fw-bold" href="index.php">

    KampusPreneur

</a>

<!-- TOGGLER -->

<button
    class="navbar-toggler"
    type="button"
    data-bs-toggle="collapse"
    data-bs-target="#navbarMain">

    <span class="navbar-toggler-icon"></span>

</button>

<!-- MENU -->

<div
class="collapse navbar-collapse"
id="navbarMain">

    <!-- LEFT MENU -->

    <ul class="navbar-nav me-auto">

        <li class="nav-item">

            <a
            class="nav-link"
            href="index.php">

            Home

            </a>

        </li>

        <!-- KATEGORI -->

        <li class="nav-item dropdown">

            <a
            class="nav-link dropdown-toggle"
            href="#"
            role="button"
            data-bs-toggle="dropdown">

            Kategori

            </a>

            <ul class="dropdown-menu">

                <li>

                    <a
                    class="dropdown-item"
                    href="index.php">

                    Semua Kategori

                    </a>

                </li>

                <li>
                    <hr class="dropdown-divider">
                </li>

                <?php

                $kategori = mysqli_query(
                    $koneksi,
                    "SELECT * FROM kategori
                    ORDER BY nama_kategori ASC"
                );

                while($k = mysqli_fetch_assoc($kategori))
                {
                ?>

                <li>

                    <a
                    class="dropdown-item"
                    href="index.php?kategori=<?= $k['id']; ?>">

                    <?= htmlspecialchars($k['nama_kategori']); ?>

                    </a>

                </li>

                <?php } ?>

            </ul>

        </li>

    </ul>

    <!-- CENTER TITLE -->

    <span
    class="navbar-text text-white fw-bold d-none d-lg-block">

       

    </span>

    <!-- RIGHT MENU -->

    <ul class="navbar-nav ms-auto">

        <?php if(isset($_SESSION['login'])){ ?>

            <!-- FAVORITE -->

            <li class="nav-item">

                <a
                class="nav-link"
                href="/kampuspreneur/favorit.php">

                <i class="fa-solid fa-heart text-light"></i>

                Favorit

                </a>

            </li>

            <!-- DASHBOARD -->

            <?php if($_SESSION['role'] == 'mahasiswa'){ ?>

            

            <li class="nav-item">

                <a
                class="nav-link"
                href="/kampuspreneur/mahasiswa/tambah_produk.php">

                Tambah Produk

                </a>

            </li>

            <?php } ?>

            <!-- USER -->

            <li class="nav-item dropdown">

                <a
                    class="nav-link dropdown-toggle"
                    href="#"
                    role="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">

                <span>
                    <i class="fa-solid fa-user"></i>
                    <?= htmlspecialchars($_SESSION['nama']); ?>
                </span>

                </a>

                <ul class="dropdown-menu dropdown-menu-end">

                    <?php if($_SESSION['role'] == 'mahasiswa'){ ?>

                    <li>

                        <a
                        class="dropdown-item"
                        href="/kampuspreneur/mahasiswa/dashboard.php">

                        Kelola Produk

                        </a>

                    </li>
                    <li>

                <a
                        class="dropdown-item"
                        href="/kampuspreneur/mahasiswa/ganti_password.php">

                        Ganti Password

                </a>

                    </li>

                    <?php } ?>

                    <li>

                        <a
                        class="dropdown-item text-danger"
                        href="/kampuspreneur/logout.php">

                        Logout

                        </a>

                    </li>

                </ul>

            </li>

        <?php }else{ ?>

            <!-- LOGIN -->

            <li class="nav-item">

                <a
                class="nav-link"
                href="/kampuspreneur/login.php">

                Login

                </a>

            </li>

            <!-- REGISTER -->

            <li class="nav-item">

                <a
                class="nav-link"
                href="/kampuspreneur/register.php">

                Register

                </a>

            </li>

            <!-- ADMIN -->

            <li class="nav-item">

                <a
                class="btn btn-warning btn-sm ms-3"
                href="/kampuspreneur/admin/login.php">

                Admin

                </a>

            </li>

        <?php } ?>

    </ul>

</div>
```

</div>

</nav>
