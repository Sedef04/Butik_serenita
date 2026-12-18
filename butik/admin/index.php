<?php
require '_auth.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $pdo->prepare('DELETE FROM urunler WHERE id = ?')->execute([(int)($_POST['sil'] ?? 0)]);
    header('Location: index.php'); exit;
}
$urunler = $pdo->query('SELECT u.*, k.ad kategori, (SELECT SUM(stok) FROM urun_bedenleri WHERE urun_id = u.id) stok FROM urunler u LEFT JOIN kategoriler k ON k.id = u.kategori_id ORDER BY u.id DESC')->fetchAll();
admin_ust('Ürünler');
?>
<p><a class="dugme" href="urun-form.php">Yeni ürün ekle</a></p>
<table class="tablo"><tr><th></th><th>Ad</th><th>Kategori</th><th>Fiyat</th><th>Stok</th><th></th></tr>
<?php foreach ($urunler as $u): ?><tr>
  <td><img src="<?= BASE_URL ?>/assets/img/urunler/<?= e($u['gorsel']) ?>" alt=""></td>
  <td><?= e($u['ad']) ?></td><td><?= e($u['kategori']) ?></td><td><?= tl(fiyat($u)) ?></td><td><?= (int)$u['stok'] ?></td>
  <td style="white-space:nowrap"><a href="urun-form.php?id=<?= (int)$u['id'] ?>">Düzenle</a>
    <form method="post" style="display:inline" onsubmit="return confirm('Bu ürün silinsin mi?')"><?= csrf_field() ?><input type="hidden" name="sil" value="<?= (int)$u['id'] ?>"><button class="sil" title="Sil">✕</button></form></td>
</tr><?php endforeach; ?></table>
<?php admin_alt(); ?>
