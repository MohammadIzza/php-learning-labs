<?php
    // mengecek apakah sesion sudah aktif atau belum 
    session_start();
    if(isset($_SESSION['login'])){
        header("Location: index.php");
        exit;
    }
    

    // mengkoneksikan dengan file 'function.php'
    require 'function.php';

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
            <li>
                <button type="submit" name="login">Login</button>
            </li>
            
        </ul>

    </form>

</body>
</html>