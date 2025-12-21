<?php
// Basit bir admin paneli giriş sayfası (geliştirilebilir)
session_start();
if (isset($_POST['kullanici']) && isset($_POST['sifre'])) {
    if ($_POST['kullanici'] === 'admin' && $_POST['sifre'] === 'admin123') {
        $_SESSION['admin'] = true;
        header('Location: admin_panel.php');
        exit;
    } else {
        $hata = 'Kullanıcı adı veya şifre hatalı!';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Admin Giriş</title>
    <style>
        body { background: #f7f7f7; font-family: 'Montserrat', sans-serif; }
        .login-container { max-width: 350px; margin: 100px auto; background: #fff; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 12px #ddd; }
        h2 { text-align: center; color: #005b8f; }
        input { width: 100%; padding: 0.7rem; margin: 0.5rem 0; border: 1px solid #ccc; border-radius: 6px; }
        button { width: 100%; background: #005b8f; color: #fff; border: none; padding: 0.8rem; border-radius: 6px; font-size: 1rem; font-weight: 600; cursor: pointer; margin-top: 1rem; }
        button:hover { background: #e67e22; }
        .error { color: #e74c3c; text-align: center; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Admin Giriş</h2>
        <?php if (isset($hata)) echo '<div class="error">'.$hata.'</div>'; ?>
        <form method="post">
            <input type="text" name="kullanici" placeholder="Kullanıcı Adı" required>
            <input type="password" name="sifre" placeholder="Şifre" required>
            <button type="submit">Giriş Yap</button>
        </form>
    </div>
</body>
</html>
