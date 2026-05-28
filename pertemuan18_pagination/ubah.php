<?php
    // mengecek apakah session sudah true atau belum
    session_start();

    if(!isset($_SESSION['login'])){
        header("Location: login.php");
        exit;
    }
    
    // menghubungkan dengan file function.php
    require 'function.php';

    // ambil data dari url post
    $id = $_GET["id"];

    // melakukan query dengan id, dengan idex pertamanya
    $mahasiswa = query("SELECT * FROM mahasiswa WHERE id=$id")[0];
    
    // mengecek apakah tombol submit sudah dipencet atau belum
    if(isset($_POST['submit'])){
        if(ubah($_POST) > 0){
            echo "
                <script>
                    alert('update query berhasil');
                    document.location.href='index.php';
                </script>
            ";
        }
        else {
            echo "
                <script>
                    alert('update query gagal');
                </script>
            ";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah</title>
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

        img {
            max-width: 200px;
            border-radius: 5px;
            margin: 10px 0;
            display: block;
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
        <h1>Ubah Isi Tabel</h1>

        <form action="" method="post" enctype="multipart/form-data">
            <ul>
                <input type="hidden" name="id" id="id" value="<?= $mahasiswa['id'] ?>">
                <input type="hidden" name="gambar_lama" id="gambar_lama" value="<?= $mahasiswa['gambar'] ?>">
                <li>
                    <label for="nama">Masukkan Nama:</label>
                    <input type="text" name="nama" id="nama" value="<?= $mahasiswa['nama']; ?>" required>
                </li>
                <li>
                    <label for="nim">Masukkan NIM:</label>
                    <input type="text" name="nim" id="nim" value="<?= $mahasiswa['nim']; ?>" required>
                </li>
                <li>
                    <label for="email">Masukkan Email:</label>
                    <input type="text" name="email" id="email" value="<?= $mahasiswa['email']; ?>" required>
                </li>
                <li>
                    <label for="jurusan">Masukkan Jurusan:</label>
                    <input type="text" name="jurusan" id="jurusan" value="<?= $mahasiswa['jurusan']; ?>" required>
                </li>
                <li>
                    <label for="gambar">Masukkan Gambar:</label>
                    <img src="img/<?= $mahasiswa['gambar']; ?>" alt="<?= $mahasiswa['gambar']; ?>">
                    <input type="file" name="gambar" id="gambar">
                </li>
                <li>
                    <button type="submit" name="submit">Submit</button>
                </li>
            </ul>
        </form>
    </div>
</body>
</html>