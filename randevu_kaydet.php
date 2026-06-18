<?php
session_start();
// Hataları görmemizi sağlar (Bembeyaz ekranı engeller)
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'baglanti.php'; 

function tatliUyari($baslik, $mesaj, $ikon, $yonlendirme) {
    echo "<!DOCTYPE html><html><head><meta charset='utf-8'><script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <style>body { background-color: #f4f7f6; font-family: 'Poppins', sans-serif; }</style></head><body>
    <script>
        Swal.fire({
            title: '$baslik',
            text: '$mesaj',
            icon: '$ikon',
            confirmButtonText: 'Tamam',
            confirmButtonColor: '#00bfa5',
            background: '#ffffff',
            customClass: { popup: 'rounded-4' }
        }).then((result) => {
            $yonlendirme
        });
    </script>
    </body></html>";
    die();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Form verilerini alıyoruz
    $hasta_tc = isset($_POST['hasta_tc']) ? trim($_POST['hasta_tc']) : '';
    $hasta_ad = isset($_POST['hasta_ad']) ? trim($_POST['hasta_ad']) : '';
    $hasta_dogum = isset($_POST['hasta_dogum']) ? trim($_POST['hasta_dogum']) : '';
    $hasta_tel = isset($_POST['hasta_tel']) ? trim($_POST['hasta_tel']) : '';
    $doktor_id = isset($_POST['doktor_id']) ? trim($_POST['doktor_id']) : ''; 
    $tarih = isset($_POST['randevu_tarihi']) ? trim($_POST['randevu_tarihi']) : ''; 
    $saat = isset($_POST['randevu_saati']) ? trim($_POST['randevu_saati']) : '';   

    // ==========================================
    // --- ZAMAN MAKİNESİ ENGELLEYİCİ (YENİ EKLENDİ) ---
    // ==========================================
    date_default_timezone_set('Europe/Istanbul');
    $su_an_tarih = date('Y-m-d');
    $su_an_saat = date('H:i');

    // Gelen saatin saniye kısmını temizleyelim (örneğin 14:30:00 gelirse 14:30 yaparız)
    $kontrol_saati = substr($saat, 0, 5);

    // 1. Geçmiş bir güne randevu almaya çalışıyorsa engelle
    if ($tarih < $su_an_tarih) {
        tatliUyari('Hata!', 'Geçmiş bir tarihe randevu alamazsınız!', 'error', 'window.history.back();');
    }
    
    // 2. Bugünün tarihini seçip, geçmiş bir saate randevu almaya çalışıyorsa engelle
    if ($tarih == $su_an_tarih && $kontrol_saati <= $su_an_saat) {
        tatliUyari('Hata!', 'Bugün için geçmiş veya bulunduğunuz saate randevu alamazsınız!', 'error', 'window.history.back();');
    }
    // ==========================================
    
    try {
        // 1. DOKTOR VE POLİKLİNİK BİLGİSİ
        $pol_sorgu = $db->prepare("SELECT poliklinik_id FROM doktorlar WHERE id = ?");
        $pol_sorgu->execute([$doktor_id]);
        $doktor_bilgi = $pol_sorgu->fetch();
        
        if (!$doktor_bilgi) {
            tatliUyari('Hata!', 'Doktor bilgisi bulunamadı.', 'error', 'window.history.back();');
        }
        $poliklinik_id = $doktor_bilgi['poliklinik_id'];

        // 2. HASTA KONTROLÜ
        $h_sorgu = $db->prepare("SELECT id FROM hastalar WHERE tc_kimlik = ?");
        $h_sorgu->execute([$hasta_tc]);
        $hasta = $h_sorgu->fetch();

        if ($hasta) {
            $hasta_id = $hasta['id'];

            // CEZA SİSTEMİ KONTROLÜ
            $ceza_sorgu = $db->prepare("
                SELECT MAX(r.randevu_tarihi) FROM randevular r
                JOIN doktorlar d ON r.doktor_id = d.id
                WHERE r.hasta_id = ? 
                AND d.poliklinik_id = ? 
                AND r.durum IN ('İptal', 'İptal Edildi') 
                AND r.randevu_tarihi >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
            ");
            $ceza_sorgu->execute([$hasta_id, $poliklinik_id]);
            $son_iptal = $ceza_sorgu->fetchColumn();

            if ($son_iptal) {
                $yedi_gun_sonrasi = date('Y-m-d', strtotime('+7 days'));
                if ($tarih <= $yedi_gun_sonrasi) {
                    $tr_tarih = date('d.m.Y', strtotime($yedi_gun_sonrasi));
                    tatliUyari('Kısıtlama!', "$tr_tarih tarihine kadar bu bölüme randevu alamazsınız.", 'warning', 'window.history.back();');
                }
            }
        }

        // 3. KAYIT İŞLEMİ
        $db->beginTransaction();

        if (!$hasta) {
            // YENİ HASTA 
            $h_ekle = $db->prepare("INSERT INTO hastalar (tc_kimlik, ad_soyad, telefon, dogum_tarihi) VALUES (?, ?, ?, ?)");
            $h_ekle->execute([$hasta_tc, $hasta_ad, $hasta_tel, $hasta_dogum]);
            $hasta_id = $db->lastInsertId();
        } else {
            // MEVCUT HASTA GÜNCELLEME
            $h_guncelle = $db->prepare("UPDATE hastalar SET telefon = ?, dogum_tarihi = ? WHERE id = ?");
            $h_guncelle->execute([$hasta_tel, $hasta_dogum, $hasta_id]);
        }

        // RANDEVUYU EKLE
        $r_ekle = $db->prepare("INSERT INTO randevular (hasta_id, doktor_id, randevu_tarihi, randevu_saati, durum) VALUES (?, ?, ?, ?, 'Bekliyor')");
        $r_ekle->execute([$hasta_id, $doktor_id, $tarih, $saat]);

        $db->commit();
        
        tatliUyari('Başarılı!', 'Randevunuz oluşturuldu.', 'success', "window.location.href='index.php';");

    } catch (Exception $e) {
        if ($db->inTransaction()) { $db->rollBack(); }
        // Hata mesajını ekrana basıyoruz ki neden beyaz ekran olduğunu anlayalım
        die("Kritik Hata: " . $e->getMessage());
    }
}
?>