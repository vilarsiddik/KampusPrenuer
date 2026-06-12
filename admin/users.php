<?php

include "header.php";

$data = mysqli_query(
$koneksi,
"
SELECT *
FROM users
WHERE role='mahasiswa'
ORDER BY id DESC
"
);

?>

<div class="container-fluid">

<div class="row">

<div class="col-md-2">
<?php include "sidebar.php"; ?>
</div>

<div class="col-md-10">

<h3 class="mt-3">
Data Mahasiswa
</h3>

<table
id="users"
class="table table-bordered">

<thead>

<tr>

<th>No</th>
<th>Nama</th>
<th>Email</th>
<th>Jumlah Produk</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($u=mysqli_fetch_assoc($data))
{

$total_produk =
mysqli_num_rows(
mysqli_query(
$koneksi,
"SELECT *
FROM produk
WHERE user_id='".$u['id']."'"
)
);

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $u['nama']; ?></td>

<td><?= $u['email']; ?></td>

<td><?= $total_produk; ?></td>

<td>

<a
href="hapus_user.php?id=<?= $u['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Hapus user?')">

Hapus

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

<script>
$(document).ready(function(){
$('#users').DataTable();
});
</script>