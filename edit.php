<?php
include "config/koneksi.php";

$id = $_GET['id'];
$data = $koneksi->prepare("SELECT * FROM transaksi_setrika WHERE id=?");
$data->execute([$id]);
$row = $data->fetch();

if (isset($_POST['update'])) {
    $paket = $_POST['paket'];
    $berat = $_POST['berat'];

    if ($paket == "A") $harga = 4000;
    elseif ($paket == "B") $harga = 7000;
    elseif ($paket == "C") $harga = 8000;
    else $harga = 14000;

    $total = $berat * $harga;

    $sql = "UPDATE transaksi_setrika SET
            nama_pelanggan=?, paket=?, berat=?, harga_per_kg=?, total_biaya=?, tanggal=?
            WHERE id=?";
    $stmt = $koneksi->prepare($sql);
    $stmt->execute([
        $_POST['nama'],
        $paket,
        $berat,
        $harga,
        $total,
        $_POST['tanggal'],
        $id
    ]);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Transaksi</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<h1>Edit Transaksi</h1>

<form method="post">
    <input type="text" name="nama" value="<?= $row['nama_pelanggan'] ?>" required>

    <select name="paket">
        <option value="A" <?= $row['paket']=="A"?"selected":"" ?>>Paket A</option>
        <option value="B" <?= $row['paket']=="B"?"selected":"" ?>>Paket B</option>
        <option value="C" <?= $row['paket']=="C"?"selected":"" ?>>Paket C</option>
        <option value="D" <?= $row['paket']=="D"?"selected":"" ?>>Paket D</option>
    </select>

    <input type="number" step="0.1" name="berat" value="<?= $row['berat'] ?>" required>
    <input type="date" name="tanggal" value="<?= $row['tanggal'] ?>" required>

    <input type="submit" name="update" value="Update">
</form>

</body>
</html>
