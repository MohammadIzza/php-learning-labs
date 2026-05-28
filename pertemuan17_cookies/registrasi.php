<?php
    // mengecek apakah session sudah true atau belum
    session_start();

    if(!isset($_SESSION['login'])){
        header("Location: login.php");
        exit;
    }
    
    // mengekoneksikan dengan file 'function.php'
    require 'function.php';


    // kondisi jika register sudah di clik 
    if(isset($_POST['register'])){
        if(registrasi($_POST)> 0){
            echo"
                <script>
                    alert('Query Insert Registrasi berhasil ');
                </script>
            ";
        }
        else {
            echo"
                <script>
                    alert('Query Insert Registrasi gagal !!! ');
                </script>
            ";
            mysqli_error($conn);
        }
    }



?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        label,input {
            display: block;
        }
    </style>
    <title>Registrasi</title>
</head>
<body>
    <h1>Halaman Registrasi</h1>
    <form action="" method="post">
        <ul>
            <li>
                <label for="username">Masukkan Username</label>
                <input type="text" id="username" name="username" autofocus>
            </li>
            <li>
                <label for="password">Masukkan Password</label>
                <input type="password" id="password" name="password">
            </li>
            <li>
                <label for="password2d">Konfirmasi Password</label>
                <input type="password" id="password2" name="password2">
            </li>
            <li>
                <button type="submit" name="register">Registrasi</button>
            </li>
        </ul>
    </form>
</body>
</html>