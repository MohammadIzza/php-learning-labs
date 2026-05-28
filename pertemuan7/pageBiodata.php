<?php
// CEK apakah ada data di variabel Super Globa $_GET
if (
    !isset($_GET["nama"]) ||
    !isset($_GET["alamat"]) ||
    !isset($_GET["omset"]) ||
    !isset($_GET["gambar"]) ||
    !isset($_GET["karyawan"])
) {
    header("Location:variabelGet.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luwes Mall</title>
</head>

<body style="text-align:center;">
    <h1><?= $_GET["nama"]; ?></h1>
    <ul style="list-style:none; text-align:center;">
        <li>
            <img style="max-width: 500px;" src="img/<?= $_GET["gambar"]; ?>" alt="<?= $_GET["gambar"]; ?>">
        </li>
        <li>Nama = <?= $_GET["nama"]; ?></li>
        <li>Alamat = <?= $_GET["alamat"]; ?></li>
        <li>Omset Penjualan = <?= $_GET["omset"]; ?></li>
        <li>Karyawan = <?= $_GET["karyawan"]; ?></li>
    </ul>
    <h3><a href="variabelGet.php">Kembali ke halaman Utama</a></h3>
</body>

</html>