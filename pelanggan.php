<h3>Data Pelanggan</h3>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Alamat</th>
    <th>No HP</th>
</tr>

<?php
$no = 1;
$query = mysqli_query($conn, "SELECT * FROM pelanggan");

while ($row = mysqli_fetch_assoc($query)) {
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['alamat']; ?></td>
    <td><?= $row['no_hp']; ?></td>
</tr>
<?php } ?>

</table>