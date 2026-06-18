<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'baglanti.php';

// Güvenlik kontrolü
if (!isset($_SESSION['doktor_id'])) {
    header("Location: doktor_giris.php");
    exit();
}

if (isset($_GET['id']) && isset($_GET['islem'])) {
    
    $randevu_id = $_GET['id'];
    $islem = $_GET['islem'];
    $doktor_id = $_SESSION['doktor_id'];

    try {
        // Bu randevu gerçekten bu doktora mı ait kontrolü
        $kontrol_sorgu = $db->prepare("SELECT id FROM randevular WHERE id = ? AND doktor_id = ?");
        $kontrol_sorgu->execute([$randevu_id, $doktor_id]);
        
        if ($kontrol_sorgu->rowCount() > 0) {
            
            $yeni_durum = "";
            
            if ($islem == 'tamamla') {
                $yeni_durum = "Tamamlandı";
            } elseif ($islem == 'iptal') {
                // İŞTE SİHİRLİ DOKUNUŞ: Uzun kelimeyi sildik, veritabanını yormayacak "İptal" kelimesini koyduk
                $yeni_durum = "İptal"; 
            }

            // Durumu Veritabanında Güncelle
            if ($yeni_durum != "") {
                $guncelle = $db->prepare("UPDATE randevular SET durum = ? WHERE id = ?");
                $guncelle->execute([$yeni_durum, $randevu_id]);
            }
        }
        
        // İşlem bitti, geldiği sayfaya geri dön
        if (isset($_SERVER['HTTP_REFERER'])) {
            header("Location: " . $_SERVER['HTTP_REFERER']);
        } else {
            header("Location: doktor_paneli.php");
        }
        exit();

    } catch (PDOException $e) {
        die("Veritabanı İşlem Hatası: " . $e->getMessage());
    }
} else {
    header("Location: doktor_paneli.php");
    exit();
}
?>