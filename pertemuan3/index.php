<?php
    // flow control
    // Pengulangan

    // for
    for($i = 0; $i < 5; $i++){
        echo"Hello world <br>";
    }
    echo "<br>";
    // while
    $j= 0;
    while($j < 5){
        echo "Hello World <br>";
        $j++;
    }
    echo "<br>";
    // do ... while
    $k= 0;
    do{
        echo "Hello World <br>";
        $k++;
    }
    while($k < 5);
    // foreach : pengulangan khusus array
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Looping</title>
    <style>
        .warna-cell{
            background-color: red ;
        }
        .warna-cell2{
            background-color: blue;
        }
        
    </style>
</head>
<body>
    <h1>LATIHAN PENGURALANGAN</h1>
    <table border="1px" cellpadding="10px" cellspacing="0">
        <!-- cara manual -->
        <tr >
            <td >1.1</td>
            <td>1.2</td>
            <td>1.3</td>
            <td>1.4</td>
            <td >1.5</td>
        </tr >

        <!-- menggunakan looping php -->
        <!-- Penulisan yang kurang efektif  -->
        <?php
            for($i = 1; $i <= 4; $i++){
                echo "<tr>";
                for($j = 1; $j <= 5; $j++){
                    echo "<td> $i.$j </td>";
                }
                echo "</tr>";

            }
        ?>
        
        <!-- Penulisan yang efektif, dipisan yg php jadi satu dan yang tag html jadi satu -->
        <?php for($i= 1; $i<4 ;$i++) :?>
            <tr>
                <?php for($j=1;$j<=5;$j++) : ?>
                    <!-- <td> <?php echo "$i.$j"; ?> </td> -->
                    <!-- jika hanya ingin mengeluarkan / output variable dapat ditulis  -->
                    <td> <?= "$i.$j"; ?> </td> 
                <?php endfor ?>
            </tr>
        <?php endfor ?>
    </table>
    <!-- LATIHAN PENGKONDISIAN UNTUK TAG HTML -->
    <h1>LATIHAN PENGKONDISIAN</h1>
    <table border="1" cellpadding="10" cellspacing="0">
        <?php for($i=1;$i<5;$i++) : ?>
            <tr>
                <?php for($j=1; $j<5;$j++) :?>
                    <?php if(($i+$j) % 2 == 0) :?>
                        <td class="warna-cell"> <?= "$i.$j" ?></td>
                    <?php else :?>
                        <td class="warna-cell2"> <?= "$i.$j" ?></td>
                    <?php endif ?>
                <?php endfor?>
            </tr>
        <?php endfor?>
    </table>
</body>
</html>


<?php
    // Pengkondisian
    echo "Pengkondisian <br>" ;
    $m = 0;
    if($m < 10){
        echo "benar";
    }
    else{
        echo "salah";
    }

    
?>