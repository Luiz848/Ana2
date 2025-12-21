<?php
include 'baglan.php';
$icerik = $conn->query("SELECT * FROM site_icerik WHERE id=1")->fetch_assoc();
$hizmetler = explode("\n", $icerik['hizmetler']);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Hizmetler | Dr. Necip Sefa Özden</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Montserrat', sans-serif; background: #f7f7f7; }
        .container { max-width: 900px; margin: 40px auto; background: #fff; border-radius: 12px; box-shadow: 0 2px 16px #ddd; padding: 2.5rem; }
        h2 { color: #005b8f; margin-bottom: 1.5rem; }
        .service-list { list-style: none; padding: 0; }
        .service-list li { background: #eaf6ff; margin-bottom: 1rem; padding: 1rem 1.5rem; border-radius: 10px; font-size: 1.1rem; box-shadow: 0 2px 8px #e0e0e0; }
        @media (max-width: 700px) { .container { padding: 1rem; } }
    </style>
</head>
<body>
    <div class="container">
        <h2>Hizmetler</h2>
        <ul class="service-list">
            <?php foreach($hizmetler as $hizmet): ?>
                <li><?= htmlspecialchars($hizmet) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>
