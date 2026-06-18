<?php
// Bağlantı dosyamızı çağırıyoruz
include 'baglanti.php';

try {
    // 1. Bölümü Ekleyelim (Dahiliye olarak ayarladım, istersen değiştirebilirsin)
    $bolum_adi = 'Kardiyoloji'; 
    $sorgu_pol = $db->prepare("INSERT IGNORE INTO poliklinikler (bolum_adi) VALUES (?)");
    $sorgu_pol->execute([$bolum_adi]);
    
    // Eklenen Dahiliye bölümünün ID'sini bulalım
    $sorgu_pol_id = $db->prepare("SELECT id FROM poliklinikler WHERE bolum_adi = ?");
    $sorgu_pol_id->execute([$bolum_adi]);
    $pol_id = $sorgu_pol_id->fetchColumn();

    // 2. Elif Hocayı Personel Olarak Ekleyelim
    $tc = "222222222222"; // Elif hoca panele bu TC ile girecek
    $ad_soyad = "Elif Yılmaz";
    $rol = "Doktor";
    $eposta = "elif@nexussaglik.com";
    $acik_sifre = "elif123"; // Elif hocanın şifresi
    
    // Şifreyi güvenlik duvarından geçiriyoruz
    $sifre_hash = password_hash($acik_sifre, PASSWORD_DEFAULT);

    $sorgu_pers = $db->prepare("INSERT INTO personeller (tc_kimlik, ad_soyad, rol, eposta, sifre_hash, ise_giris_tarihi) VALUES (?, ?, ?, ?, ?, NOW())");
    $sorgu_pers->execute([$tc, $ad_soyad, $rol, $eposta, $sifre_hash]);
    
    // Eklediğimiz personelin ID'sini alalım
    $personel_id = $db->lastInsertId();

    // 3. Son Olarak Personeli Doktorlar Tablosuna Bağlayalım
    $unvan = "Uzm. Dr.";
    $diploma = "DIP11223344";
    $sorgu_doktor = $db->prepare("INSERT INTO doktorlar (personel_id, poliklinik_id, unvan, diploma_no) VALUES (?, ?, ?, ?)");
    $sorgu_doktor->execute([$personel_id, $pol_id, $unvan, $diploma]);

    echo "<h1 style='color:green;'>Harika! Dr. Elif sisteme kırılamaz şifreyle başarıyla eklendi!</h1>";

} catch (PDOException $e) {
    echo "Hata oluştu: " . $e->getMessage();
}
?>