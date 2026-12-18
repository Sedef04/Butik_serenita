<?php
require '_auth.php';
$id = (int)($_GET['id'] ?? 0);
$u = ['ad' => '', 'aciklama' => '', 'fiyat' => '', 'indirimli_fiyat' => '', 'gorsel' => '', 'kategori_id' => ''];
$stoklar = ['S' => 0, 'M' => 0, 'L' => 0, 'XL' => 0];
if ($id) {
    $st = $pdo->prepare('SELECT * FROM urunler WHERE id = ?'); $st->execute([$id]); $u = $st->fetch() ?: exit('Ürün yok');
    $st = $pdo->prepare('SELECT beden, stok FROM urun_bedenleri WHERE urun_id = ?'); $st->execute([$id]);
    foreach ($st->fetchAll() as $b) $stoklar[$b['beden']] = $b['stok'];
}
$hata = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $ad = trim($_POST['ad']); $ac = trim($_POST['aciklama']); $fi = (float)$_POST['fiyat'];
    $ind = $_POST['indirimli_fiyat'] !== '' ? (float)$_POST['indirimli_fiyat'] : null;
    $kat = (int)$_POST['kategori_id'] ?: null; $gorsel = $u['gorsel'];
    if ($ad === '' || $fi <= 0) $hata = 'Ad ve fiyat zorunludur.';
    if (!$hata && !empty($_FILES['gorsel']['name'])) {
        $uz = strtolower(pathinfo($_FILES['gorsel']['name'], PATHINFO_EXTENSION));
        if (!in_array($uz, ['jpg', 'jpeg', 'png', 'webp'], true) || !@getimagesize($_FILES['gorsel']['tmp_name'])) $hata = 'Yalnızca jpg, png veya webp görsel yükleyin.';
        else { $gorsel = bin2hex(random_bytes(8)) . '.' . $uz; move_uploaded_file($_FILES['gorsel']['tmp_name'], __DIR__ . '/../assets/img/urunler/' . $gorsel); }
    }
    if (!$hata) {
        if ($id) $pdo->prepare('UPDATE urunler SET ad=?, aciklama=?, fiyat=?, indirimli_fiyat=?, gorsel=?, kategori_id=? WHERE id=?')->execute([$ad, $ac, $fi, $ind, $gorsel, $kat, $id]);
        else { $pdo->prepare('INSERT INTO urunler (ad, aciklama, fiyat, indirimli_fiyat, gorsel, kategori_id) VALUES (?,?,?,?,?,?)')->execute([$ad, $ac, $fi, $ind, $gorsel, $kat]); $id = (int)$pdo->lastInsertId(); }
        foreach ($stoklar as $b => $_) {
            $pdo->prepare('INSERT INTO urun_bedenleri (urun_id, beden, stok) VALUES (?,?,?) ON DUPLICATE KEY UPDATE stok = VALUES(stok)')->execute([$id, $b, max(0, (int)($_POST['stok'][$b] ?? 0))]);
        }
        header('Location: index.php'); exit;
    }
    $u = array_merge($u, ['ad' => $ad, 'aciklama' => $ac, 'fiyat' => $fi, 'indirimli_fiyat' => $ind, 'kategori_id' => $kat]);
}
$kats = $pdo->query('SELECT * FROM kategoriler')->fetchAll();
admin_ust($id ? 'Ürünü düzenle' : 'Yeni ürün');
?>
<?php if ($hata): ?><div class="bildirim"><?= e($hata) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="dar"><?= csrf_field() ?>
  <div class="form-satir"><label>Ürün adı</label><input name="ad" value="<?= e($u['ad']) ?>" required></div>
  <div class="form-satir"><label>Açıklama</label><textarea name="aciklama" rows="4"><?= e($u['aciklama']) ?></textarea></div>
  <div class="form-satir"><label>Fiyat (₺)</label><input type="number" step="0.01" name="fiyat" value="<?= e($u['fiyat']) ?>" required></div>
  <div class="form-satir"><label>İndirimli fiyat (₺, boş bırakılabilir)</label><input type="number" step="0.01" name="indirimli_fiyat" value="<?= e($u['indirimli_fiyat']) ?>"></div>
  <div class="form-satir"><label>Kategori</label><select name="kategori_id"><option value="">Seçiniz</option>
    <?php foreach ($kats as $k): ?><option value="<?= (int)$k['id'] ?>" <?= (int)$u['kategori_id'] === (int)$k['id'] ? 'selected' : '' ?>><?= e($k['ad']) ?></option><?php endforeach; ?></select></div>
  <div class="form-satir"><label>Görsel <?= $u['gorsel'] ? '(yeni seçmezseniz mevcut kalır)' : '' ?></label><input type="file" name="gorsel" accept="image/*"></div>
  <label>Beden stokları</label>
  <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:.75rem;margin-bottom:1.5rem">
    <?php foreach ($stoklar as $b => $s): ?><div><small><?= $b ?></small><input type="number" min="0" name="stok[<?= $b ?>]" value="<?= (int)$s ?>"></div><?php endforeach; ?></div>
  <button class="dugme" type="submit">Kaydet</button>
</form>
<?php admin_alt(); ?>
