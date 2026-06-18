<?php
session_start();
error_reporting(0); // Sunumda ekrana çirkin hatalar basmasın diye 0 yaptık

// Türkiye saatini ayarla
date_default_timezone_set('Europe/Istanbul');

// Tarayıcı Önbelleğini (Cache) Temizleme (Geri Tuşu Kalkanı)
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Kaçak Giriş Engeli
if (!isset($_SESSION['doktor_id'])) { 
    header("Location: doktor_giris.php"); 
    exit(); 
}

include 'baglanti.php'; 
$doctor_id = $_SESSION['doktor_id'];

try {
    // --- 1. OTOMATİK SÜPÜRGE ---
    $su_an_tarih = date('Y-m-d');
    $su_an_saat = date('H:i:s');

    $supurge = $db->prepare("
        UPDATE randevular 
        SET durum = 'İptal' 
        WHERE doktor_id = ? 
        AND (durum IS NULL OR durum = '' OR durum = 'Bekliyor')
        AND (
            randevu_tarihi < ? 
            OR (randevu_tarihi = ? AND randevu_saati < ?)
        )
    ");
    $supurge->execute([$doctor_id, $su_an_tarih, $su_an_tarih, $su_an_saat]);

    // --- 2. DOKTOR BİLGİLERİNİ ÇEK ---
    $doktor_sorgu = $db->prepare("
        SELECT d.id, p.ad_soyad, pol.bolum_adi 
        FROM doktorlar d 
        JOIN personeller p ON d.personel_id = p.id 
        JOIN poliklinikler pol ON d.poliklinik_id = pol.id 
        WHERE d.id = ?
    ");
    $doktor_sorgu->execute([$doctor_id]);
    $mevcut_doktor_verisi = $doktor_sorgu->fetch(PDO::FETCH_ASSOC);

    if (!$mevcut_doktor_verisi) { die("Doktor verisi bulunamadı."); }

    // Fotoğraf Ayarları
    $foto_haritasi = [
        1 => "elif.png", 2 => "ahmet.png", 3 => "zeynep.png", 4 => "can.png", 5 => "mehmet.png",
        6 => "ayse.png", 7 => "burak.png", 8 => "selin.png", 9 => "asli.png", 10 => "kemal.png",
        11 => "merve.png", 12 => "hakan.png", 13 => "pelin.png", 14 => "tarik.png", 15 => "cansu.png"
    ];

    $profil_resmi = (array_key_exists($doctor_id, $foto_haritasi) && file_exists("img/" . $foto_haritasi[$doctor_id])) 
        ? "img/" . $foto_haritasi[$doctor_id] 
        : 'https://ui-avatars.com/api/?name=' . urlencode($mevcut_doktor_verisi['ad_soyad']) . '&background=00bfa5&color=fff';

    $mevcut_doktor = [
        'ad' => $mevcut_doktor_verisi['ad_soyad'],
        'branis' => $mevcut_doktor_verisi['bolum_adi'],
        'img' => $profil_resmi
    ];

    // --- 3. RANDEVULARI ÇEK VE "BEKLİYOR"LARI EN ÜSTE AL ---
    $secilen_tarih = isset($_GET['tarih']) ? $_GET['tarih'] : date('Y-m-d');
    
    if ($secilen_tarih === 'hepsi') {
        // Tüm randevuları çekerken: Önce Bekleyenler, sonra diğerleri
        $sorgu = $db->prepare("
            SELECT r.*, r.id AS randevu_id, h.ad_soyad as patient_name, h.tc_kimlik as patient_tc 
            FROM randevular r 
            JOIN hastalar h ON r.hasta_id = h.id 
            WHERE r.doktor_id = ? 
            ORDER BY 
                CASE WHEN r.durum = 'Bekliyor' THEN 1 ELSE 2 END ASC,
                r.randevu_tarihi ASC, 
                r.randevu_saati ASC
        ");
        $sorgu->execute([$doctor_id]);
        $sayfa_basligi = "Tüm Randevular";
    } else {
        // Tek bir günün randevularını çekerken: Önce Bekleyenler, sonra diğerleri
        $sorgu = $db->prepare("
            SELECT r.*, r.id AS randevu_id, h.ad_soyad as patient_name, h.tc_kimlik as patient_tc 
            FROM randevular r 
            JOIN hastalar h ON r.hasta_id = h.id 
            WHERE r.doktor_id = ? AND r.randevu_tarihi = ? 
            ORDER BY 
                CASE WHEN r.durum = 'Bekliyor' THEN 1 ELSE 2 END ASC,
                r.randevu_saati ASC
        ");
        $sorgu->execute([$doctor_id, $secilen_tarih]);
        $sayfa_basligi = ($secilen_tarih == date('Y-m-d')) ? "Bugünün Randevuları" : date('d.m.Y', strtotime($secilen_tarih)) . " Tarihli Randevular";
    }
    
    $hastalar = $sorgu->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) { die("Veritabanı Hatası: Lütfen sistem yöneticisine başvurun."); }
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Nexus - Doktor Paneli</title>
    <link rel="icon" type="image/png" href="img/nexuslogo.png">
    
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />

    <script>
        window.onpageshow = function(event) {
            if (event.persisted) {
                window.location.reload(); // Tarayıcı sayfayı hafızadan açarsa, zorla yenile!
            }
        };
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
        
    <style>
        body { background-color: #f5f7fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .text-teal { color: #00bfa5 !important; } 
        .bg-teal { background-color: #00bfa5 !important; color: white !important; }
        .sidebar { height: 100vh; width: 280px; position: fixed; top: 0; left: 0; background-color: #ffffff; box-shadow: 2px 0 15px rgba(0,0,0,0.05); padding: 30px 20px; overflow-y: auto; z-index:100;}
        .main-content { margin-left: 280px; padding: 40px; }
        .table-custom { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.03); }
        .profile-img { width: 110px; height: 110px; object-fit: cover; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="text-center border-bottom pb-4 mb-4 mt-2">
        <i class="fas fa-stethoscope fa-3x text-teal mb-2"></i>
        <h5 class="fw-bold text-teal mb-0" style="letter-spacing: 1px;">KLİNİK YÖNETİMİ</h5>
        <span class="text-muted small fw-bold">NEXUS SAĞLIK</span>
    </div>

    <div class="doctor-profile text-center mb-5">
        <img src="<?php echo $mevcut_doktor['img']; ?>" class="rounded-circle mb-3 shadow-sm profile-img">
        <h5 class="fw-bold text-dark mb-1"><?php echo $mevcut_doktor['ad']; ?></h5>
        <span class="badge bg-light text-success border px-3 py-2 text-wrap"><?php echo $mevcut_doktor['branis']; ?> Uzmanı</span>
    </div>

    <div class="list-group list-group-flush">
        <a href="doktor_paneli.php" class="list-group-item list-group-item-action border-0 active mb-2 rounded-3 p-3 shadow-sm bg-teal text-white">
            <i class="fas fa-calendar-check me-2"></i> Randevularım
        </a>
        
        <a href="#" class="list-group-item list-group-item-action border-0 mb-2 rounded-3 p-3 shadow-sm text-dark">
            <i class="fas fa-procedures text-teal me-2"></i> Klinik & Yatan Hastalar
        </a>
        
        <a href="logout.php" class="list-group-item list-group-item-action border-0 text-danger p-3 mt-4">
            <i class="fas fa-sign-out-alt me-2"></i> Güvenli Çıkış
        </a>
    </div>
</div>

<div class="main-content">
    <div class="main-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3 class="fw-bold text-dark mb-1"><?php echo $sayfa_basligi; ?></h3>
                <p class="text-muted mb-0 small">
                    <i class="fas fa-user-md me-1"></i> Sayın Dr. <?php echo $mevcut_doktor['ad']; ?>, hastalarınızı buradan yönetin.
                </p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <div class="d-inline-flex align-items-center p-2 bg-white shadow-sm rounded-3 border">
                    <div class="px-3 border-end text-teal">
                        <i class="fas fa-calendar-day fa-lg"></i>
                    </div>
                    <div class="px-3 text-start d-flex align-items-center">
                        <div>
                            <label class="d-block text-uppercase fw-bold text-muted" style="font-size: 0.6rem;">TARİH DEĞİŞTİR</label>
                            <form action="" method="GET" class="m-0">
                                <input type="date" name="tarih" class="form-control border-0 p-0 fw-bold bg-transparent shadow-none" 
                                       value="<?php echo ($secilen_tarih == 'hepsi') ? '' : $secilen_tarih; ?>" onchange="this.form.submit()" style="cursor: pointer;">
                            </form>
                        </div>
                        <a href="?tarih=hepsi" class="btn btn-sm btn-outline-secondary ms-3 fw-bold" style="font-size: 0.8rem;">Tümünü Gör</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="table-custom border">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr class="text-secondary small text-uppercase">
                    <th class="p-4" style="width: 20%;">Tarih & Saat</th>
                    <th style="width: 30%;">Hasta Bilgisi</th>
                    <th style="width: 20%;">T.C. Kimlik</th>
                    <th style="width: 15%;">Durum</th>
                    <th class="text-center" style="width: 15%;">İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($hastalar)): foreach($hastalar as $h): ?>
                <tr>
                    <td class="p-4 fw-bold text-teal">
                        <div class="text-dark"><i class="far fa-calendar-alt me-1"></i> <?php echo date('d.m.Y', strtotime($h['randevu_tarihi'])); ?></div>
                        <div class="text-dark mt-1"><i class="far fa-clock me-1"></i> <?php echo substr($h['randevu_saati'], 0, 5); ?></div>
                    </td>
                    <td>
                        <div class="fw-bold text-dark mb-0"><?php echo ucwords($h['patient_name']); ?></div>
                        <small class="text-muted"><?php echo $mevcut_doktor['branis']; ?> Polikliniği</small>
                    </td>
                    <td class="text-muted font-monospace small"><?php echo $h['patient_tc']; ?></td>
                    <td>
                        <?php 
                        $durum = empty($h['durum']) ? 'Bekliyor' : $h['durum'];
                        $badge_class = 'bg-warning text-dark';
                        $icon = 'fa-clock';
                        if ($durum == 'Tamamlandı') {
                            $badge_class = 'bg-success text-white';
                            $icon = 'fa-check';
                        } elseif ($durum == 'İptal Edildi' || $durum == 'İptal') {
                            $badge_class = 'bg-danger text-white';
                            $icon = 'fa-times';
                        }
                        ?>
                        <span class="badge rounded-pill <?php echo $badge_class; ?> shadow-sm px-3 py-2">
                            <i class="fas <?php echo $icon; ?> me-1"></i> <?php echo $durum; ?>
                        </span>
                    </td>
                    
                    <td class="text-center align-middle">
                        <?php if ($durum == 'Bekliyor' || $durum == 'Onaylandı'): ?>
                            <div class="d-flex justify-content-center align-items-center gap-2">
                                <a href="randevu_islem.php?id=<?php echo $h['randevu_id']; ?>&islem=tamamla" class="btn btn-sm btn-outline-success border-0" onclick="islemOnayla(event, this.href, 'tamamla')" title="Tamamla">
                                    <i class="fas fa-check-circle fa-2x"></i>
                                </a>
                                <a href="randevu_islem.php?id=<?php echo $h['randevu_id']; ?>&islem=iptal" class="btn btn-sm btn-outline-danger border-0" onclick="islemOnayla(event, this.href, 'iptal')" title="İptal Et">
                                    <i class="fas fa-times-circle fa-2x"></i>
                                </a>
                            </div>
                        <?php elseif ($durum == 'Tamamlandı'): ?>
                            <span class="text-success small fw-bold">
                                <i class="fas fa-check-double me-1"></i> Tamamlandı
                            </span>
                        <?php elseif ($durum == 'İptal' || $durum == 'İptal Edildi'): ?>
                            <span class="text-danger small fw-bold">
                                <i class="fas fa-user-times me-1"></i> İptal Edildi
                            </span>
                        <?php else: ?>
                            <span class="text-muted small fw-bold">
                                <i class="fas fa-lock me-1"></i> İşlem Kapalı
                            </span>
                        <?php endif; ?>
                    </td>
                    
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="5" class="text-center py-5"><h5 class="text-muted fw-bold mt-3 mb-3">Seçili Tarihte Randevu Bulunmamaktadır.</h5></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function islemOnayla(e, link, islemTuru) {
    e.preventDefault();
    let mesaj = islemTuru === 'tamamla' ? "Bu randevuyu 'Tamamlandı' olarak işaretlemek istediğinize emin misiniz?" : "Bu randevuyu iptal etmek istediğinize emin misiniz?";
    Swal.fire({
        title: 'İşlem Onayı',
        text: mesaj,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: islemTuru === 'tamamla' ? '#00bfa5' : '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Evet, Onaylıyorum',
        cancelButtonText: 'Vazgeç'
    }).then((result) => { if (result.isConfirmed) window.location.href = link; });
}
</script>
</body>
</html>