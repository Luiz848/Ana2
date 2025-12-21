<?php
// Admin panelde soruları listeleyecek sayfa
include 'baglan.php';
session_start();
if (!isset($_SESSION['admin'])) { header('Location: admin.php'); exit; }
$sorular = $conn->query("SELECT * FROM sorular ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Gelen Sorular | Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f7f7f7; font-family: 'Montserrat', sans-serif; }
        .container { max-width: 900px; margin: 40px auto; background: #fff; border-radius: 12px; box-shadow: 0 2px 16px #ddd; padding: 2rem; }
        h2 { color: #005b8f; margin-bottom: 2rem; }
        .soru-card { border-left: 5px solid #e67e22; margin-bottom: 1.5rem; background: #f9f9f9; border-radius: 8px; padding: 1rem 1.5rem; }
        .soru-header { font-weight: 600; color: #005b8f; }
        .soru-eposta { color: #888; font-size: 0.95rem; }
        .soru-tarih { color: #aaa; font-size: 0.9rem; float: right; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Gelen Sorular</h2>
        <?php while($soru = $sorular->fetch_assoc()): ?>
            <div class="soru-card">
                <div class="soru-header">
                    <?= htmlspecialchars($soru['adsoyad']) ?> <span class="soru-eposta">(<?= htmlspecialchars($soru['email']) ?>)</span>
                    <span class="soru-tarih"><?= htmlspecialchars($soru['tarih']) ?></span>
                </div>
                <div style="margin-top:0.7rem; font-size:1.08rem; color:#333;">
                    <?= nl2br(htmlspecialchars($soru['soru'])) ?>
                </div>
            </div>
        <?php endwhile; ?>
        <?php if($sorular->num_rows == 0): ?>
            <div class="alert alert-info">Henüz soru gelmedi.</div>
        <?php endif; ?>
    </div>
</body>
</html>
