<?php
    // mengecek apakah session sudah true atau belum
    session_start();

    if(!isset($_SESSION['login'])){
        header("Location: login.php");
        exit;
    }
    
    require "function.php";

    // cek apakah button submit pernah ditekan atau belum 
    if(isset($_POST["submit"])){
        
            // mengecek apakah row affecter ada atau tidak, jika -1 tidak berubah, jika >0 berubah
            if(tambah($_POST) > 0){
                echo "
                    <script>
                        alert('insert query berhasil');
                        document.location.href='index.php';
                    </script>
                ";
            }
            else {
                echo "
                    <script>
                        alert('insert query gagal');
                    </script>
                ";
            }
        }   
        
    //menutup koneksi
    mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>page tambah</title>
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
            max-width: 500px;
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
        input[type="file"] {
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
        <h1>Tambah Mahasiswa</h1>
        
        <form action="" method="post" enctype="multipart/form-data">
            <ul>
                <li>
                    <label for="nama">Input Nama:</label>
                    <input type="text" name="nama" id="nama" required autofocus>
                </li>
                <li>
                    <label for="nim">Input NIM:</label>
                    <input type="text" name="nim" id="nim" required>
                </li>
                <li>
                    <label for="email">Input Email:</label>
                    <input type="text" name="email" id="email" required>
                </li>
                <li>
                    <label for="jurusan">Input Jurusan:</label>
                    <input type="text" name="jurusan" id="jurusan" required>
                </li>
                <li>
                    <label for="gambar">Input Gambar:</label>
                    <input type="file" name="gambar" id="gambar" required>
                </li>
                <li>
                    <button type="submit" name="submit">Submit!</button>
                </li>
            </ul>
        </form>
    </div>
</body>
</html>