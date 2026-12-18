<?php
require '_auth.php';
$durumlar = ['Yeni', 'Ödeme bekleniyor', 'Hazırlanıyor', 'Kargoya verildi', 'Tamamlandı', 'İptal'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (in_array($_POST['durum'] ?? '', $durumlar, true)) $pdo->prepare('UPDATE siparisler SET durum = ? WHERE id = ?')->execute([$_POST['durum'], (int)$_POST['id']]);
    header('Location: siparisler.php'); exit;
}
$siparisler = $pdo->query('SELECT * FROM siparisler ORDER BY id DESC')->fetchAll();
admin_ust('Siparişler');
if (!$siparisler) echo '<p>Henüz sipariş yok.</p>';
foreach ($siparisler as $s):
    $k = $pdo->prepare('SELECT * FROM siparis_urunleri WHERE siparis_id = ?'); $k->execute([$s['id']]); ?>
  <div class="ozet" style="margin-bottom:1.25rem">
    <h3>Sipariş #<?= (int)$s['id'] ?> · <?= tl($s['toplam']) ?></h3>
    <p><?= e($s['ad_soyad']) ?> · <?= e($s['telefon']) ?> · <?= e($s['eposta']) ?><br><?= nl2br(e($s['adres'])) ?><br>
       Ödeme: <?= $s['odeme'] === 'havale' ? 'Havale/EFT' : 'Kapıda' ?> · <?= e($s['tarih']) ?><?= $s['notu'] ? '<br>Not: ' . e($s['notu']) : '' ?></p>
    <ul><?php foreach ($k as $r): ?><li><?= e($r['urun_ad']) ?> (<?= e($r['beden']) ?>) × <?= (int)$r['adet'] ?> — <?= tl($r['fiyat'] * $r['adet']) ?></li><?php endforeach; ?></ul>
    <form method="post" style="display:flex;gap:.75rem;max-width:420px"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
      <select name="durum"><?php foreach ($durumlar as $d): ?><option <?= $d === $s['durum'] ? 'selected' : '' ?>><?= e($d) ?></option><?php endforeach; ?></select>
      <button class="dugme" type="submit">Güncelle</button></form>
  </div>
<?php endforeach; admin_alt(); ?>
