<?php
try {
    $koneksi = new PDO(
        "mysql:host=localhost;dbname=db_setrika",
        "root",
        ""
    );
    $koneksi->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>
