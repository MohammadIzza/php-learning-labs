<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar PHP </title>
</head>
<body>
    <h1>Belajar php dengan <?php echo"xmpp"?></h1>
    <p>
        <?php 
        // Pertemuan 2
        // Belajar Sintax dasar PHP 

        // Standart Output 
        // 1. echo
        echo"hello dunia <br>";

        // 2. print (sama dengan fungsi output dari echo)
        print("hello dunia <br>");

        /* Ini digunakan  untuk debuging */
        // 3. print_r (digunakan untuk mencetak array)
        // 4. var_dump (untuk melihat informasi dari variabel)
        $variabel = 12;
        var_dump($variabel);

        // PENULISAN SINTAKS PHP 
        // 1. PHP DIDALAM HTML (disarankan)
        // 2. HTML DIDALAM PHP (tidak disarankan)
        echo"<h1> Ini adalah salah satu contoh penggunaan tag html ke dalam php </h1>";
        ?>
    </p>
    <p>
        <?php
        echo "variabel dan tipe data <br>";
        echo "vaiabel = <br>";
        // contoh pembuatan variabel
        $nama = 'mohammad izza Hakki'
        ?>
    </p>
    <h3>nama saya adalah <?php echo "$nama";?> </h3>
    <p>
        <?php
            // operator
            echo"operator ";
            $x= 10;
            $y =12;
            $z = $x+$y;
            echo"penjumlaha antara $x + $y adalah $z";
        ?>
    </p>
    <p>
        <?php
            echo "penggabung string / concatenation /concat <br>";
            //  dengan menggunakan titik .
            $nama_depan = "mohammad";
            $nama_akhit = "izza";
            echo $nama_depan . ' ' . $nama_akhit;
        ?>
    </p>
    <p>
        <?php 
            echo "Assingment <br>";
            // =, +=,-=, .= , /= , *= , 

            // +=
            $satu = 12;
            $satu  +=44;
            echo $satu ."<br>";
            
            // .=
            $nama_depan .= $nama_akhit;
            echo $nama_depan ."<br>";

        ?>
    </p>
    <p>
        <?php
        echo "perbandingan <br>";
        //  == , < ,> , <= , >=, !=
        $int1= 12;
        $int2= 13;
        $int3= "13";

        echo $int1 < $int2 ."<br>";
        echo $int1 = $int2 ."<br>";
        var_dump($int1 < $int2);
        echo "<br>";
        var_dump($int3 == $int2); // akan true
        echo "<br>";
        // identitas
        // === , !===
        var_dump($int3 === $int2); // akan false
        echo "<br>";

        // LOGIKA
        echo "logika <br>";
        // && , || , !
        var_dump($int2 == $int3 && $int2 === $int3);
        ?>


    </p>
</body>
</html>