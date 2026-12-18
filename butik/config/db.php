<?php
// XAMPP varsayılanları. Klasör adını değiştirirseniz BASE_URL'yi de değiştirin.
define('BASE_URL', '/butik');
$pdo = new PDO('mysql:host=localhost;dbname=butik;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
