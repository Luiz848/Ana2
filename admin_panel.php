<?php
// Admin paneli: Dinamik içerik güncelleme ve yönetim ekranı
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin.php');
    exit;
}
include 'baglan.php';

// İçerik güncelleme işlemi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hakkinda = $conn->real_escape_string($_POST['hakkinda']);
    $hizmetler = $conn->real_escape_string($_POST['hizmetler']);
    $sql = "UPDATE site_icerik SET hakkinda='$hakkinda', hizmetler='$hizmetler' WHERE id=1";
    $conn->query($sql);
    $mesaj = 'İçerik başarıyla güncellendi!';
}
// Mevcut içerik çekiliyor
$icerik = $conn->query("SELECT * FROM site_icerik WHERE id=1")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Admin Paneli</title>
    <style>
        body { background: #f7f7f7; font-family: 'Montserrat', sans-serif; }
        .panel { max-width: 700px; margin: 40px auto; background: #fff; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 12px #ddd; }
        h2 { color: #005b8f; }
        textarea { width: 100%; min-height: 100px; padding: 0.7rem; border: 1px solid #ccc; border-radius: 6px; font-size: 1rem; margin-bottom: 1rem; }
        button { background: #005b8f; color: #fff; border: none; padding: 0.8rem 2rem; border-radius: 6px; font-size: 1rem; font-weight: 600; cursor: pointer; }
        button:hover { background: #e67e22; }
        .success { color: #27ae60; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <div class="panel">
        <h2>İçerik Yönetimi</h2>
        <?php if (isset($mesaj)) echo '<div class="success">'.$mesaj.'</div>'; ?>
        <form method="post">
            <label>Hakkında Bölümü</label>
            <textarea name="hakkinda" required><?= htmlspecialchars($icerik['hakkinda']) ?></textarea>
            <label>Hizmetler Bölümü</label>
            <textarea name="hizmetler" required><?= htmlspecialchars($icerik['hizmetler']) ?></textarea>
            <button type="submit">Kaydet</button>
        </form>
    </div>
</body>
</html>
