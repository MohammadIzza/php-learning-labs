<?php
    require 'function.php';

    $id = $_GET['id'];

    if(hapus($id)> 0){
        echo "
            <script>          
                alert('delet query berhasil');
                    document.location.href='index.php'; 
            </script>        
        ";
    }
    else {
        echo "
            <script>
                alert('delet query gagal');
                document.location.href='index.php'; 
            </script>
        ";
    }




