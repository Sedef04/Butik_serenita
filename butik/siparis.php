<?php
require_once 'includes/functions.php';
[$satirlar, $toplam] = sepet_satirlari();
if (!$satirlar) { header('Location: sepet.php'); exit; }
$hata = ''; $v = ['ad_soyad' => '', 'telefon' => '', 'eposta' => '', 'adres' => '', 'odeme' => 'havale', 'notu' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($v as $k => $_) $v[$k] = trim($_POST[$k] ?? '');
    if (!in_array($v['odeme'], ['havale', 'kapida'], true)) $v['odeme'] = 'havale';
    if ($v['ad_soyad'] === '' || $v['telefon'] === '' || $v['adres'] === '') $hata = 'Ad soyad, telefon ve adres zorunludur.';
    elseif (!filter_var($v['eposta'], FILTER_VALIDATE_EMAIL)) $hata = 'Geçerli bir e-posta adresi girin.';
    else {
        try {
            $pdo->beginTransaction();
            $yeniToplam = 0;
            foreach ($satirlar as $s) {  // stok kilitlenip tekrar kontrol edilir
                $st = $pdo->prepare('SELECT stok FROM urun_bedenleri WHERE urun_id = ? AND beden = ? FOR UPDATE');
                $st->execute([$s['u']['id'], $s['beden']]);
                if ((int)$st->fetchColumn() < $s['adet']) throw new Exception($s['u']['ad'] . ' (' . $s['beden'] . ') için yeterli stok kalmadı.');
                $yeniToplam += $s['ara'];
            }
            $pdo->prepare('INSERT INTO siparisler (ad_soyad, telefon, eposta, adres, odeme, notu, toplam) VALUES (?,?,?,?,?,?,?)')
                ->execute([$v['ad_soyad'], $v['telefon'], $v['eposta'], $v['adres'], $v['odeme'], $v['notu'], $yeniToplam]);
            $sid = (int)$pdo->lastInsertId();
            foreach ($satirlar as $s) {
                $pdo->prepare('INSERT INTO siparis_urunleri (siparis_id, urun_id, urun_ad, beden, adet, fiyat) VALUES (?,?,?,?,?,?)')
                    ->execute([$sid, $s['u']['id'], $s['u']['ad'], $s['beden'], $s['adet'], $s['fiyat']]);
                $pdo->prepare('UPDATE urun_bedenleri SET stok = stok - ? WHERE urun_id = ? AND beden = ?')
                    ->execute([$s['adet'], $s['u']['id'], $s['beden']]);
            }
            $pdo->commit();
            $_SESSION['sepet'] = []; $_SESSION['son_siparis'] = $sid;
            header('Location: siparis-tamam.php'); exit;
        } catch (Exception $ex) { $pdo->rollBack(); $hata = $ex->getMessage(); }
    }
}
$baslik = 'Ödeme'; $bant = true;
require 'includes/header.php';
?>
<div class="kap"><div class="iki">
  <form method="post"><?= csrf_field() ?>
    <?php if ($hata): ?><div class="bildirim"><?= e($hata) ?></div><?php endif; ?>
    <div class="form-satir"><label>Ad soyad</label><input name="ad_soyad" value="<?= e($v['ad_soyad']) ?>" required></div>
    <div class="form-satir"><label>Telefon</label><input name="telefon" value="<?= e($v['telefon']) ?>" required></div>
    <div class="form-satir"><label>E-posta</label><input type="email" name="eposta" value="<?= e($v['eposta']) ?>" required></div>
    <div class="form-satir"><label>Teslimat adresi</label><textarea name="adres" rows="3" required><?= e($v['adres']) ?></textarea></div>
    <div class="form-satir"><label>Ödeme yöntemi</label><select name="odeme">
      <option value="havale" <?= $v['odeme'] === 'havale' ? 'selected' : '' ?>>Banka havalesi / EFT</option>
      <option value="kapida" <?= $v['odeme'] === 'kapida' ? 'selected' : '' ?>>Kapıda ödeme</option></select></div>
    <div class="form-satir"><label>Sipariş notu (isteğe bağlı)</label><textarea name="notu" rows="2"><?= e($v['notu']) ?></textarea></div>
    <button class="dugme" type="submit">Siparişi ver</button>
  </form>
  <div class="ozet"><h3>Sipariş özeti</h3>
    <?php foreach ($satirlar as $s): ?><div class="satir"><span><?= e($s['u']['ad']) ?> (<?= e($s['beden']) ?>) × <?= (int)$s['adet'] ?></span><span><?= tl($s['ara']) ?></span></div><?php endforeach; ?>
    <div class="satir toplam"><span>Toplam</span><span><?= tl($toplam) ?></span></div>
  </div>
</div></div>
<?php require 'includes/footer.php'; ?>
