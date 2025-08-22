<?php
session_start();

// Cek apakah sudah login
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

$message = "";

// Proses login sederhana (tanpa database, hanya contoh)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek user & pass (nanti bisa diganti database)
    if ($username === "user@gmai.com" && $password === "123") {
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit();
    } else {
        $message = "Username atau password salah!";
    }
}

?>