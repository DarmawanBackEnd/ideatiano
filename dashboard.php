<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Kuis</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Reset CSS */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #2b5876, #4e4376);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
        }

        .container {
            background: #ffffff10;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            text-align: center;
            width: 90%;
            max-width: 500px;
        }

        h1 {
            font-size: 2rem;
            margin-bottom: 20px;
            color: #fff;
        }

        .quiz-buttons {
            display: grid;
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .quiz-buttons a {
            display: block;
            padding: 15px;
            background: #ffffff20;
            border-radius: 10px;
            text-decoration: none;
            color: #fff;
            font-size: 1.2rem;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .quiz-buttons a:hover {
            background: #ff9800;
            color: #fff;
            transform: scale(1.05);
        }

        .logout {
            margin-top: 20px;
        }

        .logout a {
            color: #ff3b3b;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .logout a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Pilih Kuis</h1>
        <div class="quiz-buttons">
            <a href="ipa.php" class="quiz-btn"><i class="fa-solid fa-flask"></i> Kuis IPA</a>
            <a href="ips.php" class="quiz-btn"><i class="fa-solid fa-globe"></i> Kuis IPS</a>
            <a href="mtk.php" class="quiz-btn"><i class="fa-solid fa-square-root-variable"></i> Kuis MTK</a>
        </div>
        <div class="logout">
            <a href="logout.php">Logout</a>
        </div>
    </div>
</body>
</html>
