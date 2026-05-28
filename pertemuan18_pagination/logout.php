<?php
    session_start();
    // mengecek apakah user sudah login atau belum
    // jika sudah login maka akan di alihkan ke halaman login.php
    session_destroy();
    $_SESSION = [];
    session_unset();
    header("Location: login.php");
    // hapus set cookie kosong
    setcookie('id','',time()-3600);
    setcookie('key','',time()-3600);
    exit;
