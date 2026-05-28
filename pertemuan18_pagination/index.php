<?php
    // mengecek apakah session sudah true atau belum
    session_start();

    // menguhubugkkan dengan file lain
    require "function.php";

    if(!isset($_SESSION['login'])){
        header("Location: login.php");
        exit;
    }
    
    // Pagination 
    // jumlah data perhalaman
    $jumlah_data_perHalaman = 3;
    $total_data = count(query("SELECT * FROM mahasiswa;"));
    $jumlah_Halaman = ceil($total_data / $jumlah_data_perHalaman);
    $halaman_aktif = (isset($_GET["halaman"])) ? $_GET["halaman"] : 1;
    $awal_data = ($jumlah_data_perHalaman * $halaman_aktif) - $jumlah_data_perHalaman;

    // query data mahasiswa
    $mahasiswa = query("SELECT * FROM mahasiswa LIMIT $awal_data,$jumlah_data_perHalaman;");
    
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
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        h1 {
            color: #2c3e50;
            text-align: center;
        }

        h3 {
            color: #34495e;
        }

        a {
            text-decoration: none;
            color: #3498db;
        }

        a:hover {
            color: #2980b9;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .logout {
            position: absolute;
            top: 20px;
            right: 20px;
            background-color: #e74c3c;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-align: center;
        }

        .logout a {
            color: white;
        }

        .logout:hover {
            background-color: #c0392b;
        }

        .tambah-data {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 15px;
            background-color: #2ecc71;
            color: white;
            border-radius: 5px;
        }

        .tambah-data:hover {
            background-color: #27ae60;
        }

        form {
            margin-bottom: 20px;
        }

        input[type="text"] {
            padding: 10px;
            width: 300px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        button {
            padding: 10px 15px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #2980b9;
        }

        .pagination {
            margin: 20px 0;
            text-align: center;
        }

        .pagination a, .pagination strong {
            margin: 0 5px;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            color: #3498db;
            text-decoration: none;
        }

        .pagination strong {
            background-color: #3498db;
            color: white;
            border-color: #3498db;
        }

        .pagination a:hover {
            background-color: #f1f1f1;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #34495e;
            color: white;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        img {
            width: 60px;
            border-radius: 5px;
        }

        .aksi a {
            margin-right: 10px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Hello Admin!!</h1>
        <h3>Data Mahasiswa</h3>

        <div class="logout">
            <a href="logout.php">Logout</a>
        </div>

        <div>
            <a href="tambah.php" class="tambah-data">Tambah Data Mahasiswa</a>
        </div>

        <form action="" method="post">
            <input type="text" id="keyword" name="keyword" autofocus autocomplete="off" placeholder="Masukkan keyword pencarian ...">
            <button name="cari" type="submit">Cari</button>
        </form>

        <div class="pagination">
            <?php if($halaman_aktif > 1) : ?>
                <a href="?halaman=<?= $halaman_aktif-1; ?>">«</a>
            <?php endif; ?>

            <?php for ($page = 1; $page <= $jumlah_Halaman; $page++): ?>
                <?php if($page == $halaman_aktif) : ?>
                    <strong><?= $page;?></strong>
                <?php else : ?>
                    <a href="?halaman=<?= $page;?>"><?= $page;?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if($halaman_aktif < $jumlah_Halaman) : ?>
                <a href="?halaman=<?= $halaman_aktif+1; ?>">»</a>
            <?php endif; ?>
        </div>

        <table>
            <tr>
                <th>ID</th>
                <th>Aksi</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Email</th>
                <th>Jurusan</th>
                <th>Gambar</th>
            </tr>

            <?php $i = 1 ?>
            <?php foreach($mahasiswa as $mhs) :?>
                <tr>
                    <td><?= $i; ?></td>
                    <td class="aksi">
                        <a href="ubah.php?id=<?= $mhs['id'];?>">Ubah</a>
                        <a href="hapus.php?id=<?= $mhs['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Hapur</a>
                    </td>
                    <td><?= $mhs['nama']; ?></td>
                    <td><?= $mhs['nim']; ?></td>
                    <td><?= $mhs['email']; ?></td>
                    <td><?= $mhs['jurusan']; ?></td>
                    <td>
                        <img src="img/<?= $mhs['gambar']; ?>" alt="<?= $mhs['gambar']; ?>">
                    </td>
                </tr>
            <?php $i++;?>
            <?php endforeach;?>
        </table>
    </div>
</body>

</html>