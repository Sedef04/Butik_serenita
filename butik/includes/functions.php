<?php
session_start();
require_once __DIR__ . '/../config/db.php';

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function tl($n) { return '₺' . number_format((float)$n, 2, ',', '.'); }
function fiyat($u) {
    $i = (float)($u['indirimli_fiyat'] ?? 0);
    return ($i > 0 && $i < (float)$u['fiyat']) ? $i : (float)$u['fiyat'];
}
function indirimli($u) { return fiyat($u) < (float)$u['fiyat']; }
function csrf_field() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function csrf_check() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(400); die('Geçersiz istek.'); }
}
function sepet_adet() {
    $t = 0; foreach ($_SESSION['sepet'] ?? [] as $s) $t += $s['adet']; return $t;
}
// Sepet fiyatları her zaman veritabanından okunur, tarayıcıdan gelen fiyata güvenilmez.
function sepet_satirlari() {
    global $pdo; $rows = []; $top = 0;
    foreach ($_SESSION['sepet'] ?? [] as $k => $s) {
        $st = $pdo->prepare('SELECT u.*, b.stok FROM urunler u JOIN urun_bedenleri b ON b.urun_id = u.id AND b.beden = ? WHERE u.id = ?');
        $st->execute([$s['beden'], $s['id']]);
        $u = $st->fetch();
        if (!$u) { unset($_SESSION['sepet'][$k]); continue; }
        $f = fiyat($u); $ara = $f * $s['adet']; $top += $ara;
        $rows[] = ['key' => $k, 'u' => $u, 'beden' => $s['beden'], 'adet' => $s['adet'], 'fiyat' => $f, 'ara' => $ara];
    }
    return [$rows, $top];
}
function urun_karti($u) {
    $img = BASE_URL . '/assets/img/urunler/' . e($u['gorsel']);
    echo '<a class="kart" href="' . BASE_URL . '/urun.php?id=' . (int)$u['id'] . '">';
    echo '<div class="kart-gorsel">' . (indirimli($u) ? '<span class="rozet">İNDİRİM</span>' : '') . '<img src="' . $img . '" alt="' . e($u['ad']) . '" loading="lazy"></div>';
    echo '<h3>' . e($u['ad']) . '</h3><p class="fiyat">';
    if (indirimli($u)) echo '<del>' . tl($u['fiyat']) . '</del> ';
    echo tl(fiyat($u)) . '</p></a>';
}
