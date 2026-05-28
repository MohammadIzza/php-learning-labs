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

    // function INSERT
    function tambah($data){

        global $conn;
        // mengambil velue dari data
        $nama = htmlspecialchars($data["nama"]);
        $nim = htmlspecialchars($data["nim"]);
        $email = htmlspecialchars($data["email"]);
        $jurusan = htmlspecialchars($data["jurusan"]);
        $gambar = htmlspecialchars($data["gambar"]);

        // Validasi data apakah sudah lengkap
        if (empty($nama) || empty($nim) || empty($email) || empty($jurusan) || empty($gambar)) {
            return -1; // Mengembalikan -1 jika data tidak lengkap
        }
        else {

            $quey_promt ="INSERT INTO mahasiswa 
                        VALUES ('','$nama','$nim','$email','$jurusan','$gambar')
                        ";
            // melakukan query
            mysqli_query($conn,$quey_promt);
            
            // mengembalikan row affected dari insert 
            return mysqli_affected_rows($conn);
        }

    }

    // function hapus / deleted
    function hapus($id){
        global $conn;
        // kondisi apakah input ada isinya
        if(isset($id)){
            // query promt deleted
            $query = "
                     DELETE FROM mahasiswa
                     WHERE id=$id
                     ";

            // query sql in php
            mysqli_query($conn,$query);

            // mengembalikan berapa row yang berubah
            return mysqli_affected_rows($conn);
        }
        // kondisi jika input tidak ada isinya
        else{
            return -1;
        }

    }

    // fungsi ubah / update
    function ubah($data){

        // mengambil variable globa $conn
        global $conn;

        // menyimpan data 
        $id = $data['id'];
        $nama = htmlspecialchars($data["nama"]);
        $nim = htmlspecialchars($data["nim"]);
        $email = htmlspecialchars($data["email"]);
        $jurusan = htmlspecialchars($data["jurusan"]);
        $gambar = htmlspecialchars($data["gambar"]);

        if (empty($id) ||empty($nama) || empty($nim) || empty($email) || empty($jurusan) || empty($gambar)) {
            return -1; // Mengembalikan -1 jika data tidak lengkap
        }
        else{
            // perintah untuk update query
            $query = " UPDATE mahasiswa SET
                       nama = '$nama',
                       nim = '$nim',
                       email = '$email',
                       jurusan = '$jurusan',
                       gambar = '$gambar'
                       WHERE id=$id
                    ";

            // melakukan query update
            mysqli_query($conn,$query);

            // mengecek berapa banyak row yang berubah
            return mysqli_affected_rows($conn);
        }
    }

    // fungsi mencari / searching

    function cari($key){
        
        $query = "
                SELECT * 
                FROM mahasiswa 
                WHERE 
                nama LIKE '%$key%' OR
                nim LIKE '%$key%' OR
                email LIKE '%$key%' OR
                jurusan LIKE '%$key%' OR
                gambar LIKe '%$key%'
        ";

        return query($query);
    }
