<?php
require_once __DIR__ . '/../includes/functions.php';
$var = (int)$pdo->query('SELECT COUNT(*) FROM yoneticiler')->fetchColumn();  // hiç yönetici yoksa ilk hesabı bu form oluşturur
$hata = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $ad = trim($_POST['kullanici'] ?? ''); $sf = $_POST['sifre'] ?? '';
    if (!$var) {
        if ($ad === '' || strlen($sf) < 8) $hata = 'Kullanıcı adı girin, şifre en az 8 karakter olsun.';
        else { $pdo->prepare('INSERT INTO yoneticiler (kullanici_adi, sifre) VALUES (?, ?)')->execute([$ad, password_hash($sf, PASSWORD_DEFAULT)]); $var = 1; $hata = 'Hesap oluşturuldu, şimdi giriş yapın.'; }
    } else {
        $st = $pdo->prepare('SELECT * FROM yoneticiler WHERE kullanici_adi = ?'); $st->execute([$ad]); $y = $st->fetch();
        if ($y && password_verify($sf, $y['sifre'])) { session_regenerate_id(true); $_SESSION['admin'] = $y['id']; header('Location: index.php'); exit; }
        $hata = 'Kullanıcı adı veya şifre hatalı.';
    }
}
$baslik = $var ? 'Yönetici girişi' : 'İlk yönetici hesabı'; $bant = true;
require __DIR__ . '/../includes/header.php';
?>
<div class="kap dar" style="max-width:420px">
  <?php if ($hata): ?><div class="bildirim"><?= e($hata) ?></div><?php endif; ?>
  <form method="post"><?= csrf_field() ?>
    <div class="form-satir"><label>Kullanıcı adı</label><input name="kullanici" required></div>
    <div class="form-satir"><label>Şifre</label><input type="password" name="sifre" required></div>
    <button class="dugme" type="submit"><?= $var ? 'Giriş yap' : 'Hesabı oluştur' ?></button>
  </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
