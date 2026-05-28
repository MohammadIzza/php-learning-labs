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
</head>
<body>
    <h1>Ubah Isi Tabel</h1>

    <form action="" method="post" enctype="multipart/form-data">
        <ul>
                <input type="hidden" name="id" id="id" value="<?=$mahasiswa['id']?>">
                <input type="hidden" name="gambar_lama" id="gambar_lama" value="<?=$mahasiswa['gambar']?>">
            <li>
                <label for="nama">Masukkan Nama : </label>
                <input type="text" name="nama" id="nama" value="<?= $mahasiswa["nama"];?>" required >
            </li>
            <li>
                <label for="nim">Masukkan NIM : </label>
                <input type="text" name="nim" id="nim" value="<?= $mahasiswa["nim"];?>" required>
            </li>
            <li>
                <label for="email">Masukkan email : </label>
                <input type="text" name="email" id="email" value="<?= $mahasiswa["email"];?>" required>
            </li>
            <li>
                <label for="jurusan">Masukkan Jurusan : </label>
                <input type="text" name="jurusan" id="jurusan" value="<?= $mahasiswa["jurusan"];?>" required>
            </li>
            <li>
                <label for="gambar">Masukkan gambar</label>
                <br>
                <img src="img/<?= $mahasiswa["gambar"];?>" alt="<?= $mahasiswa["gambar"];?>" width="200">
                <br>
                <input type="file" name="gambar" id="gambar" value="<?= $mahasiswa["gambar"];?>" >
            </li>
            <li>
                <button type="submit" name="submit">submit</button>
            </li>
            
        </ul>
    </form>
    
</body>
</html>