<?php
    // BELAJAR REQUEST METOD
    // GET DAN POST
    
    // belajar variabel scope // lingkup variabel
    $x =10;


    echo $x;
    echo "<br>";
    echo "<br>";

    // variabel local
    function mengeluarkan (){
        $x = 20;
        echo $x; // akan error
    }
    // variabel global
    function mengeluarkanGlobal (){
        global $x;
            echo $x; 
        }

    echo mengeluarkan();
    echo "<br>";
    echo "<br>";
    echo mengeluarkanGlobal();
    echo "<br>";
    echo "<br>";
    echo $x;


    // variabel super global
    function mengeluarkanSuperGlobal(){
        
    }    

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>