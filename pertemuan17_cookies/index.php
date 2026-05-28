<?php

    // mengecek apakah session sudah true atau belum
    session_start();

    if(!isset($_SESSION['login'])){
        header("Location: login.php");
        exit;
    }

    // menguhubugkkan dengan file lain
    require "function.php";

    // memanggil fungsi READ
    $mahasiswa = query("SELECT * FROM mahasiswa ;");

    // Logic Searching 
    if(isset($_POST['cari'])){
        // menyimpan value 
        $key = htmlspecialchars($_POST['keyword']);
        // menimpa quert READ
        $mahasiswa = cari($key);
    }


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HALAMAN ADMIN</title>
    <style>
        img {
            width: 60px;
        }
    </style>
</head>

<body style="position: relative;">
    <h1>Hello Admin!!</h1>
    <h3>Upload</h3>

    <div>
        <a href="tambah.php">Tambah Data Mahasiswa </a>
    </div>
    <div style="background-color: red; width: 100px; height: 30px;position:absolute;top:0; right:10px; text-align: center; line-height: 30px;">
        <a href="logout.php">Logout</a>
    </div>
    <br><br>

    <form action="" method="post">

        <input type="text" id="keyword" name="keyword" autofocus size="50" autocomplete="off" placeholder="masukkan keyword pencarian ..." >

        <button name="cari" type="submit">Cari</button>

    </form>
    <br>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>id</th>
            <th>aksi</th>
            <th>nama</th>
            <th>nim</th>
            <th>email</th>
            <th>jurusan</th>
            <th>gambar</th>
        </tr>

        <?php $i = 1 ?>
        <?php foreach($mahasiswa as $mhs) :?>
        <tr>
            <td><?php echo $i; ?></td>

            <td>
                <a href="ubah.php?id=<?=$mhs['id'];?>">ubah</a>
        
                <a href="hapus.php?id=<?= $mhs['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">hapus</a>
                
            </td>

            <td><?=$mhs['nama']; ?></td>
            <td><?=$mhs['nim']; ?></td>
            <td><?=$mhs['email']; ?></td>
            <td><?=$mhs['jurusan']; ?></td>
            <td>
                <img src="img/<?=$mhs['gambar']; ?>" alt="<?=$mhs['gambar']; ?>">
            </td>
        </tr>
        <?php $i++;?>
        <?php endforeach;?>

    </table>
</body>

</html>