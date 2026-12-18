<?php
require_once 'includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $islem = $_POST['islem'] ?? '';
    if ($islem === 'ekle') {
        $id = (int)($_POST['urun_id'] ?? 0); $beden = trim($_POST['beden'] ?? ''); $adet = max(1, min(5, (int)($_POST['adet'] ?? 1)));
        $st = $pdo->prepare('SELECT stok FROM urun_bedenleri WHERE urun_id = ? AND beden = ?'); $st->execute([$id, $beden]);
        $stok = $st->fetchColumn();
        if ($beden === '' || $stok === false) { header('Location: urun.php?id=' . $id . '&hata=' . urlencode('Lütfen bir beden seçin.')); exit; }
        $k = $id . '-' . $beden; $mevcut = $_SESSION['sepet'][$k]['adet'] ?? 0;
        if ($mevcut + $adet > $stok) { header('Location: urun.php?id=' . $id . '&hata=' . urlencode('Bu bedenden yeterli stok yok.')); exit; }
        $_SESSION['sepet'][$k] = ['id' => $id, 'beden' => $beden, 'adet' => $mevcut + $adet];
    } elseif ($islem === 'sil') {
        unset($_SESSION['sepet'][$_POST['anahtar'] ?? '']);
    } elseif ($islem === 'guncelle') {
        foreach ($_POST['adet'] ?? [] as $k => $a) if (isset($_SESSION['sepet'][$k])) {
            $a = max(0, min(5, (int)$a));
            if ($a === 0) unset($_SESSION['sepet'][$k]); else $_SESSION['sepet'][$k]['adet'] = $a;
        }
    }
    header('Location: sepet.php'); exit;
}
$baslik = 'Sepetim'; $bant = true;
require 'includes/header.php';
[$satirlar, $toplam] = sepet_satirlari();
?>
<div class="kap">
<?php if (!$satirlar): ?>
  <p>Sepetiniz boş.</p><a class="dugme" href="magaza.php">Alışverişe başla</a>
<?php else: ?>
  <div class="iki">
    <form method="post"><?= csrf_field() ?><input type="hidden" name="islem" value="guncelle">
      <table class="tablo"><tr><th></th><th>Ürün</th><th>Fiyat</th><th>Adet</th><th>Ara toplam</th></tr>
      <?php foreach ($satirlar as $s): ?><tr>
        <td><img src="<?= BASE_URL ?>/assets/img/urunler/<?= e($s['u']['gorsel']) ?>" alt=""></td>
        <td><a href="urun.php?id=<?= (int)$s['u']['id'] ?>"><?= e($s['u']['ad']) ?></a><br><small>Beden: <?= e($s['beden']) ?></small></td>
        <td><?= tl($s['fiyat']) ?></td>
        <td style="width:90px"><input type="number" name="adet[<?= e($s['key']) ?>]" value="<?= (int)$s['adet'] ?>" min="0" max="5"></td>
        <td><?= tl($s['ara']) ?></td></tr>
      <?php endforeach; ?></table>
      <p style="display:flex;gap:1rem;margin-top:1rem"><button class="dugme" type="submit">Sepeti güncelle</button></p>
    </form>
    <div class="ozet"><h3>Sepet toplamları</h3>
      <div class="satir"><span>Ara toplam</span><span><?= tl($toplam) ?></span></div>
      <div class="satir"><span>Kargo</span><span>Ücretsiz</span></div>
      <div class="satir toplam"><span>Toplam</span><span><?= tl($toplam) ?></span></div>
      <p><a class="dugme" style="display:block;text-align:center" href="siparis.php">Siparişi tamamla</a></p>
    </div>
  </div>
<?php endif; ?>
</div>
<?php require 'includes/footer.php'; ?>
