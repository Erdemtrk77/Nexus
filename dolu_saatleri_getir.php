<?php
// Senin gönderdiğin dosyanın adını tam buraya yazdım dayı!
require_once 'baglanti.php'; 

// Ekrana hata vs. basıp JSON'u bozmasını engelliyoruz
error_reporting(0); 
header('Content-Type: application/json');

if(isset($_GET['doktor_id']) && isset($_GET['tarih'])) {
    $doktor_id = $_GET['doktor_id'];
    $tarih = $_GET['tarih'];

    // Senin baglanti.php dosyasındaki $db değişkenini kullanarak veriyi çekiyoruz
    $sorgu = $db->prepare("SELECT TIME_FORMAT(randevu_saati, '%H:%i') FROM randevular WHERE doktor_id = ? AND randevu_tarihi = ? AND (durum != 'İptal' OR durum IS NULL)");
    $sorgu->execute([$doktor_id, $tarih]);
    
    $dolu_saatler = $sorgu->fetchAll(PDO::FETCH_COLUMN);

    echo json_encode($dolu_saatler);
} else {
    echo json_encode([]);
}
?>