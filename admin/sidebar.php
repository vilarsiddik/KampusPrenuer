<div
class="bg-dark text-white p-3"
style="min-height:100vh;">

<h4>KampusPreneur</h4>

<hr>

<p>

Login Sebagai :

<br>

<b>
<?= $_SESSION['nama']; ?>
</b>

</p>

<hr>

<ul class="nav flex-column">

<li class="nav-item">

<a
class="nav-link text-white"
href="dashboard.php">

Dashboard

</a>

</li>

<li class="nav-item">

<a
class="nav-link text-white"
href="kategori.php">

Kategori

</a>

</li>

<li class="nav-item">

<a
class="nav-link text-white"
href="produk.php">

Produk

</a>

</li>

<li class="nav-item">

<a
class="nav-link text-white"
href="users.php">

Mahasiswa

</a>

</li>

<li class="nav-item">

<a
class="nav-link text-danger"
href="../logout.php">

Logout

</a>

</li>

</ul>

</div>