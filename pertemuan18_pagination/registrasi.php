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
    <title>Registrasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
        }

        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        h1 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 20px;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        li {
            margin-bottom: 15px;
        }

        label {
            display: block;
            color: #34495e;
            margin-bottom: 5px;
            font-size: 14px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container">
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
    </div>
</body>
</html>