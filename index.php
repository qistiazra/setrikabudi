<?php
include "config/koneksi.php";
$data = $koneksi->query("SELECT * FROM transaksi_setrika");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Jasa Setrika Pak Budi</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<h1>Data Transaksi Setrika</h1>
<a href="tambah.php">+ Tambah Transaksi</a>

<table>
<tr>
    <th>No</th>
    <th>Pelanggan</th>
    <th>Paket</th>
    <th>Berat (Kg)</th>
    <th>Total</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>

<?php $no=1; foreach ($data as $row): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['nama_pelanggan'] ?></td>
    <td><?= $row['paket'] ?></td>
    <td><?= $row['berat'] ?></td>
    <td>Rp <?= number_format($row['total_biaya']) ?></td>
    <td><?= $row['tanggal'] ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id'] ?>">Edit</a>
        <a href="hapus.php?id=<?= $row['id'] ?>"
           onclick="return confirm('Hapus data?')">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

</body>
</html>
