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
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
        }

        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        h1 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 20px;
        }

        .error {
            color: #e74c3c;
            text-align: center;
            margin-bottom: 15px;
            font-size: 14px;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        li {
            margin-bottom: 15px;
        }

        label {
            display: block;
            color: #34495e;
            margin-bottom: 5px;
            font-size: 14px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
        }

        input[type="checkbox"] {
            margin-right: 5px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #2980b9;
        }

        .remember-me {
            display: flex;
            align-items: center;
            font-size: 14px;
            color: #34495e;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Login Page</h1>

        <?php if(isset($_POST['login'])) : ?>
            <?php if(login($_POST) === -1) :?> 
                <p class="error">Username dan Password Salah</p>
            <?php endif; ?> 
        <?php endif?>

        <form action="" method="post">
            <ul>
                <li>
                    <label for="username">Masukkan Username:</label>
                    <input type="text" name="username" id="username" autofocus>
                </li>
                <li>
                    <label for="password">Masukkan Password:</label>
                    <input type="password" name="password" id="password">
                </li>
                <li class="remember-me">
                    <input type="checkbox" name="rememberMe" id="rememberMe">
                    <label for="rememberMe">Remember Me</label>
                </li>
                <li>
                    <button type="submit" name="login">Login</button>
                </li>
            </ul>
        </form>
    </div>
</body>
</html>