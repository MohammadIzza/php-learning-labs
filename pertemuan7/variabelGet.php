<?php
// variabel super global
// variabel global milik php
// merupakan array asosiative
// $superGlobal = ["$_GET", "$_POST", "$_REQUEST", "$_SESSION", "$_COOKIE", "$_SERVER", "$_ENV"];

function mengeluarkanSuperGlobal() {}

// var_dump($_GET);
echo"<br>";
echo"<br>";
// var_dump($_POST);
echo "<br>";   
echo "<br>";   
// var_dump($_REQUEST);
echo"<br>";
echo"<br>";
// var_dump($_SERVER);
echo "<br>";
echo "<br>";

// echo $_SERVER["SERVER_SOFTWARE"];

// BELAJAR GET DAN POST 
echo "<br>";
echo "<br>";
// cara manual
// $_GET ["nama"] = "Mohammad Izza Hakiki";
// cara lebih praktis dengan melalui link
// ketik ? dikuti key dan value
// contoh http://localhost/latihanphp/pertemuan7/variabelSuperGlobal.php?nama=Mohammad Izza Hakiki
// cara menambakan array ke dalamnya dengan mengetikkan &



// 
// var_dump($_GET);

$tokoROti= [
    [
        "nama"=> "Kurnia Roti",
        "alamat"=> "jalan pemuda",
        "omset"=> 10000000,
        "karyawan"=> 10,
        "gambar"=> "kurnia.jpg",
    ],
    [
        "nama"=> "Alfin Swalayan",
        "alamat"=> "jalal borneo",
        "omset"=> 20000000,
        "karyawan"=> 20,
        "gambar"=>"alfim.jpg",
    ],
    [
        "nama"=> "Luwes Mall",
        "alamat"=> "jalan bangkle",
        "omset"=> 50000000,
        "karyawan"=> 40,
        "gambar"=>"luwes.jpg",
    ]
    ]



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>


</head>

<body>
    <h1>Variabel Super Global</h1>
    <p>metode request $_GET adalah metode penngiriman data melalui url dan data tersebut dapat diambil atau ditangkap oleh variabel super globat $_GET['key']</p>
    <ul style="list-style: none;">
        <?php foreach( $tokoROti as $toko ) : ?>
            <li>
                <a href="pageBiodata.php?nama=<?= $toko['nama'] ?>&alamat=<?= $toko["alamat"]?>&omset=<?=$toko["omset"] ?>&karyawan=<?=$toko["karyawan"]?>&gambar=<?= $toko["gambar"]?> " target="_blank" ><?= $toko['nama'] ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</body>

</html>