<?php
include 'baglan.php';
$icerik = $conn->query("SELECT * FROM site_icerik WHERE id=1")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>İletişim | Dr. Necip Sefa Özden</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Montserrat', sans-serif; background: #f7f7f7; }
        .container { max-width: 700px; margin: 40px auto; background: #fff; border-radius: 12px; box-shadow: 0 2px 16px #ddd; padding: 2.5rem; }
        h2 { color: #005b8f; margin-bottom: 1.5rem; }
        .contact-info { font-size: 1.1rem; margin-bottom: 2rem; }
        .contact-info a { color: #e67e22; text-decoration: none; }
        .contact-info a:hover { text-decoration: underline; }
        .whatsapp-btn { display: inline-block; background: #25d366; color: #fff; padding: 0.7rem 1.5rem; border-radius: 8px; font-size: 1.1rem; font-weight: 600; text-decoration: none; margin-top: 1rem; transition: background 0.2s; }
        .whatsapp-btn:hover { background: #128c7e; }
        @media (max-width: 700px) { .container { padding: 1rem; } }
    </style>
</head>
<body>
    <div class="container">
        <h2>İletişim</h2>
        <div class="contact-info">
            <div><b>Telefon:</b> <a href="tel:+905054400658">+90 505 440 06 58</a></div>
            <div><b>E-posta:</b> <a href="mailto:necipsefa.ozden@kirikkale.edu.tr">necipsefa.ozden@kirikkale.edu.tr</a></div>
            <div><b>Adres:</b> Kırıkkale Üniversitesi Tıp Fakültesi Hastanesi, Kırıkkale</div>
        </div>
        <a class="whatsapp-btn" href="https://wa.me/905054400658" target="_blank"><i class="fab fa-whatsapp"></i> WhatsApp ile İletişime Geç</a>
    </div>
</body>
</html>
