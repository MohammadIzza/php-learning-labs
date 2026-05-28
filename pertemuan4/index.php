<?php
    // FUNCTION

    // buit in function
    // user defined function
    echo date("l, d - M - Y ");
    // l = hari
    // d = tanggal hari
    // M = bulan
    // Y = tahun    
    echo '<br>';
    echo time();
    // UNIX Timestap / EPOCH Time
    // detik yang sudah berlalu sejak 1 januari 1970


    //  menggunakan function data dan time
    echo '<br>';
    echo date('l', time()+60*60*24*3); // untuk mencari 3 hari lagi dari sekarang hari apa
    echo '<br>';
    echo date('l, d - M - Y ', time()-60*60*24*3); // untuk mencari 3 hari kebelakang dari sekarang hari apa

    // mktime
    // membuat sendiri detik dari suatu waktu tanggal
    // parameter nya 7
    // jam, menit, detik, bulan, tangal, tahun
    echo '<br>';
    echo mktime(0,0,0,3,17,2004);
    echo '<br>';
    echo date('l, d - M - Y', mktime(0,0,0,3,17,2004));
    echo '<br>';

    // strtotime
    // format tanggal ke detik
    echo strtotime("17 march 2004");
    echo '<br>';
    echo date('l', strtotime("17 march 2004"));
    



    // USER-DEFINIED- FUNCTION
    echo "<br>";
    // membuat function sendiri
    function salam($waktu = " datang",$nama= " administrator"){
        return "selamat $waktu $nama";
    };

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Membuat Function</title>
</head>
<body>

    <h1><?php echo salam("siang","Mohammad Izza Hakiki");?></h1>
</body>
</html>
