-- Kullanıcılar tablosu: roller ve yetkiler için
-- Şifreler hashlenmiş olarak saklanmalıdır (ör: PHP password_hash ile)
CREATE TABLE `kullanicilar` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `kullanici_adi` VARCHAR(50) NOT NULL UNIQUE,
  `sifre` VARCHAR(255) NOT NULL, -- Hashli şifre
  `adsoyad` VARCHAR(100) NOT NULL,
  `rol` ENUM('superadmin','admin','moderator') NOT NULL DEFAULT 'moderator',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Örnek kullanıcılar (şifreler hashli, örnek hashler: 'superadmin123', 'admin123', 'mod123')
INSERT INTO `kullanicilar` (`kullanici_adi`, `sifre`, `adsoyad`, `rol`) VALUES
('superadmin', '$2y$10$QWERTYUIOPLKJHGFDSAZXCVBNM1234567890qwertyuiop', 'Süper Admin', 'superadmin'),
('admin', '$2y$10$ASDFGHJKLZXCVBNMQWERTYUIOP1234567890asdfghjkl', 'Admin Kullanıcı', 'admin'),
('mod', '$2y$10$ZXCVBNMASDFGHJKLQWERTYUIOP1234567890zxcvbnmasd', 'Moderatör', 'moderator');
-- Not: Gerçek hashler için PHP'de password_hash('sifre', PASSWORD_DEFAULT) kullanın.
