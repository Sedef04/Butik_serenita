<?php
$baslik = 'Anasayfa';
require 'includes/header.php';
$kats = $pdo->query("SELECT k.*, (SELECT gorsel FROM urunler WHERE kategori_id = k.id ORDER BY id LIMIT 1) gorsel FROM kategoriler k")->fetchAll();
$yeni = $pdo->query('SELECT * FROM urunler ORDER BY id DESC LIMIT 6')->fetchAll();
?>
<section class="hero"><div class="hero-ic">
  <p>Yeni sezon koleksiyonu</p>
  <h1>Zamansız zarafet, en özel anlarınız için</h1>
  <p>İnce işçilikle hazırlanan saten, şifon ve tül tasarımlarla gecenin en ışıltılı yıldızı olun.</p>
  <a class="dugme" href="magaza.php">Koleksiyonu keşfet</a>
</div></section>
<section class="kategoriler"><h2>Özel dikim elbiselerimiz</h2><div class="kat-izgara">
<?php foreach ($kats as $k): ?>
  <a class="kat" href="magaza.php?kategori=<?= e($k['slug']) ?>">
    <div class="kart-gorsel"><?php if ($k['gorsel']): ?><img src="<?= BASE_URL ?>/assets/img/urunler/<?= e($k['gorsel']) ?>" alt=""><?php endif; ?></div>
    <h3><?= e($k['ad']) ?></h3><span>Keşfet</span>
  </a>
<?php endforeach; ?></div></section>
<div class="kap"><h2>Yeni gelenler</h2><div class="izgara"><?php foreach ($yeni as $u) urun_karti($u); ?></div></div>
<?php require 'includes/footer.php'; ?>
