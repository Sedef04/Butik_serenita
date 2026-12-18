<?php
$baslik = 'Mağaza'; $bant = true;
require 'includes/header.php';
$slug = $_GET['kategori'] ?? '';
$sirala = ['yeni' => 'u.id DESC', 'ucuz' => 'COALESCE(NULLIF(u.indirimli_fiyat,0),u.fiyat) ASC', 'pahali' => 'COALESCE(NULLIF(u.indirimli_fiyat,0),u.fiyat) DESC'];
$sk = $_GET['sirala'] ?? 'yeni'; if (!isset($sirala[$sk])) $sk = 'yeni';
$sql = 'SELECT u.* FROM urunler u LEFT JOIN kategoriler k ON k.id = u.kategori_id' . ($slug ? ' WHERE k.slug = ?' : '') . ' ORDER BY ' . $sirala[$sk];
$st = $pdo->prepare($sql); $st->execute($slug ? [$slug] : []);
$urunler = $st->fetchAll();
$kats = $pdo->query('SELECT * FROM kategoriler')->fetchAll();
?>
<div class="kap">
  <form method="get" style="display:flex;gap:1rem;justify-content:space-between;align-items:center;margin-bottom:2rem">
    <p><?= count($urunler) ?> ürün gösteriliyor</p>
    <div style="display:flex;gap:.75rem">
      <select name="kategori" onchange="this.form.submit()"><option value="">Tüm kategoriler</option>
      <?php foreach ($kats as $k): ?><option value="<?= e($k['slug']) ?>" <?= $slug === $k['slug'] ? 'selected' : '' ?>><?= e($k['ad']) ?></option><?php endforeach; ?></select>
      <select name="sirala" onchange="this.form.submit()">
        <option value="yeni" <?= $sk === 'yeni' ? 'selected' : '' ?>>Yeniden eskiye</option>
        <option value="ucuz" <?= $sk === 'ucuz' ? 'selected' : '' ?>>Fiyat: düşükten yükseğe</option>
        <option value="pahali" <?= $sk === 'pahali' ? 'selected' : '' ?>>Fiyat: yüksekten düşüğe</option>
      </select>
    </div>
  </form>
  <div class="izgara"><?php foreach ($urunler as $u) urun_karti($u); ?></div>
  <?php if (!$urunler): ?><p>Bu kategoride henüz ürün yok.</p><?php endif; ?>
</div>
<?php require 'includes/footer.php'; ?>
