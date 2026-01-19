<?php
include "config/koneksi.php";

$id = $_GET['id'];
$stmt = $koneksi->prepare("DELETE FROM transaksi_setrika WHERE id=?");
$stmt->execute([$id]);

header("Location: index.php");
