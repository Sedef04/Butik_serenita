<?php
require_once 'includes/functions.php';
$id = (int)($_SESSION['son_siparis'] ?? 0);
$st = $pdo->prepare('SELECT * FROM siparisler WHERE id = ?'); $st->execute([$id]); $s = $st->fetch();
if (!$s) { header('Location: index.php'); exit; }
$kal = $pdo->prepare('SELECT * FROM siparis_urunleri WHERE siparis_id = ?'); $kal->execute([$id]); $kal = $kal->fetchAll();
$baslik = 'Sipariş alındı'; $bant = true;
require 'includes/header.php';
?>
<div class="kap dar">
  <h2>Teşekkür ederiz, siparişiniz alındı.</h2>
  <p>Sipariş numaranız: <strong><?= $id ?></strong> · Toplam: <strong><?= tl($s['toplam']) ?></strong> · Ödeme: <?= $s['odeme'] === 'havale' ? 'Banka havalesi / EFT' : 'Kapıda ödeme' ?></p>
  <?php if ($s['odeme'] === 'havale'): ?><div class="bildirim">Havale açıklamasına sipariş numaranızı yazın. Ödeme onaylanınca siparişiniz hazırlanır.</div><?php endif; ?>
  <table class="tablo"><?php foreach ($kal as $k): ?><tr><td><?= e($k['urun_ad']) ?> (<?= e($k['beden']) ?>) × <?= (int)$k['adet'] ?></td><td><?= tl($k['fiyat'] * $k['adet']) ?></td></tr><?php endforeach; ?></table>
</div>
<?php require 'includes/footer.php'; ?>
