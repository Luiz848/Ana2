<?php
include 'baglan.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adsoyad = $conn->real_escape_string($_POST['adsoyad']);
    $email = $conn->real_escape_string($_POST['email']);
    $soru = $conn->real_escape_string($_POST['soru']);
    $tarih = date('Y-m-d H:i:s');
    $conn->query("INSERT INTO sorular (adsoyad, email, soru, tarih) VALUES ('$adsoyad', '$email', '$soru', '$tarih')");
    header('Location: anamenu.php?sorugonderildi=1');
    exit;
}
?>