<?php

// cek apakah buttom subbmit sudah dipencet
if (isset($_POST["submit"])) {

    // cek apakah nama dan password benar
    if ($_POST["nama"] == "izza" && $_POST["password"] == '123') {
        // jika benar redirect ke halaman admin
        header("Location: admin.php");
        exit;
    } else {
        // jika salah tampilkan alert kesalahan
        $error = true;
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN</title>
</head>

<body>
    <h1>LOGIN</h1>

    <?php if (isset($error)) : ?>
        <p>Username Salah / tidak ada</p>
    <?php endif; ?>

    <ul>
        <form action="" method="post">
            <!-- input nama -->
            <li>
                <label for="input_nama">INPUT NAMA</label>
                <input type="text" name="nama" id="input_nama">
            </li>
            <!-- input password -->
            <li>
                <label for="input_password">INPUT PASSWORD</label>
                <input type="password" name="password" id="input_password">
            </li>
            <button type="submit" name="submit">submit</button>
        </form>
    </ul>
</body>

</html>