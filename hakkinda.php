<?php
include 'baglan.php';
$icerik = $conn->query("SELECT * FROM site_icerik WHERE id=1")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Hakkında | Dr. Necip Sefa Özden</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Montserrat', sans-serif; background: #f7f7f7; }
        .container { max-width: 900px; margin: 40px auto; background: #fff; border-radius: 12px; box-shadow: 0 2px 16px #ddd; padding: 2.5rem; }
        h2 { color: #005b8f; margin-bottom: 1.5rem; }
        .hero-img { width: 180px; border-radius: 50%; border: 4px solid #e67e22; float: left; margin-right: 2rem; }
        @media (max-width: 700px) { .hero-img { float:none; display:block; margin:0 auto 1.5rem auto; } .container { padding: 1rem; } }
    </style>
</head>
<body>
    <div class="container">
        <img src="sefaozden.png" class="hero-img" alt="Dr. Necip Sefa Özden">
        <h2>Dr. Necip Sefa Özden</h2>
        <p style="font-size:1.15rem; line-height:1.7;">
            <?= nl2br(htmlspecialchars($icerik['hakkinda'])) ?>
        </p>
    </div>
</body>
</html>
