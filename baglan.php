<?php
// MySQL veritabanı bağlantısı için bilgiler

$servername = "localhost";
$username = "necipsef_ozden1";
$password = "Ozden1984!!";
$dbname = "necipsef_ozden2";

// Bağlantıyı oluştur
$conn = new mysqli($servername, $username, $password, $dbname);

// Bağlantıyı kontrol et
if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}
// Bağlantı başarılı
?>
