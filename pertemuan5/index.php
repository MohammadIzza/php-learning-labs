<?php
    $mahasiswa = [
        ["Mohammad Izza Hakiki",24060123140139,"Blora", 4.0],
        ["Karindra Rafi Linux",60123140139,"Semarang", 4.0],
        ["Almas Izhar",6012319012,"Jakarta", 4.0],
        ["Muhammad Reizi Aziz",60124563245,"Bandung", 4.0],
        ["Arjun Nafi",601258292112,"Jepara", 4.0],

    ];

    $mahasiswa2 = ['Mohammad Izza Hakiki', "karindra Rafi Linux", "Almas Izhar", "Arjun Nafi Mahardika","Reiki Aziz","Ahmad Aziz"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar Array </title>
    <style>
        .kotak{
            width: 100px;
            height: 100px;
            padding: 10px;
            box-sizing: border-box;
            float: left;
            margin: 10px;
            background: #aa09;
            
        }
    </style>
</head>
<body>
    <h1>Belajar Dasar Array</h1>
    
    <!-- Belajar Looping Array -->
    <div >
        <?php for($i=0;$i<count($mahasiswa2);$i++) :?>
            <div class="kotak"><?= $mahasiswa2[$i] ?></div>
        <?php endfor; ?>
    </div>
    <br>
    <!-- Singgle Array -->
    <div >
        <ul>
        <?php foreach( $mahasiswa2 as $mhs): ?>
            <li><?= $mhs ?></li>
        <?php endforeach ?>
        </ul>
    </div>
    <br>
    <!-- Multiple Array -->
    <div>
    <?php foreach( $mahasiswa as $mhs): ?>
    <ul>
        <li><?= $mhs[0] ?></li>
        <li><?= $mhs[1] ?></li>
        <li><?= $mhs[2] ?></li>
        <li><?= $mhs[3] ?></li>
    </ul>
    <?php endforeach ?>
    </div>



</body>
</html>