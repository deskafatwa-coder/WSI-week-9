<h3>Data Produk</h3>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Nama Produk</th>
    <th>Harga</th>
    <th>Stok</th>
</tr>

<?php
$no = 1;
$query = mysqli_query($conn, "SELECT * FROM produk");

while ($row = mysqli_fetch_assoc($query)) {
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama_produk']; ?></td>
    <td><?= $row['harga']; ?></td>
    <td><?= $row['stok']; ?></td>
</tr>
<?php } ?>

</table>