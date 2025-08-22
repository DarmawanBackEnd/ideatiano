<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ujian Online Sekolah</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      color: white;
    }

    .container {
      text-align: center;
      background: rgba(255, 255, 255, 0.1);
      padding: 40px;
      border-radius: 20px;
      backdrop-filter: blur(10px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
      max-width: 500px;
      width: 90%;
    }

    .container h1 {
      font-size: 2.5rem;
      margin-bottom: 10px;
    }

    .container p {
      font-size: 1rem;
      margin-bottom: 30px;
      opacity: 0.9;
    }

    .btn {
      background: #ff9800;
      color: white;
      padding: 15px 40px;
      border: none;
      border-radius: 30px;
      font-size: 1.2rem;
      cursor: pointer;
      transition: 0.3s;
      text-decoration: none;
      display: inline-block;
    }

    .btn:hover {
      background: #e68900;
      transform: scale(1.05);
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Selamat Datang di Ujian Online</h1>
    <p>Silakan klik tombol di bawah ini untuk memulai ujian Anda</p>
    <a href="login.php" class="btn">Login untuk Memulai Ujian</a>
  </div>
</body>
</html>

