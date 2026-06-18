<?php
// Oturumu başlat (açık olan oturumu yakalamak için)
session_start();

// Bütün oturum (session) verilerini boşalt
$_SESSION = array();

// Oturum değişkenlerini temizle
session_unset();

// Oturumu kökten imha et
session_destroy();

// Temizlik bittikten sonra kapı dışarı (giriş ekranına) fırlat
header("Location: doktor_giris.php");
exit();
?>