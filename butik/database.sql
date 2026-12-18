CREATE DATABASE IF NOT EXISTS butik CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci;
USE butik;

CREATE TABLE kategoriler (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ad VARCHAR(80) NOT NULL,
  slug VARCHAR(80) NOT NULL UNIQUE
);
CREATE TABLE urunler (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ad VARCHAR(200) NOT NULL,
  aciklama TEXT,
  fiyat DECIMAL(10,2) NOT NULL,
  indirimli_fiyat DECIMAL(10,2) NULL,
  gorsel VARCHAR(120) NOT NULL DEFAULT '',
  kategori_id INT NULL,
  eklenme DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (kategori_id) REFERENCES kategoriler(id) ON DELETE SET NULL
);
CREATE TABLE urun_bedenleri (
  id INT AUTO_INCREMENT PRIMARY KEY,
  urun_id INT NOT NULL,
  beden VARCHAR(10) NOT NULL,
  stok INT NOT NULL DEFAULT 0,
  UNIQUE (urun_id, beden),
  FOREIGN KEY (urun_id) REFERENCES urunler(id) ON DELETE CASCADE
);
CREATE TABLE siparisler (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ad_soyad VARCHAR(120) NOT NULL,
  telefon VARCHAR(30) NOT NULL,
  eposta VARCHAR(120) NOT NULL,
  adres TEXT NOT NULL,
  odeme VARCHAR(20) NOT NULL,
  notu TEXT,
  toplam DECIMAL(10,2) NOT NULL,
  durum VARCHAR(20) NOT NULL DEFAULT 'Yeni',
  tarih DATETIME DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE siparis_urunleri (
  id INT AUTO_INCREMENT PRIMARY KEY,
  siparis_id INT NOT NULL,
  urun_id INT NULL,
  urun_ad VARCHAR(200) NOT NULL,
  beden VARCHAR(10) NOT NULL,
  adet INT NOT NULL,
  fiyat DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (siparis_id) REFERENCES siparisler(id) ON DELETE CASCADE
);
CREATE TABLE yoneticiler (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kullanici_adi VARCHAR(50) NOT NULL UNIQUE,
  sifre VARCHAR(255) NOT NULL
);

INSERT INTO kategoriler (ad, slug) VALUES ('Abiye','abiye'),('Gala Elbiseleri','gala'),('Mezuniyet Elbiseleri','mezuniyet'),('Düğün Elbiseleri','dugun');

INSERT INTO urunler (ad, aciklama, fiyat, indirimli_fiyat, gorsel, kategori_id) VALUES
('Bordo Dantel İp Askılı Abiye Elbise','İnce ip askılı, göğüs kısmı büzgülü bordo dantel uzun abiye.',8500,8000,'urun1.jpg',1),
('Buz Mavisi Kalp Yaka Drapeli Abiye Elbise','Kalp yaka, düşük omuzlu, belden asimetrik volan ve drape detaylı pastel buz mavisi uzun abiye.',11300,10600,'urun2.jpg',3),
('Duman Mavisi Pelerin Kollu Drapeli Şifon Abiye Elbise','Pelerin kollu, belde toka detaylı drapeli şifon uzun abiye.',10000,9500,'urun3.jpg',3),
('Ekru / Fildişi Çiçek Detaylı Saten Abiye Elbise','Kare yaka, kalın askılı, belinde 3 boyutlu çiçek detayı bulunan parlak saten katlı uzun elbise.',10000,9400,'urun4.jpg',4),
('Gümüş Gri Simli Kare Yaka Abiye Elbise','Kare yaka, ışıltılı simli kumaşlı uzun balo abiyesi.',15000,13500,'urun5.jpg',2),
('Haki / Küf Yeşili İnci Zincirli Degaje Yaka Abiye Elbise','Degaje yaka, omuzlarda inci zincir detaylı, sırt dekolteli uzun abiye.',10200,9600,'urun6.jpg',1),
('Lacivert İnci Çift Yırtmaçlı Korse Abiye Elbise','Korseli saten gövde, omuzlarda inci işlemeli, çift yırtmaçlı özel tasarım abiye.',16400,16000,'urun7.jpg',2),
('Yeşil 3D Çiçekli Tül Pelerin Kollu Abiye Elbise','Pelerin kollu, 3 boyutlu çiçek işlemeli tül balo abiyesi.',13000,11800,'urun8.jpg',4);

INSERT INTO urun_bedenleri (urun_id, beden, stok)
SELECT u.id, b.beden, 5 FROM urunler u CROSS JOIN (SELECT 'S' beden UNION SELECT 'M' UNION SELECT 'L') b;
