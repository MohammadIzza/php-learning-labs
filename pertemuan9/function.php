<!-- membuat function untuk query -->

<?php
    

    $hostname= "localhost";
    $username="root";
    $password= "";
    $dbname= "phpdasar";

    // menghubungkan ke databases / membuat koneksi koneksi
    $conn = mysqli_connect($hostname,$username,$password,$dbname );

    // function query
    // select
    function query($query) {
        global $conn;
        $result = mysqli_query($conn, $query);
        $rows= [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[]=$row;

        }
        return $rows;
    }




    // ambil data (fetch) mahasiswa dari object result
    // 1. mysqli_fetch_row() ==> mengembalikan array numerik
    // $mhsFetchRow= mysqli_fetch_row($result);
    // var_dump($mhsFetchRow);
    // echo'<br>';
    // var_dump( $mhsFetchRow[0]);
    // echo'<br>';
    // echo'<br>';

    // // 2. mysqli_fetch_assoc() ==> mengembalikan array asosiative
    // $mhsFetchAssoc = mysqli_fetch_assoc($result);
    // var_dump($mhsFetchAssoc);
    // echo'<br>';
    // var_dump($mhsFetchAssoc["nama"]);
    // echo'<br>';
    // echo'<br>';

    // 3. mysqli_fetch_array() ==> mengembalikan array numerik dan assosiative // kelemahan mengembalikan duble data 
    // $mhsFetchArray = mysqli_fetch_array($result);
    // var_dump($mhsFetchArray);
    // echo'<br>';
    // var_dump($mhsFetchArray["nama"]);
    // echo'<br>';
    // var_dump($mhsFetchArray[1]);
    // echo'<br>';
    // echo'<br>';

    // 4. mysqli_fetch_object() ==> mengembalikan class, cara menggunakannya dengan panah -> nama fiel
    // $mhsFetchObject = mysqli_fetch_object($result);
    // var_dump($mhsFetchObject);
    // echo'<br>';
    // var_dump($mhsFetchObject->nama);
    // echo'<br>';
    // var_dump($mhsFetchObject->email);
    // echo'<br>';

    
    // karena dengan fetch hanya mengembalikan 1 buah data

    // $mhs1 = mysqli_fetch_assoc($result);
    // $mhs2 = mysqli_fetch_assoc($result);
    // $mhs3 = mysqli_fetch_assoc($result);
    // $mhs4 = mysqli_fetch_assoc($result);

    // var_dump($mhs1);
    // echo'<br>';
    // var_dump($mhs2);
    // echo'<br>';
    // var_dump($mhs3);
    // echo'<br>';
    // var_dump($mhs4);
    // echo'<br>';

    // maka perlu dilakukan looping
    // while($mhs = mysqli_fetch_assoc($result)){
    //     var_dump($mhs);
    //     echo'<br>';
    //     echo'<br>';
    // }