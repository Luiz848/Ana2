<?php
// anamenü için başlangıç kodu, modern ve responsive bir plastik cerrahi sitesi için temel HTML ve PHP yapısı
// Admin paneli ve dinamik içerik için altyapı hazır olacak
include 'baglan.php';
$icerik = $conn->query("SELECT * FROM site_icerik WHERE id=1")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assist. Prof. Dr. Necip Sefa Özden | Plastik, Rekonstrüktif ve Estetik Cerrahi</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            margin: 0;
            background: linear-gradient(135deg, #f7f7f7 60%, #eaf6ff 100%);
            color: #222;
        }
        .sticky-navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: #fff;
            box-shadow: 0 2px 16px #e0e0e0;
            animation: fadeInDown 0.7s;
        }
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        header {
            background: linear-gradient(120deg, #005b8f 60%, #e67e22 100%);
            color: #fff;
            padding: 0;
            text-align: center;
            position: relative;
            box-shadow: 0 4px 32px #b3d8ff44;
        }
        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 1200px;
            margin: 0 auto;
            padding: 2.2rem 2.5rem 1.2rem 2.5rem;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 1.2rem;
        }
        .logo img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            border: 4px solid #fff;
            box-shadow: 0 4px 16px #bbb;
            background: #fff;
        }
        .logo-text {
            font-size: 2.1rem;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-shadow: 0 2px 8px #005b8f33;
        }
        .social-icons {
            display: flex;
            gap: 1.2rem;
        }
        .social-icons a {
            color: #fff;
            font-size: 2rem;
            transition: color 0.2s, transform 0.2s;
            background: #005b8f;
            border-radius: 50%;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px #e67e2244;
        }
        .social-icons a:hover {
            color: #fff;
            background: #e67e22;
            transform: scale(1.18);
        }
        nav {
            display: flex;
            justify-content: center;
            gap: 2.2rem;
            padding: 1.1rem 0;
            background: #fff;
            box-shadow: 0 2px 8px #eee;
            position: relative;
            border-radius: 0 0 18px 18px;
        }
        nav a {
            color: #005b8f;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.18rem;
            padding: 0.6rem 1.3rem;
            border-radius: 8px;
            transition: background 0.2s, color 0.2s, box-shadow 0.2s;
        }
        nav a:hover, nav a.active {
            background: linear-gradient(90deg, #e67e22 60%, #005b8f 100%);
            color: #fff;
            box-shadow: 0 2px 12px #e67e2244;
        }
        .container {
            max-width: 1200px;
            margin: 2.5rem auto;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 32px #b3d8ff33;
            padding: 2.5rem;
        }
        .hero {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 2.5rem;
            background: linear-gradient(120deg, #eaf6ff 60%, #fff 100%);
            border-radius: 18px;
            box-shadow: 0 2px 16px #eaf6ff88;
            padding: 2.2rem 2rem;
            margin-bottom: 2.5rem;
            animation: fadeInUp 0.8s;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .hero img {
            width: 240px;
            border-radius: 50%;
            box-shadow: 0 4px 24px #e67e2244;
            border: 5px solid #e67e22;
            background: #fff;
        }
        .hero-info { flex: 1; }
        .section { margin-top: 3.5rem; }
        .section-title {
            color: #005b8f;
            font-size: 2rem;
            margin-bottom: 1.5rem;
            font-weight: 800;
            letter-spacing: 1px;
            text-shadow: 0 2px 8px #005b8f22;
        }
        .contact-form, .question-form {
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
            max-width: 420px;
        }
        .contact-form input, .contact-form textarea, .question-form input, .question-form textarea {
            padding: 0.9rem;
            border: 1.5px solid #e67e22;
            border-radius: 8px;
            font-size: 1.08rem;
            background: #f7f7f7;
            transition: border 0.2s;
        }
        .contact-form input:focus, .contact-form textarea:focus, .question-form input:focus, .question-form textarea:focus {
            border: 1.5px solid #005b8f;
            outline: none;
        }
        .contact-form button, .question-form button {
            background: linear-gradient(90deg, #005b8f 60%, #e67e22 100%);
            color: #fff;
            border: none;
            padding: 1rem;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s, box-shadow 0.2s;
            box-shadow: 0 2px 8px #e67e2244;
        }
        .contact-form button:hover, .question-form button:hover {
            background: linear-gradient(90deg, #e67e22 60%, #005b8f 100%);
            box-shadow: 0 4px 16px #005b8f33;
        }
        .map { margin-top: 2.5rem; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 16px #eaf6ff88; }
        footer {
            background: linear-gradient(90deg, #005b8f 60%, #e67e22 100%);
            color: #fff;
            text-align: center;
            padding: 2rem 0;
            margin-top: 3.5rem;
            border-radius: 0 0 18px 18px;
            font-size: 1.15rem;
            letter-spacing: 0.5px;
            box-shadow: 0 -2px 16px #b3d8ff33;
        }
        @media (max-width: 1100px) {
            .container { padding: 1.2rem; }
            .header-content { padding: 1.2rem; }
        }
        @media (max-width: 900px) {
            .header-content { flex-direction: column; gap: 1.2rem; padding: 1.2rem; }
            .hero { flex-direction: column; align-items: flex-start; padding: 1.2rem; }
        }
        @media (max-width: 700px) {
            .hero { flex-direction: column; align-items: flex-start; padding: 1rem; }
            .container { padding: 0.5rem; }
            .logo-text { font-size: 1.1rem; }
            .section-title { font-size: 1.3rem; }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <!-- Bootstrap 5 CSS for slider -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo">
                <img src="https://www.kirikkaletip.edu.tr/files/2022/12/19/20221219105913-1.jpg" alt="Dr. Necip Sefa Özden Logo">
                <span class="logo-text">Assist. Prof. Dr. Necip Sefa Özden</span>
            </div>
            <div class="social-icons">
                <a href="https://www.instagram.com/" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="https://www.facebook.com/" target="_blank" title="Facebook"><i class="fab fa-facebook"></i></a>
                <a href="https://wa.me/905054400658" target="_blank" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>
        <div style="font-size:1.1rem; font-weight:500; letter-spacing:0.5px; margin-bottom:1rem;">Plastik, Rekonstrüktif ve Estetik Cerrahi Uzmanı</div>
    </header>
    <div class="sticky-navbar">
        <nav>
            <a href="hakkinda.php">Hakkında</a>
            <a href="hizmetler.php">Hizmetler</a>
            <a href="iletisim.php">İletişim</a>
            <a href="anamenu.php#soru">Soru Sor</a>
            <a href="admin.php">Admin Paneli</a>
        </nav>
    </div>
    <div class="container">
        <!-- Görsel Slider Başlangıç -->
        <div id="mainSlider" class="carousel slide mb-4" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner rounded-4 shadow">
                <div class="carousel-item active">
                    <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=900&q=80" class="d-block w-100" alt="Estetik Cerrahi 1">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded-3 p-3">
                        <h5>Yüz Estetiği</h5>
                        <p>Modern tekniklerle doğal ve estetik sonuçlar.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://images.unsplash.com/photo-1515378791036-0648a3ef77b2?auto=format&fit=crop&w=900&q=80" class="d-block w-100" alt="Estetik Cerrahi 2">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded-3 p-3">
                        <h5>Meme Estetiği</h5>
                        <p>Sağlık ve güzellik için profesyonel çözümler.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://images.unsplash.com/photo-1464983953574-0892a716854b?auto=format&fit=crop&w=900&q=80" class="d-block w-100" alt="Estetik Cerrahi 3">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded-3 p-3">
                        <h5>Vücut Şekillendirme</h5>
                        <p>Hayalinizdeki görünüme ulaşın.</p>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#mainSlider" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Önceki</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#mainSlider" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Sonraki</span>
            </button>
        </div>
        <!-- Görsel Slider Bitiş -->
        <div class="hero">
            <img src="sefaozden.png" alt="Dr. Necip Sefa Özden" style="border:4px solid #e67e22; background:#fff;">
            <div class="hero-info">
                <h2 id="hakkinda">Dr. Necip Sefa Özden</h2>
                <p style="font-size:1.15rem; line-height:1.7;">
                    Kırıkkale Üniversitesi Tıp Fakültesi Plastik, Rekonstrüktif ve Estetik Cerrahi Anabilim Dalı’nda öğretim üyesi olarak görev yapan <b>Assist. Prof. Dr. Necip Sefa Özden</b>, estetik ve rekonstrüktif cerrahi alanında ulusal ve uluslararası birçok başarıya imza atmıştır.<br><br>
                    <b>Mezuniyet:</b> Hacettepe Üniversitesi Tıp Fakültesi<br>
                    <b>Uzmanlık:</b> Plastik, Rekonstrüktif ve Estetik Cerrahi<br>
                    <b>Çalıştığı Kurum:</b> Kırıkkale Üniversitesi Tıp Fakültesi<br>
                    <b>Deneyim:</b> Yüz, burun, meme estetiği, mikrocerrahi, el cerrahisi, cilt tümörleri ve yanık tedavisi başta olmak üzere çok sayıda başarılı operasyon.<br>
                    <b>Akademik Başarılar:</b> Ulusal ve uluslararası dergilerde yayımlanmış bilimsel makaleler, kongre sunumları ve ödüller.<br>
                    <b>Üyelikler:</b> Türk Plastik Rekonstrüktif ve Estetik Cerrahi Derneği, European Association of Plastic Surgeons (EURAPS).<br>
                    <b>İlgi Alanları:</b> Estetik cerrahi, rekonstrüktif cerrahi, mikrocerrahi, yara ve yanık tedavisi, botoks ve dolgu uygulamaları.<br>
                </p>
                <ul style="margin-top:1.2rem;">
                    <li><b>Telefon:</b> <a href="tel:+905054400658">+90 505 440 06 58</a></li>
                    <li><b>E-posta:</b> <a href="mailto:necipsefa.ozden@kirikkale.edu.tr">necipsefa.ozden@kirikkale.edu.tr</a></li>
                    <li><b>Adres:</b> Kırıkkale Üniversitesi Tıp Fakültesi Hastanesi, Kırıkkale</li>
                </ul>
                <div style="margin-top:1.2rem; color:#e67e22; font-size:1.05rem;">
                    <b>Admin Panel Giriş Bilgileri:</b> <br>
                    Kullanıcı Adı: <span style="color:#005b8f;">admin</span> <br>
                    Şifre: <span style="color:#005b8f;">admin123</span>
                </div>
            </div>
        </div>
        <div class="section" id="hizmetler">
            <div class="section-title">Hizmetler</div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 service-card text-center p-3">
                        <div class="service-icon mb-3"><i class="fa-solid fa-face-smile fa-2x"></i></div>
                        <h5 class="card-title">Yüz Estetiği</h5>
                        <p class="card-text">Doğal ve genç bir görünüm için modern yüz estetiği uygulamaları.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 service-card text-center p-3">
                        <div class="service-icon mb-3"><i class="fa-solid fa-nose fa-2x"></i></div>
                        <h5 class="card-title">Burun Estetiği (Rinoplasti)</h5>
                        <p class="card-text">Fonksiyonel ve estetik burun ameliyatları ile özgüveninizi artırın.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 service-card text-center p-3">
                        <div class="service-icon mb-3"><i class="fa-solid fa-person-breastfeeding fa-2x"></i></div>
                        <h5 class="card-title">Meme Estetiği</h5>
                        <p class="card-text">Meme büyütme, küçültme ve dikleştirme işlemleriyle estetik çözümler.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 service-card text-center p-3">
                        <div class="service-icon mb-3"><i class="fa-solid fa-hand-holding-medical fa-2x"></i></div>
                        <h5 class="card-title">El Cerrahisi ve Mikrocerrahi</h5>
                        <p class="card-text">El yaralanmaları, sinir ve damar onarımları için ileri cerrahi teknikler.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 service-card text-center p-3">
                        <div class="service-icon mb-3"><i class="fa-solid fa-burn fa-2x"></i></div>
                        <h5 class="card-title">Yara ve Yanık Tedavisi</h5>
                        <p class="card-text">Kronik yara ve yanıkların modern tedavi yöntemleri.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 service-card text-center p-3">
                        <div class="service-icon mb-3"><i class="fa-solid fa-syringe fa-2x"></i></div>
                        <h5 class="card-title">Botoks ve Dolgu</h5>
                        <p class="card-text">Kırışıklık tedavisi ve hacim kazandırıcı dolgu uygulamaları.</p>
                    </div>
                </div>
            </div>
            <style>
                .service-card {
                    transition: transform 0.2s, box-shadow 0.2s;
                    border-radius: 18px;
                    background: linear-gradient(135deg, #f7f7f7 70%, #eaf6ff 100%);
                }
                .service-card:hover {
                    transform: translateY(-8px) scale(1.03);
                    box-shadow: 0 8px 32px #b3d8ff;
                }
                .service-icon {
                    color: #005b8f;
                }
            </style>
        </div>
        <div class="section" id="iletisim">
            <div class="section-title">İletişim ve Randevu</div>
            <form class="contact-form" method="post" action="randevu_gonder.php">
                <input type="text" name="adsoyad" placeholder="Ad Soyad" required>
                <input type="email" name="email" placeholder="E-posta" required>
                <input type="tel" name="telefon" placeholder="Telefon" value="+90 505 440 06 58" required>
                <textarea name="mesaj" placeholder="Mesajınız" rows="4" required></textarea>
                <button type="submit">Randevu Talep Et</button>
            </form>
            <div class="map">
                <iframe src="https://www.google.com/maps?q=Kırıkkale+Tıp+Fakültesi&output=embed" width="100%" height="300" style="border:0; border-radius: 8px;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
        <div class="section" id="soru">
            <div class="section-title">Soru Sor</div>
            <form class="question-form" method="post" action="soru_gonder.php">
                <input type="text" name="adsoyad" placeholder="Ad Soyad" required>
                <input type="email" name="email" placeholder="E-posta" required>
                <textarea name="soru" placeholder="Sorunuz" rows="4" required></textarea>
                <button type="submit">Soruyu Gönder</button>
            </form>
        </div>
    </div>
    <footer>
        &copy; 2025 Assist. Prof. Dr. Necip Sefa Özden | Tüm hakları saklıdır.
    </footer>
    <!-- Bootstrap 5 JS for slider -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
