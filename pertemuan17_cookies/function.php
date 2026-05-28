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

        // mengambil velue dari data text
        $nama = htmlspecialchars($data["nama"]);
        $nim = htmlspecialchars($data["nim"]);
        $email = htmlspecialchars($data["email"]);
        $jurusan = htmlspecialchars($data["jurusan"]);

          
        $gambar = upload();

        if ($gambar === false){
            return -1;
        }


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


    // function upload 
    function upload(){

        // mengambil value dari data file 
        $nama_gambar = $_FILES['gambar']["name"];
        $penyimpanan_sementara = $_FILES['gambar']["tmp_name"];
        $error = $_FILES['gambar']["error"];
        $size = $_FILES['gambar']["size"];

        // mengecek apakah gambar sudah di upload apa belum 
        if($error === 4){
            echo "
                <script>
                    alert('Masukkan file gambar terlebih dahulu !!! ');
                </script>
            
            ";
            return false;
        }

        // menentukan jenis esktension yang diperbolehkan
        $ekstensi_gambar_valid = ["jpg","png","jpeg"];
        $ekstensi_gambar = explode('.',$nama_gambar);
        $ekstensi_gambar = strtolower(end($ekstensi_gambar));
        // mengecek apakah ekstensi gambar sesuai dengan ekstensi gambar valid
        if(!in_array($ekstensi_gambar,$ekstensi_gambar_valid)){
            echo "
                <script>
                    alert('Yang anda upload bukan gambar  !!!');
                </script>
            
            ";
            return false;
        }


        // mengecek ukuran gambar 
        if ( $size > 1048576){
            echo "
                <script>
                    alert('Gambar yang diupload terlalu besar  !!!');
                </script>
            
            ";
            return false;
        }

        // jika lolos pengecekan, gambar siap diupload 

        // generate nama file baru 
        $nama_gambar_baru = uniqid().'.'.$ekstensi_gambar;

        move_uploaded_file($penyimpanan_sementara,'img/'.$nama_gambar_baru);

        // mengembalikan nama gambar 
        return $nama_gambar_baru;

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
        $gambar = htmlspecialchars($data["gambar_lama"]);


        if(!$error = $_FILES['gambar']["error"] === 4 ){
            $gambar = upload();
        }
        
        if ($gambar === false){
            return -1;
        }


        if (empty($id) ||empty($nama) || empty($nim) || empty($email) || empty($jurusan) || empty($gambar) ) {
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

    // Function registrasi
    function registrasi($regis){
        //variable global untuk koneksi ke database
        global $conn;

        // mengembil data dari form 
        $username = strtolower(stripslashes(htmlspecialchars($regis['username'])));
        $password = mysqli_real_escape_string($conn,htmlspecialchars($regis['password']));
        $password2 = mysqli_real_escape_string($conn,htmlspecialchars($regis['password2']));
      
        // mengecek apakah username yang diinput ada di dalam database atau tidak
        $query = "SELECT username 
                  FROM user 
                  WHERE username = '$username'";
        $daftar = mysqli_query($conn,$query);

        if(mysqli_fetch_assoc($daftar)){
            echo"
                <script>
                    alert('username sudah digunakan, coba username yang lain ');
                </script>
            ";
            return -1;
        }

        // mengecek apakah password yang dinpukan sama
        if($password !== $password2){
            echo"
                <script>
                    alert('Kedua password tidak sama, coba lagi !!! ');
                </script>
            ";
            return -1;
        }

        // melakukan enkripsi password
        $password = password_hash($password,PASSWORD_DEFAULT);

        // query insert data ke dalam database
        $queryinsert = "INSERT into user 
                        VALUES('','$username','$password')";
        mysqli_query($conn,$queryinsert);

        // mengembalikan banyaknya row yang berubah
        return mysqli_affected_rows($conn);

    }


    // membuat fungsi login
    function login($login){
        // mengambil variabel global $conn
        global $conn;

        // mengambil data dari input form login
        $username = strtolower(stripslashes(htmlspecialchars($login['username'])));
        $password = mysqli_real_escape_string($conn,htmlspecialchars($login['password']));

        // mengecek apakah username dan password sesuai dengan yang ada di database

        $query = "SELECT *  
                  FROM user 
                  WHERE username = '$username';
                ";
        $result = mysqli_query($conn,$query);

        // cek jika ada 1 row yang dihasilkan dari query diatas, ingat hanya boleh 1 usrname dalam 1 database, jadi hanya akan mengeluarkan 1 data
        // mysqli_num_rows adalah fungsi dalam PHP yang digunakan untuk menghitung jumlah baris (row) hasil dari sebuah query SELECT
        if(mysqli_num_rows($result)===1){
            
            // mengambil data dari hasil query 
            $user = mysqli_fetch_assoc($result);

            // mengecek apakah password sudah sesuai
            if(password_verify($password,$user["password"])){
                
                if(isset($login['rememberMe'])){
                    
                    // membuat 2 cookie seba
                    setcookie('id',$user['id'],time()+60);
                    setcookie('key',hash('sha256',$user['username']),time()+60 );
                }
                
                // menginisialisasi session agar true
                $_SESSION['login'] = true;


                
                // langsung mendirect ke page index.php
                header("Location:index.php");
                exit;
            }
        }
        
        // mengembalikan tanda kesalahan
        return -1;
    

    }