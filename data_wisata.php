<?php
include "koneksi.php";

$data = mysqli_query($conn,"SELECT * FROM wisata");
?>

<h2>Data Wisata</h2>

<table border="1">

<tr>
<th>Nama</th>
<th>Lokasi</th>
<th>Harga</th>
<th>Foto</th>
</tr>

<?php while($d=mysqli_fetch_array($data)){ ?>

<tr>

<td><?php echo $d['nama_wisata']; ?></td>
<td><?php echo $d['lokasi']; ?></td>
<td><?php echo $d['harga']; ?></td>

<td>
<img src="upload/<?php echo $d['foto']; ?>" width="100">
</td>

</tr>

<?php } ?>

</table>