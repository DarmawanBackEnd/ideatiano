<?php
// ===============================================
// FILE: ipa.php (VERSI FINAL DENGAN NOTIFIKASI)
// ===============================================
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Jika form dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<script>
            alert('✅ Jawaban berhasil dikirim!');
            window.location.href = 'dashboard.php';
          </script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuis IPA - Platform Kuis Modern</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="progress-bar">
                <div class="progress-fill" id="progressFill"></div>
            </div>
            <h1>🔬 Kuis IPA</h1>
            <p class="subtitle">Uji pengetahuan sains Anda dengan soal-soal menarik</p>
        </div>

        <div class="quiz-content">
            <form method="post" id="quizForm">
                
                <div class="question">
                    <div class="question-number">1</div>
                    <p>Apa nama planet terbesar di tata surya?</p>
                    <div class="options">
                        <label>
                            <input type="radio" name="q1" value="Merkurius">
                            <span class="option-text">Merkurius</span>
                        </label>
                        <label>
                            <input type="radio" name="q1" value="Saturnus">
                            <span class="option-text">Saturnus</span>
                        </label>
                        <label>
                            <input type="radio" name="q1" value="Jupiter">
                            <span class="option-text">Jupiter</span>
                        </label>
                        <label>
                            <input type="radio" name="q1" value="Neptunus">
                            <span class="option-text">Neptunus</span>
                        </label>
                    </div>
                </div>

                <div class="question">
                    <div class="question-number">2</div>
                    <p>Gambar berikut adalah organ apa?</p>
                    <img src="images/jantung.png" alt="Gambar Jantung" class="question-img">
                    <div class="options">
                        <label>
                            <input type="radio" name="q2" value="Paru-paru">
                            <span class="option-text">Paru-paru</span>
                        </label>
                        <label>
                            <input type="radio" name="q2" value="Jantung">
                            <span class="option-text">Jantung</span>
                        </label>
                        <label>
                            <input type="radio" name="q2" value="Hati">
                            <span class="option-text">Hati</span>
                        </label>
                        <label>
                            <input type="radio" name="q2" value="Ginjal">
                            <span class="option-text">Ginjal</span>
                        </label>
                    </div>
                </div>

                <div class="submit-section">
                    <button type="submit" class="submit-btn">✓ Kirim Jawaban</button>
                    <a href="dashboard.php" class="back-btn">← Kembali ke Dashboard</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Progress tracking
        function updateProgress() {
            const form = document.getElementById('quizForm');
            const questions = form.querySelectorAll('.question');
            const progressFill = document.getElementById('progressFill');
            
            let answered = 0;
            questions.forEach(question => {
                const radios = question.querySelectorAll('input[type="radio"]');
                const isAnswered = Array.from(radios).some(radio => radio.checked);
                if (isAnswered) answered++;
            });
            
            const progress = (answered / questions.length) * 100;
            progressFill.style.width = progress + '%';
        }

        // Add event listeners
        document.addEventListener('DOMContentLoaded', function() {
            const radios = document.querySelectorAll('input[type="radio"]');
            radios.forEach(radio => {
                radio.addEventListener('change', updateProgress);
            });
        });

        // Form validation
        document.getElementById('quizForm').addEventListener('submit', function(e) {
            const questions = this.querySelectorAll('.question');
            let allAnswered = true;
            
            questions.forEach(question => {
                const radios = question.querySelectorAll('input[type="radio"]');
                const isAnswered = Array.from(radios).some(radio => radio.checked);
                if (!isAnswered) {
                    allAnswered = false;
                    question.style.borderColor = '#ef4444';
                    question.style.backgroundColor = '#fef2f2';
                }
            });
            
            if (!allAnswered) {
                e.preventDefault();
                alert('⚠️ Harap jawab semua pertanyaan sebelum mengirim!');
                return false;
            }
        });
    </script>
</body>
</html>
