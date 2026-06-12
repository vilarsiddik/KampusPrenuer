<?php

include "template/header.php";
include "template/navbar.php";

/*
|--------------------------------------------------------------------------
| SEARCH & FILTER
|--------------------------------------------------------------------------
*/

$search = mysqli_real_escape_string(
    $koneksi,
    $_GET['search'] ?? ''
);

$kategori = (int)($_GET['kategori'] ?? 0);


$query = "

SELECT
    produk.*,
    users.nama,
    kategori.nama_kategori

FROM produk

JOIN users
ON users.id = produk.user_id

JOIN kategori
ON kategori.id = produk.kategori_id

WHERE 1=1

";

if($search != '')
{
    $query .= "
    AND produk.nama_produk
    LIKE '%$search%'
    ";
}

if($kategori > 0)
{
    $query .= "
    AND produk.kategori_id = '$kategori'
    ";
}

$query .= "
ORDER BY produk.id DESC
";

$produk = mysqli_query($koneksi,$query);

?>

<div class="container mt-4">

<!-- SEARCH -->

<form method="GET" class="mb-4">

    <div class="row">

        <div class="col-md-10">

            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Cari Produk..."
                value="<?= htmlspecialchars($search); ?>">

        </div>

        <div class="col-md-2">

            <button
                type="submit"
                class="btn btn-primary w-100">

                Cari

            </button>

        </div>

    </div>

</form>

<!-- LIST PRODUK -->

<div class="row">

<?php while($p = mysqli_fetch_assoc($produk)){ ?>

    <div class="col-md-4 mb-4">

        <div class="card shadow border-0 h-100">

            <!-- GAMBAR -->

            <div
                style="
                height:250px;
                overflow:hidden;
                ">

                <img
                    src="uploads/<?= $p['gambar']; ?>"
                    class="w-100 h-100"
                    style="object-fit:cover;">

            </div>

            <!-- BODY -->

            <div class="card-body">

                <span class="badge bg-success">

                    <?= $p['nama_kategori']; ?>

                </span>

                <h5 class="mt-2">

                    <?= $p['nama_produk']; ?>

                </h5>

                <small class="text-muted">

                    Oleh:
                    <?= $p['nama']; ?>

                </small>

                <p class="mt-2 text-muted">

                    <?= substr(
                        strip_tags($p['deskripsi']),
                        0,
                        100
                    ); ?>

                  

                </p>

                <div
                class="d-flex
                justify-content-between
                align-items-center">

                    <a
                    href="detail.php?id=<?= $p['id']; ?>"
                    class="btn btn-primary">

                    Detail

                    </a>

                    <?php
                    if(isset($_SESSION['login']))
                    {

                        $cek = mysqli_query(
                            $koneksi,
                            "SELECT *
                            FROM favorit
                            WHERE user_id='".$_SESSION['id_user']."'
                            AND produk_id='".$p['id']."'"
                        );

                        if(mysqli_num_rows($cek) > 0)
                        {
                    ?>

                        <a
                        href="hapus_favorite.php?id=<?= $p['id']; ?>"
                        class="text-danger">

                        <i class="fa-solid fa-heart fa-2x"></i>

                        </a>

                    <?php
                        }
                        else
                        {
                    ?>

                        <a
                        href="favorite.php?id=<?= $p['id']; ?>"
                        class="text-secondary">

                        <i class="fa-regular fa-heart fa-2x"></i>

                        </a>

                    <?php
                        }
                    }
                    ?>

                </div>

            </div>

        </div>

    </div>

<?php } ?>

</div>


</div>

<?php
include "template/footer.php";
?>
