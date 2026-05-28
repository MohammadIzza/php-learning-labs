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
</head>
<body>
    <h1>Tambah Mahasiswa</h1>
    
    <form action="" method="post" enctype="multipart/form-data">
        <ul>
            <li>
                <label for="nama">input nama : </label>
                <input type="text" name="nama" id="nama" required autofocus>
            </li>
            <li>
                <label for="nim">input nim : </label>
                <input type="text" name="nim" id="nim" required>
            </li>
            <li>
                <label for="email">input email : </label>
                <input type="text" name="email" id="email" required>
            </li>
            <li>
                <label for="jurusan">input jurusan : </label>
                <input type="text" name="jurusan" id="jurusan" required>
            </li>
            <li>
                <label for="gambar">input gambar : </label>
                <input type="file" name="gambar" id="gambar" required >
            </li>
            <li>
                <button type="submit" name="submit">Submit!</button>
            </li>
        </ul>
    </form>
</body>
</html>