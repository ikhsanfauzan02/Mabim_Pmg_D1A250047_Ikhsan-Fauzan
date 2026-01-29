<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
echo "Selamat Berhasil Login<br>";
echo $_SESSION['session_username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/css/style2.css">
</head>
<body>
        <a class="login-button" href="logout.php">tombol logout di sini</a>
</body>
</html>