<?php require_once __DIR__ . '/functions.php'; $adet = sepet_adet(); ?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($baslik ?? 'Butik Serenita') ?> | Butik Serenita</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Gelasio:wght@400;500&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<header class="ust">
  <a class="logo" href="<?= BASE_URL ?>/index.php">BUTİK SERENİTA</a>
  <nav>
    <a href="<?= BASE_URL ?>/index.php">Anasayfa</a>
    <a href="<?= BASE_URL ?>/hakkimizda.php">Hakkımızda</a>
    <a href="<?= BASE_URL ?>/magaza.php">Mağaza</a>
    <a href="<?= BASE_URL ?>/iletisim.php">İletişim</a>
    <a href="<?= BASE_URL ?>/sepet.php">Sepet<?= $adet ? " ($adet)" : '' ?></a>
  </nav>
  <a class="dugme koyu" href="<?= BASE_URL ?>/magaza.php">Sipariş Ver</a>
</header>
<?php if (!empty($bant)): ?><div class="bant"><h1><?= e($baslik) ?></h1></div><?php endif; ?>
