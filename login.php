<?php
session_start();
// Ambil data dari form
$username = $_POST['username'];
$password = $_POST['password'];
// Data login contoh (nanti bisa dari database)
$user_benar = "ican";
$pass_benar = "salah";
// Validasi
if (($username == "ican" && $password == "salah")) {
    $_SESSION['login'] = true;
    $_SESSION['session_username'] = $username;
    header("Location:dashboard.php");
    exit;
} else {
    echo "<script>
            alert('salah!');
            window.location='index.php';
          </script>";
}
