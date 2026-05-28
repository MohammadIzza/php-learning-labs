<?php
    $mahasiswa = ['izza','kiki','ahmad','zaki'];

    // CARA DEBUGING ARRAY

    // echo $mahasiswa; // akan error
    // print($mahasiswa); // akan error
    var_dump($mahasiswa);
    echo'<br>';
    echo'<br>';
    print_r($mahasiswa);
    echo '<br>';
    echo '<br>';
    // untuk mengluarkan satu element array
    echo $mahasiswa[0];
    echo '<br>';
    echo '<br>';
    echo '<br>';

    // ARRAY ASOCIATIVE
    // key nya adalah string yang kita buat sendiri
    $mahasiswa2 = [
                    ["nama" => "Mohammad Izza Hakiki",
                    "email"=> "m.izza.hakiki@gmail.com",
                    "nim"=> "24060123140139",
                    "jurusan"=> "Informatika",
                    "tugas"=>[90,80,70,60,50],
                    "gambar"=> "kabem.png",
                    ],

                    ["nama" => "karindra rafi linux",
                    "email"=> "karindra.linux@gmail.com",
                    "nim"=> "24012455212151",
                    "jurusan"=> "Teknik Informatika",
                    "tugas"=>[90,80,70,60,50],
                    "gambar"=> "wakabem.png",
                    ]
                ];

    var_dump($mahasiswa2);
    echo '<br>';
    echo '<br>';
    print_r($mahasiswa2);
    echo '<br>';
    echo '<br>';
    echo $mahasiswa2[1]['email'];
    echo '<br>';
    echo '<br>';
    echo $mahasiswa2 [1]['tugas'][2];

    echo '<br>';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar Array Asociative</title>
    <style>
        .kotak{
            height: 100px;
            width:100px;
            background-color:#0a8;
            text-align: center;
            line-height: 70px;
            padding: 10px;
            box-sizing: border-box;
            margin-left:10px ;
            float: left;
            transition: 1s all ease;

        }
        .kotak:hover{
            scale: .7;
            transform: rotate(360deg);
            border-radius: 50%;
            background-color: #0af;
        }
    </style>
</head>
<body>
    <h1>BELAJAR ARRAY ASOCIATIVE</h1>
    <?php foreach($mahasiswa as $mhs) : ?>
    <div class="kotak"><?=$mhs;?></div>
    <?php endforeach; ?>

    <br>
    <h1 >BELAJAR ARRAY ASOCIATIVE</h1>
    <?php foreach($mahasiswa2 as $mhs2) : ?>
    <ul>
        <li><?= $mhs2["nama"]; ?></li>
        <li><?= $mhs2["nim"]; ?></li>
        <li><?= $mhs2["jurusan"]; ?></li>
        <li><?= $mhs2["email"]; ?></li>
        <li><?= $mhs2["tugas"][0] ;?></li>
        <li>
            <img src="img/<?= $mhs2["gambar"]?>" alt="<?= $mhs2["nama"]; ?>">
        </li>
    </ul>
    <?php endforeach; ?>

</body>
</html>