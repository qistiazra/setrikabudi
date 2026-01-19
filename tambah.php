<?php
include "config/koneksi.php";

if (isset($_POST['simpan'])) {
    $paket = $_POST['paket'];
    $berat = $_POST['berat'];

    // Penentuan harga
    if ($paket == "A") {
        $harga = 4000;
    } elseif ($paket == "B") {
        $harga = 7000;
    } elseif ($paket == "C") {
        $harga = 8000;
    } elseif ($paket == "D") {
        $harga = 14000;
    } else

    $total = $berat * $harga;

    $sql = "INSERT INTO transaksi_setrika 
            (nama_pelanggan, paket, berat, harga_per_kg, total_biaya, tanggal)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $koneksi->prepare($sql);
    $stmt->execute([
        $_POST['nama'],
        $paket,
        $berat,
        $harga,
        $total,
        $_POST['tanggal']
    ]);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Transaksi</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<h1>Tambah Transaksi Setrika</h1>

<form method="post">
    <input type="text" name="nama" placeholder="Nama Pelanggan" required>

    <select name="paket" required>
        <option value="">-- Pilih Paket --</option>
        <option value="A">Paket A Reguler (4.000/kg)</option>
        <option value="B">Paket B Sensitif (7.000/kg)</option>
        <option value="C">Paket C express (8.000/kg)</option>
        <option value="D">Paket D super express (14.000/kg)</option>
        <option value="D">Paket Dodol (100.000/kg)</option>
    </select>

    <input type="number" step="0.1" name="berat" placeholder="Berat (Kg)" required>
    <input type="date" name="tanggal" required>

    <input type="submit" name="simpan" value="Simpan">
</form>

</body>
</html>
