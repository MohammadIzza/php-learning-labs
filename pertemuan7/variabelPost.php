<?php
    // Variabel Super Global Post   

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post</title>
</head>
<body>
    <h1>Belajar Post</h1>
    <form action="penerimaPost.php" method="post">
        <label for="name">masukkan nama</label>
        <input type="text" name="input_name" id="name">
        <br>
        <button type="submit" name="button">Submit</button>
    </form>
</body>
</html>