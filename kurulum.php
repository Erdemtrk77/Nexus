<?php
include 'baglanti.php';

// Sisteme eklenecek yepyeni, bozulmamış Süper Patron bilgileri
$patron_tc = "11111111111";
$patron_sifre = "123456";

// Şifreyi senin o jilet gibi güvenlik duvarına (hash'e) uygun hale getiriyoruz
$sifre_hash = password_hash($patron_sifre, PASSWORD_DEFAULT);

try {
    // Veritabanına sıfırdan "Yönetici" rolünde bir patron ekliyoruz
    $ekle = $db->prepare("INSERT INTO personeller (tc_kimlik, ad_soyad, rol, sifre_hash) VALUES (?, 'Kurucu Patron', 'Yönetici', ?)");
    $ekle->execute([$patron_tc, $sifre_hash]);

    echo "<h2 style='color: green;'>NEXUS Holding'in Kurucu Patronu Sisteme Eklendi!</h2>";
    echo "<b>TC Kimlik:</b> 11111111111 <br>";
    echo "<b>Şifre:</b> 123456 <br><br>";
    echo "<a href='doktor_giris.php' style='padding: 10px; background: #1a237e; color: white; text-decoration: none; border-radius: 5px;'>Giriş Sayfasına Dön ve İçeri Dal!</a>";
} catch(Exception $e) {
    echo "Babuş bir hata oldu: " . $e->getMessage();
}
?>