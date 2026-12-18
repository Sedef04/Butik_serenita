<?php
require_once 'includes/functions.php';
$st = $pdo->prepare('SELECT u.*, k.ad kategori FROM urunler u LEFT JOIN kategoriler k ON k.id = u.kategori_id WHERE u.id = ?');
$st->execute([(int)($_GET['id'] ?? 0)]);
$u = $st->fetch();
if (!$u) { http_response_code(404); $baslik = 'Ürün bulunamadı'; require 'includes/header.php'; echo '<div class="kap"><p>Bu ürün bulunamadı. <a href="magaza.php">Mağazaya dön</a></p></div>'; require 'includes/footer.php'; exit; }
$bedenler = $pdo->prepare('SELECT * FROM urun_bedenleri WHERE urun_id = ? ORDER BY FIELD(beden,"XS","S","M","L","XL","XXL"), beden');
$bedenler->execute([$u['id']]); $bedenler = $bedenler->fetchAll();
$baslik = $u['ad'];
require 'includes/header.php';
?>
<div class="kap"><div class="urun">
  <div class="kart-gorsel"><?php if (indirimli($u)): ?><span class="rozet">İNDİRİM</span><?php endif; ?>
    <img src="<?= BASE_URL ?>/assets/img/urunler/<?= e($u['gorsel']) ?>" alt="<?= e($u['ad']) ?>"></div>
  <div>
    <h1><?= e($u['ad']) ?></h1>
    <p class="fiyat"><?php if (indirimli($u)): ?><del><?= tl($u['fiyat']) ?></del> <?php endif; ?><?= tl(fiyat($u)) ?></p>
    <p><?= e($u['aciklama']) ?></p>
    <?php if (!empty($_GET['hata'])): ?><div class="bildirim"><?= e($_GET['hata']) ?></div><?php endif; ?>
    <form method="post" action="sepet.php">
      <?= csrf_field() ?><input type="hidden" name="islem" value="ekle"><input type="hidden" name="urun_id" value="<?= (int)$u['id'] ?>">
      <div class="beden-satir">
        <div><label for="beden">Beden</label>
          <select name="beden" id="beden" required><option value="">Beden seçin</option>
          <?php foreach ($bedenler as $b): ?><option value="<?= e($b['beden']) ?>" <?= $b['stok'] < 1 ? 'disabled' : '' ?>><?= e($b['beden']) ?><?= $b['stok'] < 1 ? ' (tükendi)' : '' ?></option><?php endforeach; ?></select></div>
        <div class="adet"><label for="adet">Adet</label><input type="number" id="adet" name="adet" value="1" min="1" max="5"></div>
      </div>
      <button class="dugme" type="submit">Sepete ekle</button>
    </form>
    <p style="margin-top:1.5rem"><a href="beden-tablosu.php">Beden tablosu</a></p>
    <?php if ($u['kategori']): ?><p>Kategori: <?= e($u['kategori']) ?></p><?php endif; ?>
  </div>
</div></div>
<?php require 'includes/footer.php'; ?>
