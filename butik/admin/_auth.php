<?php
require_once __DIR__ . '/../includes/functions.php';
if (empty($_SESSION['admin'])) { header('Location: giris.php'); exit; }
function admin_ust($t) {
    $baslik = $t; $bant = true; require __DIR__ . '/../includes/header.php';
    echo '<div class="kap"><div class="admin-menu"><a class="dugme" href="index.php">Ürünler</a><a class="dugme" href="siparisler.php">Siparişler</a><a class="dugme koyu" href="cikis.php">Çıkış</a></div>';
}
function admin_alt() { echo '</div>'; require __DIR__ . '/../includes/footer.php'; }
