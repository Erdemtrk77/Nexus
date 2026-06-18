<?php
// baglanti.php - EFSANE ÇALIŞAN SÜRÜM
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Resimdeki tam ve doğru bilgiler:
$host    = 'sql302.infinityfree.com';   // Doğru Host
$db_adi  = 'if0_41331608_nexus_db';     // Doğru Veritabanı Adı
$k_adi   = 'if0_41331608';              // Doğru Kullanıcı Adı
$sifre   = 'tskUsNonPhGbTK';            // Doğru Şifre

try {
    $db = new PDO("mysql:host=$host;dbname=$db_adi;charset=utf8mb4", $k_adi, $sifre);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Bağlantı hatası: " . $e->getMessage());
}
?>