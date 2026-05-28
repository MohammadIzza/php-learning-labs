<?php
    session_start();
    // mengkoneksikan dengan file 'function.php'
    require 'function.php';

    // mengecek cookie, jika true set session
    if(isset($_COOKIE['id']) && isset($_COOKIE['key'])){
        $id = $_COOKIE['id'];
        $key = $_COOKIE['key'];

        // amnil username berdasarkan ud 
        $result = mysqli_query($conn,"SELECT username FROM user WHERE id = $id");
        $row = mysqli_fetch_assoc($result);

        // cek cookie dengan username
        if($key === hash( "sha256", $row['username'])){
            $_SESSION['login'] = true;
        }
        

    }

    // mengecek apakah sesion sudah aktif atau belum 
    if(isset($_SESSION['login'])){
        header("Location: index.php");
        exit;
    }
    

    

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
</head>
<body>
    
    <h1>Login Page</h1>

    <?php if(isset($_POST['login'])) : ?>
           <?php if(login($_POST) === -1) :?> 
                <p style="color:red;">Username dan Password Salah</p>
           <?php endif; ?> 
    <?php endif?>

    <form action="" method="post">

        <ul>
            <li>
                <label for="username">Masukkan Username : </label>
                <input type="text" name="username" id="username" autofocus>
            </li>
            <li>
                <label for="password">Masukkan Password : </label>
                <input type="password" name="password" id="password" autofocus>
            </li>
            <li style="list-style: none;">
                <input type="checkbox" name="rememberMe" id="rememberMe">
                <label for="rememberMe">Remember Me</label>
            </li>
            <li style="list-style: none;">
                <button type="submit" name="login">Login</button>
            </li>
        </ul>

    </form>

</body>
</html>