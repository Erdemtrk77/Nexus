<?php
session_start();
error_reporting(0); // Çirkin hataları gizle

// Tarayıcı Önbelleğini (Cache) Temizleme
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['hemsire_id'])) { 
    header("Location: doktor_giris.php"); 
    exit(); 
}



include 'baglanti.php'; 
$hemsire_id = $_SESSION['hemsire_id'];

$islem_mesaji = "";
if (isset($_SESSION['mesaj'])) {
    $islem_mesaji = $_SESSION['mesaj'];
    unset($_SESSION['mesaj']); 
}

try {
    $h_sorgu = $db->prepare("SELECT h.*, p.bolum_adi, per.ad_soyad FROM hemsireler h JOIN poliklinikler p ON h.poliklinik_id = p.id JOIN personeller per ON h.personel_id = per.id WHERE h.id = ?");
    $h_sorgu->execute([$hemsire_id]);
    $mevcut_hemsire = $h_sorgu->fetch(PDO::FETCH_ASSOC);
    if (!$mevcut_hemsire) { die("Hemşire verisi bulunamadı."); }
    $pol_id = $mevcut_hemsire['poliklinik_id'];

    // --- YENİ YATIŞ ---
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['yatis_kaydet'])) {
        $tc = trim($_POST['tc_kimlik']);
        $ad = trim($_POST['ad_soyad']);
        $oda = trim($_POST['oda_no']);
        $doktor_id = $_POST['doktor_id'];
        $islem_turu = $_POST['islem_turu'];
        $detay = trim($_POST['islem_detay']);
        $bugun = date('Y-m-d H:i:s');

        $hasta_kontrol = $db->prepare("SELECT id FROM hastalar WHERE tc_kimlik = ?");
        $hasta_kontrol->execute([$tc]);
        $hasta_kaydi = $hasta_kontrol->fetch(PDO::FETCH_ASSOC);

        $hasta_id = $hasta_kaydi ? $hasta_kaydi['id'] : null;
        if (!$hasta_id) {
            $db->prepare("INSERT INTO hastalar (tc_kimlik, ad_soyad) VALUES (?, ?)")->execute([$tc, $ad]);
            $hasta_id = $db->lastInsertId(); 
        }

        $yatis = $db->prepare("INSERT INTO yatis_islemleri (hasta_id, poliklinik_id, sorumlu_doktor_id, oda_no, islem_turu, islem_detay, giris_tarihi, durum) VALUES (?, ?, ?, ?, ?, ?, ?, 'Serviste')");
        if ($yatis->execute([$hasta_id, $pol_id, $doktor_id, $oda, $islem_turu, $detay, $bugun])) {
            $_SESSION['mesaj'] = "<div class='alert alert-success shadow-sm'><i class='fas fa-check-circle me-1'></i> Hasta yatırıldı!</div>";
        }
        header("Location: hemsire_paneli.php"); exit();
    }

    // --- DÜZENLEME ---
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['hasta_duzenle'])) {
        $db->prepare("UPDATE yatis_islemleri SET oda_no = ?, durum = ? WHERE id = ?")->execute([$_POST['duzenle_oda_no'], $_POST['duzenle_durum'], $_POST['duzenle_yatis_id']]);
        if ($_POST['duzenle_durum'] == 'Vefat') {
            $db->prepare("UPDATE yatis_islemleri SET cikis_tarihi = ? WHERE id = ?")->execute([date('Y-m-d H:i:s'), $_POST['duzenle_yatis_id']]);
        }
        $_SESSION['mesaj'] = "<div class='alert alert-info shadow-sm'><i class='fas fa-info-circle me-1'></i> Güncellendi!</div>";
        header("Location: hemsire_paneli.php"); exit();
    }

    // --- SİLME ---
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['hasta_sil'])) {
        $db->prepare("DELETE FROM yatis_islemleri WHERE id = ?")->execute([$_POST['silinecek_yatis_id']]);
        $_SESSION['mesaj'] = "<div class='alert alert-success shadow-sm'><i class='fas fa-trash-alt me-1'></i> Silindi!</div>";
        header("Location: hemsire_paneli.php"); exit();
    }

    // --- SGK ENTEGRASYONLU FATURA VE TABURCU ---
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['fatura_kes'])) {
        $yatis_id = $_POST['fatura_yatis_id'];
        $hasta_id = $_POST['fatura_hasta_id'];
        $islem_ucreti = (float)$_POST['islem_ucreti'];
        $normal_gun = (int)$_POST['normal_gun'];
        $yogun_bakim_gun = (int)$_POST['yogun_bakim_gun'];
        $fatura_durumu = $_POST['fatura_durumu'];
        $sigorta_turu = $_POST['sigorta_turu'];

        $oda_fiyati = 1500;
        $yogun_bakim_fiyati = 5000;

        $ham_tutar = $islem_ucreti + ($normal_gun * $oda_fiyati) + ($yogun_bakim_gun * $yogun_bakim_fiyati);
        
        // SİGORTA İNDİRİM MOTORU
        if($sigorta_turu == 'SGK') {
            $odenecek_tutar = $ham_tutar * 0.20; // Hasta %20 öder
        } elseif($sigorta_turu == 'Ozel_Sigorta' || $sigorta_turu == 'Yesil_Kart') {
            $odenecek_tutar = 0; // Ücretsiz
        } else {
            $odenecek_tutar = $ham_tutar; // Sigortasız tam öder
        }

        $cikis = date('Y-m-d H:i:s');

        $db->prepare("UPDATE yatis_islemleri SET durum = 'Taburcu', cikis_tarihi = ?, gunluk_ucret = ?, ameliyat_ucreti = ? WHERE id = ?")
           ->execute([$cikis, $oda_fiyati, $islem_ucreti, $yatis_id]);

        $db->prepare("INSERT INTO faturalar (hasta_id, yatis_id, toplam_tutar, fatura_tarihi, durum) VALUES (?, ?, ?, ?, ?)")
           ->execute([$hasta_id, $yatis_id, $odenecek_tutar, $cikis, $fatura_durumu]);

        $_SESSION['mesaj'] = "<div class='alert alert-success shadow-sm fw-bold'><i class='fas fa-file-invoice-dollar me-2'></i> Hasta taburcu edildi! Net Kesilen Fatura: ".number_format($odenecek_tutar, 2, ',', '.')." TL.</div>";
        header("Location: hemsire_paneli.php"); exit();
    }

    // --- İLAÇ/REÇETE EKLEME ---
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['recete_ekle'])) {
        $db->prepare("INSERT INTO receteler (yatis_id, hasta_id, ilac_adi, kullanim_talimati, tarih) VALUES (?, ?, ?, ?, ?)")
           ->execute([$_POST['recete_yatis_id'], $_POST['recete_hasta_id'], trim($_POST['ilac_adi']), trim($_POST['kullanim_talimati']), date('Y-m-d H:i:s')]);
        $_SESSION['mesaj'] = "<div class='alert alert-primary shadow-sm'><i class='fas fa-pills me-1'></i> İlaç sisteme işlendi!</div>";
        header("Location: hemsire_paneli.php"); exit();
    }

    // --- REÇETE SİLME ---
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['recete_sil'])) {
        $db->prepare("DELETE FROM receteler WHERE id = ?")->execute([$_POST['silinecek_recete_id']]);
        $_SESSION['mesaj'] = "<div class='alert alert-success shadow-sm'><i class='fas fa-trash me-1'></i> İlaç kaydı silindi!</div>";
        header("Location: hemsire_paneli.php"); exit();
    }

    $hemsire_foto_haritasi = [
        1 => "busra.png", 2 => "ali.png", 3 => "merve.png", 4 => "hasan.png",
        5 => "derya.png", 6 => "burcu.png", 7 => "gizem.png", 8 => "murat.png",
        9 => "seda.png", 10 => "cemil.png", 11 => "gamze.png", 12 => "sinem.png"
    ];
    
    if (array_key_exists($hemsire_id, $hemsire_foto_haritasi) && file_exists("img/" . $hemsire_foto_haritasi[$hemsire_id])) {
        $profil_resmi = "img/" . $hemsire_foto_haritasi[$hemsire_id];
    } else {
        $profil_resmi = 'https://ui-avatars.com/api/?name=' . urlencode($mevcut_hemsire['ad_soyad']) . '&background=e0f7f4&color=00bfa5';
    }

    // HASTALARI ÇEK
    $yatan_hastalar = $db->prepare("
        SELECT y.*, has.ad_soyad as hasta_adi, has.tc_kimlik as hasta_tc, d_per.ad_soyad as doktor_adi
        FROM yatis_islemleri y
        JOIN hastalar has ON y.hasta_id = has.id
        JOIN doktorlar dr ON y.sorumlu_doktor_id = dr.id
        JOIN personeller d_per ON dr.personel_id = d_per.id
        WHERE y.poliklinik_id = ?
        ORDER BY CASE y.durum WHEN 'Ameliyatta' THEN 1 WHEN 'Serviste' THEN 2 WHEN 'Taburcu' THEN 3 WHEN 'Vefat' THEN 4 ELSE 5 END ASC, y.giris_tarihi DESC
    ");
    $yatan_hastalar->execute([$pol_id]);
    $hastalar = $yatan_hastalar->fetchAll(PDO::FETCH_ASSOC);

// İSTATİSTİKLER (2000 Kapasiteli)
    $kapasite = 2000;
    
    // 1. Kendi servisindeki yatan hasta sayısı (Mavi kutu için doğru olan bu)
    $stat1 = $db->prepare("SELECT COUNT(id) FROM yatis_islemleri WHERE poliklinik_id = ? AND durum IN ('Serviste', 'Ameliyatta')"); 
    $stat1->execute([$pol_id]); 
    $yatan_sayisi = $stat1->fetchColumn();
    
    // 2. Kendi servisindeki ameliyat sayısı
    $stat2 = $db->prepare("SELECT COUNT(id) FROM yatis_islemleri WHERE poliklinik_id = ? AND durum = 'Ameliyatta'"); 
    $stat2->execute([$pol_id]); 
    $ameliyat_sayisi = $stat2->fetchColumn();
    
    // 3. Kendi servisindeki bugünkü taburcu sayısı
    $bugun_tarih = date('Y-m-d');
    $stat3 = $db->prepare("SELECT COUNT(id) FROM yatis_islemleri WHERE poliklinik_id = ? AND durum = 'Taburcu' AND DATE(cikis_tarihi) = ?"); 
    $stat3->execute([$pol_id, $bugun_tarih]); 
    $bugun_taburcu = $stat3->fetchColumn();
    
    // 4. BÜTÜN HASTANEDEKİ toplam yatan hasta sayısı (Sadece Boş Yatak hesabı için)
    $stat_genel = $db->query("SELECT COUNT(id) FROM yatis_islemleri WHERE durum IN ('Serviste', 'Ameliyatta')");
    $hastane_yatan_sayisi = $stat_genel->fetchColumn();
    
    // 5. Gerçek Boş Yatak (2000 - Bütün Hastane)
    $bos_yatak = max(0, $kapasite - $hastane_yatan_sayisi);

    $recete_sorgu = $db->query("SELECT * FROM receteler ORDER BY tarih DESC");
    $tum_receteler = $recete_sorgu->fetchAll(PDO::FETCH_ASSOC);
    $recete_listesi = [];
    foreach($tum_receteler as $r) {
        $recete_listesi[$r['yatis_id']][] = $r;
    }

    $servis_doktorlari = $db->prepare("SELECT d.id, p.ad_soyad FROM doktorlar d JOIN personeller p ON d.personel_id = p.id WHERE d.poliklinik_id = ?");
    $servis_doktorlari->execute([$pol_id]);
    $doktorlar = $servis_doktorlari->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) { die("Veritabanı Hatası: " . $e->getMessage()); }
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Nexus - Hemşire Paneli</title>
    
    <link rel="icon" href="img/hemsire.png" type="image/png">
    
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
    
    <style>
        
        body { background-color: #f5f7fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .text-teal { color: #00bfa5 !important; } .bg-teal { background-color: #00bfa5 !important; color: white !important; }
        .sidebar { height: 100vh; width: 280px; position: fixed; top: 0; left: 0; background-color: #ffffff; box-shadow: 2px 0 15px rgba(0,0,0,0.05); padding: 30px 20px; overflow-y: auto; z-index:100;}
        .main-content { margin-left: 280px; padding: 40px; }
        .btn-primary-custom { background-color: #00bfa5; color: white; border: none; transition: 0.3s; }
        .btn-primary-custom:hover { background-color: #008e7a; color: white; transform: translateY(-2px); }
        .table-custom { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.03); }
        .table-custom th { font-weight: 600; }
        .profile-img { width: 110px; height: 110px; object-fit: cover; }
        .stat-card { transition: all 0.3s ease; border-radius: 15px; border: none; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
        .icon-box { width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: rgba(255,255,255,0.2); }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="text-center mb-5">
        <img src="<?php echo $profil_resmi; ?>" class="rounded-circle mb-3 shadow-sm img-thumbnail profile-img">
        <h5 class="fw-bold text-dark mb-1"><?php echo $mevcut_hemsire['ad_soyad']; ?></h5>
        <span class="badge bg-light text-primary border px-3 py-2 text-wrap">Kıdemli Hemşire</span>
        <div class="mt-2 text-muted small"><i class="fas fa-clinic-medical text-teal me-1"></i> <?php echo $mevcut_hemsire['bolum_adi']; ?> Servisi</div>
    </div>
    <div class="list-group list-group-flush">
        <a href="hemsire_paneli.php" class="list-group-item list-group-item-action border-0 active mb-2 p-3 bg-teal text-white rounded-3 shadow-sm"><i class="fas fa-bed me-2"></i> Servis Hastaları</a>
        <a href="logout.php" class="list-group-item list-group-item-action border-0 text-danger p-3 mt-4"><i class="fas fa-sign-out-alt me-2"></i> Güvenli Çıkış</a>
    </div>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h3 class="fw-bold text-dark mb-1">Servis Yönetim Paneli</h3></div>
        <button class="btn btn-primary-custom px-4 fw-bold shadow-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#yatisModal"><i class="fas fa-user-plus me-1"></i> Yeni Hasta Yatır</button>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3"><div class="card stat-card bg-primary text-white h-100 shadow-sm p-3"><div class="d-flex justify-content-between align-items-center"><div><p class="mb-1 small text-white-50 fw-bold">YATAN HASTA</p><h2 class="mb-0 fw-bold"><?php echo $yatan_sayisi; ?></h2></div><div class="icon-box"><i class="fas fa-procedures fa-2x"></i></div></div></div></div>
        <div class="col-md-3"><div class="card stat-card bg-danger text-white h-100 shadow-sm p-3"><div class="d-flex justify-content-between align-items-center"><div><p class="mb-1 small text-white-50 fw-bold">AMELİYATTA</p><h2 class="mb-0 fw-bold"><?php echo $ameliyat_sayisi; ?></h2></div><div class="icon-box"><i class="fas fa-heartbeat fa-2x"></i></div></div></div></div>
        <div class="col-md-3"><div class="card stat-card bg-success text-white h-100 shadow-sm p-3"><div class="d-flex justify-content-between align-items-center"><div><p class="mb-1 small text-white-50 fw-bold">BUGÜN TABURCU</p><h2 class="mb-0 fw-bold"><?php echo $bugun_taburcu; ?></h2></div><div class="icon-box"><i class="fas fa-walking fa-2x"></i></div></div></div></div>
        <div class="col-md-3"><div class="card stat-card bg-info text-white h-100 shadow-sm p-3"><div class="d-flex justify-content-between align-items-center"><div><p class="mb-1 small text-white-50 fw-bold">BOŞ YATAK</p><h2 class="mb-0 fw-bold"><?php echo $bos_yatak; ?> <span class="fs-6 fw-normal">/ <?php echo $kapasite; ?></span></h2></div><div class="icon-box"><i class="fas fa-bed fa-2x"></i></div></div></div></div>
    </div>

    <?php if($islem_mesaji != "") { echo $islem_mesaji; } ?>

    <div class="table-custom border shadow-sm">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light text-secondary small text-uppercase">
                <tr><th class="p-4">Hasta</th><th>Oda No</th><th>Sorumlu Doktor</th><th>Giriş Tarihi</th><th>Durum</th><th class="text-center">İşlem</th></tr>
            </thead>
            <tbody>
                <?php if(!empty($hastalar)): foreach($hastalar as $h): ?>
                    <?php 
                        $giris = strtotime($h['giris_tarihi']);
                        $bugun = time();
                        $gun_farki = max(1, ceil(($bugun - $giris) / 86400)); 
                    ?>
                    <tr>
                        <td class="p-4">
                            <div class="fw-bold text-dark"><?php echo $h['hasta_adi']; ?></div>
                            <div class="text-muted small">TC: <?php echo $h['hasta_tc']; ?></div>
                        </td>
                        <td><span class="badge bg-secondary px-3 py-2 fs-6 rounded-pill"><?php echo $h['oda_no']; ?></span></td>
                        <td>
                            <div class="fw-bold text-primary"><?php echo $h['islem_turu']; ?></div>
                            <div class="text-muted small">Dr. <?php echo $h['doktor_adi']; ?></div>
                        </td>
                        <td>
                            <div class="text-dark fw-bold"><i class="far fa-calendar-alt text-teal me-1"></i> <?php echo date('d.m.Y', strtotime($h['giris_tarihi'])); ?></div>
                            <div class="text-muted small"><i class="far fa-clock me-1"></i> <?php echo date('H:i', strtotime($h['giris_tarihi'])); ?></div>
                        </td>
                        <td>
                            <?php 
                                if($h['durum'] == 'Ameliyatta') echo '<span class="badge bg-danger px-3 py-2 shadow-sm">Ameliyatta</span>';
                                else if($h['durum'] == 'Serviste') echo '<span class="badge bg-info text-dark px-3 py-2 shadow-sm">Serviste</span>';
                                else if($h['durum'] == 'Taburcu') echo '<span class="badge bg-success px-3 py-2 shadow-sm">Taburcu Edildi</span>';
                                else echo '<span class="badge bg-dark px-3 py-2 shadow-sm">Vefat</span>';
                            ?>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center align-items-center gap-2">
                                
                                <button class="btn btn-sm btn-primary fw-bold rounded-pill shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#receteModal<?php echo $h['id']; ?>" title="İlaç Dosyası">
                                    <i class="fas fa-pills me-1"></i> İlaçlar
                                </button>

                                <?php if($h['durum'] != 'Taburcu' && $h['durum'] != 'Vefat'): ?>
                                    <button class="btn btn-sm btn-success fw-bold rounded-pill shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#faturaModal<?php echo $h['id']; ?>" title="Taburcu Et"><i class="fas fa-file-invoice-dollar"></i></button>
                                <?php else: ?>
                                    <a href="fatura_yazdir.php?yatis_id=<?php echo $h['id']; ?>" target="_blank" class="btn btn-sm btn-outline-primary fw-bold rounded-pill shadow-sm px-3"><i class="fas fa-print me-1"></i> Çıktı</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="6" class="text-center py-5 text-muted">Yatan Hasta Yok</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="yatisModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content"><div class="modal-header bg-teal text-white"><h5 class="modal-title">Yeni Hasta Yatış</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><form method="POST" action="hemsire_paneli.php"><div class="modal-body p-4"><div class="row g-3"><div class="col-md-6"><input type="text" name="tc_kimlik" class="form-control" placeholder="11 Haneli TC" required></div><div class="col-md-6"><input type="text" name="ad_soyad" class="form-control" placeholder="Ad Soyad" required></div><div class="col-md-6"><select name="doktor_id" class="form-select" required><option value="">Doktor Seçin...</option><?php foreach($doktorlar as $dr): ?><option value="<?php echo $dr['id']; ?>"><?php echo $dr['ad_soyad']; ?></option><?php endforeach; ?></select></div><div class="col-md-6"><input type="text" name="oda_no" class="form-control" placeholder="Oda No" required></div><div class="col-md-6"><select name="islem_turu" class="form-select" required><option value="Servis Yatış">Servis Yatış</option><option value="Ameliyat">Ameliyat</option><option value="Yoğun Bakım">Yoğun Bakım</option></select></div><div class="col-md-6"><input type="text" name="islem_detay" class="form-control" placeholder="Detay"></div></div></div><div class="modal-footer"><button type="submit" name="yatis_kaydet" class="btn btn-primary-custom px-4 rounded-pill">Kaydı Tamamla</button></div></form></div></div></div>

<?php if(!empty($hastalar)): foreach($hastalar as $h): ?>
    <?php 
        $giris = strtotime($h['giris_tarihi']);
        $bugun = time();
        $gun_farki = max(1, ceil(($bugun - $giris) / 86400)); 
    ?>

    <div class="modal fade" id="receteModal<?php echo $h['id']; ?>" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white border-0">
                    <h5 class="modal-title fw-bold"><i class="fas fa-prescription-bottle-alt me-2"></i> İlaç & Reçete Yönetimi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 bg-light text-start">
                    <div class="mb-4 text-center border-bottom pb-3">
                        <h5 class="fw-bold text-dark mb-0"><?php echo $h['hasta_adi']; ?></h5>
                        <p class="text-muted small">Servis İlaç Dosyası</p>
                    </div>

                    <h6 class="fw-bold text-secondary mb-3"><i class="fas fa-clipboard-list me-1"></i> Hastaya Verilen İlaçlar</h6>
                    <div class="table-responsive mb-4 border rounded">
                        <table class="table table-sm table-bordered bg-white mb-0">
                            <thead class="table-light small text-center">
                                <tr><th>İlaç Adı</th><th>Kullanım Şekli</th><th>Verildiği Tarih</th><th>İşlem</th></tr>
                            </thead>
                            <tbody class="small align-middle">
                                <?php if(isset($recete_listesi[$h['id']])): foreach($recete_listesi[$h['id']] as $ilac): ?>
                                    <tr>
                                        <td class="fw-bold text-primary ps-2"><?php echo $ilac['ilac_adi']; ?></td>
                                        <td class="text-center"><?php echo $ilac['kullanim_talimati']; ?></td>
                                        <td class="text-center"><?php echo date('d.m.Y H:i', strtotime($ilac['tarih'])); ?></td>
                                        <td class="text-center">
                                            <?php if($h['durum'] != 'Taburcu' && $h['durum'] != 'Vefat'): ?>
                                                <form method="POST" action="hemsire_paneli.php" class="m-0">
                                                    <input type="hidden" name="silinecek_recete_id" value="<?php echo $ilac['id']; ?>">
                                                    <button type="submit" name="recete_sil" class="btn btn-sm btn-link text-danger p-0"><i class="fas fa-times-circle fs-5"></i></button>
                                                </form>
                                            <?php else: ?>
                                                <i class="fas fa-lock text-muted" title="Dosya Kapalı"></i>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; else: ?>
                                    <tr><td colspan="4" class="text-center text-muted fst-italic py-3">Hastaya henüz ilaç girilmemiş.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if($h['durum'] != 'Taburcu' && $h['durum'] != 'Vefat'): ?>
                        <div class="bg-white p-3 rounded border">
                            <h6 class="fw-bold text-teal mb-3"><i class="fas fa-plus-circle me-1"></i> Sisteme Yeni İlaç Gir</h6>
                            <form method="POST" action="hemsire_paneli.php">
                                <input type="hidden" name="recete_yatis_id" value="<?php echo $h['id']; ?>">
                                <input type="hidden" name="recete_hasta_id" value="<?php echo $h['hasta_id']; ?>">
                                <div class="row g-2">
                                    <div class="col-md-5">
                                        <input list="ilaclarListesi" name="ilac_adi" class="form-control fw-bold border-primary" placeholder="İlaç Seç veya Yaz..." required>
                                        <datalist id="ilaclarListesi">
                                            <option value="Parol 500mg Tablet">
                                            <option value="Augmentin 1000mg">
                                            <option value="Arveles 25mg">
                                            <option value="Lansor 30mg">
                                            <option value="Majezik 100mg">
                                            <option value="Dikloron Ampul">
                                            <option value="Serum Fizyolojik">
                                        </datalist>
                                    </div>
                                    <div class="col-md-5">
                                        <input list="kullanimListesi" name="kullanim_talimati" class="form-control" placeholder="Kullanım Şekli..." required>
                                        <datalist id="kullanimListesi">
                                            <option value="Günde 2 Kez (Tok Karnına)">
                                            <option value="Günde 1 Kez (Aç Karnına)">
                                            <option value="Sabah - Akşam 1 Doz">
                                            <option value="Damar Yolu İle (IV)">
                                            <option value="Gerektiğinde">
                                        </datalist>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" name="recete_ekle" class="btn btn-primary w-100 fw-bold shadow-sm rounded-pill">Ekle</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning small text-center mb-0 fw-bold text-dark border-warning shadow-sm">
                            <i class="fas fa-lock me-1 text-danger"></i> Bu hasta taburcu olduğu için yeni ilaç girişi yapılamaz.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="faturaModal<?php echo $h['id']; ?>" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-success text-white border-0">
                    <h5 class="modal-title fw-bold"><i class="fas fa-file-invoice-dollar me-2"></i> Fatura İşlemi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="hemsire_paneli.php">
                    <div class="modal-body p-4 bg-light text-start">
                        <input type="hidden" name="fatura_yatis_id" value="<?php echo $h['id']; ?>">
                        <input type="hidden" name="fatura_hasta_id" value="<?php echo $h['hasta_id']; ?>">
                        
                        <div class="mb-3 text-center">
                            <h5 class="fw-bold text-dark mb-0"><?php echo $h['hasta_adi']; ?></h5>
                            <p class="text-danger fw-bold small">Toplam Yattığı Gün: <?php echo $gun_farki; ?></p>
                        </div>

                        <div class="mb-3 border border-primary p-2 rounded bg-white">
                            <label class="form-label fw-bold small text-primary"><i class="fas fa-shield-alt me-1"></i> Hasta Sigorta Durumu</label>
                            <select name="sigorta_turu" id="sigorta_turu_<?php echo $h['id']; ?>" class="form-select border-primary fw-bold text-primary" onchange="canliHesapla(<?php echo $h['id']; ?>)" required>
                                <option value="Sigortasiz">Sigortasız (Tam Ücret)</option>
                                <option value="SGK" selected>SGK (%80 Devlet Karşılar)</option>
                                <option value="Ozel_Sigorta">Özel Sağlık Sigortası (Tamamlayıcı)</option>
                                <option value="Yesil_Kart">Yeşil Kart (Ücretsiz)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Tıbbi İşlem Tipi</label>
                            <select name="islem_ucreti" id="islem_ucreti_<?php echo $h['id']; ?>" class="form-select border-success fw-bold" onchange="canliHesapla(<?php echo $h['id']; ?>)" required>
                                <option value="1500">Standart Tıbbi Tedavi (1.500 TL)</option>
                                <option value="15000">Küçük Çaplı Ameliyat (15.000 TL)</option>
                                <option value="35000">Orta Çaplı Ameliyat / Anjiyo (35.000 TL)</option>
                                <option value="75000">Açık Kalp / Büyük Ameliyat (75.000 TL)</option>
                            </select>
                        </div>
                        
                        <div class="row bg-white p-3 rounded border mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold small text-info">Normal Oda Günü</label>
                                <input type="number" name="normal_gun" id="normal_gun_<?php echo $h['id']; ?>" class="form-control text-center fw-bold" value="<?php echo $gun_farki; ?>" min="0" oninput="canliHesapla(<?php echo $h['id']; ?>)" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold small text-danger">Yoğun Bakım Günü</label>
                                <input type="number" name="yogun_bakim_gun" id="yogun_bakim_<?php echo $h['id']; ?>" class="form-control text-center fw-bold text-danger" value="0" min="0" oninput="canliHesapla(<?php echo $h['id']; ?>)" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Ödeme Durumu</label>
                            <select name="fatura_durumu" class="form-select fw-bold" required>
                                <option value="Ödendi">Ödendi (Nakit / Kredi Kartı)</option>
                                <option value="Ödenmedi" selected>Ödenmedi (Açık Hesap)</option>
                            </select>
                        </div>

                        <div class="text-center bg-dark text-white p-3 rounded">
                            <span class="small opacity-75">Hastanın Ödeyeceği Net Tutar:</span><br>
                            <span class="fs-3 fw-bold" id="canli_tutar_<?php echo $h['id']; ?>">Hesaplanıyor...</span>
                        </div>
                    </div>
                    <div class="modal-footer bg-white border-top-0 justify-content-center">
                        <button type="submit" name="fatura_kes" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm w-100">Fatura Kes ve Taburcu Et</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function canliHesapla(id) {
        let islem = parseInt(document.getElementById('islem_ucreti_' + id).value) || 0;
        let normal = parseInt(document.getElementById('normal_gun_' + id).value) || 0;
        let yogun = parseInt(document.getElementById('yogun_bakim_' + id).value) || 0;
        let sigorta = document.getElementById('sigorta_turu_' + id).value;
        
        let ham_toplam = islem + (normal * 1500) + (yogun * 5000);
        let odenecek = ham_toplam;
        let indirim_metni = "";

        if(sigorta === 'SGK') {
            odenecek = ham_toplam * 0.20; // Sadece %20'sini öder
            indirim_metni = "<br><span class='text-warning small fs-6'>SGK %80 Karşılıyor</span>";
        } else if(sigorta === 'Ozel_Sigorta') {
            odenecek = 0;
            indirim_metni = "<br><span class='text-success small fs-6'>Özel Sigorta Tamamını Karşılıyor</span>";
        } else if(sigorta === 'Yesil_Kart') {
            odenecek = 0;
            indirim_metni = "<br><span class='text-success small fs-6'>Yeşil Kart (Ücretsiz)</span>";
        } else {
            indirim_metni = "<br><span class='text-danger small fs-6'>Sigorta Yok (Tam Ücret)</span>";
        }

        document.getElementById('canli_tutar_' + id).innerHTML = odenecek.toLocaleString('tr-TR') + ' TL' + indirim_metni;
    }

    document.addEventListener("DOMContentLoaded", function() {
        <?php if(!empty($hastalar)): foreach($hastalar as $h): ?> 
            canliHesapla(<?php echo $h['id']; ?>); 
        <?php endforeach; endif; ?>
    });
</script>
</body>
</html>