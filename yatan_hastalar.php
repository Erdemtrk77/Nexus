<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 1. GÜVENLİK DUVARI
if (!isset($_SESSION['doktor_id'])) { 
    header("Location: doktor_giris.php"); 
    exit(); 
}

include 'baglanti.php'; 
$doctor_id = $_SESSION['doktor_id'];

try {
    // 2. DOKTORUN KİMLİĞİNİ BUL
    $doktor_sorgu = $db->prepare("
        SELECT d.id, d.poliklinik_id, p.ad_soyad, pol.bolum_adi 
        FROM doktorlar d 
        JOIN personeller p ON d.personel_id = p.id 
        JOIN poliklinikler pol ON d.poliklinik_id = pol.id 
        WHERE d.id = ?
    ");
    $doktor_sorgu->execute([$doctor_id]);
    $mevcut_doktor = $doktor_sorgu->fetch(PDO::FETCH_ASSOC);

    if (!$mevcut_doktor) { die("Doktor verisi bulunamadı."); }

    // --- 3. DOKTOR AKSİYONU: DURUM GÜNCELLEME ---
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['durum_guncelle'])) {
        $yatis_id = $_POST['yatis_id'];
        $yeni_durum = $_POST['yeni_durum'];

        $guncelle = $db->prepare("UPDATE yatis_islemleri SET durum = ? WHERE id = ? AND sorumlu_doktor_id = ?");
        $guncelle->execute([$yeni_durum, $yatis_id, $doctor_id]);

        if ($yeni_durum == 'Taburcu' || $yeni_durum == 'Vefat') {
            $cikis_tarihi = date('Y-m-d H:i:s');
            $db->prepare("UPDATE yatis_islemleri SET cikis_tarihi = ? WHERE id = ?")->execute([$cikis_tarihi, $yatis_id]);
        }
        
        header("Location: yatan_hastalar.php");
        exit();
    }

    // --- 4. PROFİL FOTOĞRAFI HARİTASI (GERİ GELDİ!) ---
    $foto_haritasi = [
        1 => "elif.png", 2 => "ahmet.png", 3 => "zeynep.png", 4 => "can.png", 5 => "mehmet.png",
        6 => "ayse.png", 7 => "burak.png", 8 => "selin.png", 9 => "asli.png", 10 => "kemal.png",
        11 => "merve.png", 12 => "hakan.png", 13 => "pelin.png", 14 => "tarik.png", 15 => "cansu.png"
    ];
    $profil_resmi = (array_key_exists($doctor_id, $foto_haritasi) && file_exists("img/" . $foto_haritasi[$doctor_id])) 
        ? "img/" . $foto_haritasi[$doctor_id] 
        : 'https://ui-avatars.com/api/?name=' . urlencode($mevcut_doktor['ad_soyad']) . '&background=00bfa5&color=fff';

    // 5. BU SERVİSTE YATAN HASTALARI ÇEK
    $hastalar_sorgu = $db->prepare("
        SELECT y.*, has.ad_soyad as hasta_adi, has.tc_kimlik as hasta_tc, d_per.ad_soyad as doktor_adi
        FROM yatis_islemleri y
        JOIN hastalar has ON y.hasta_id = has.id
        JOIN doktorlar dr ON y.sorumlu_doktor_id = dr.id
        JOIN personeller d_per ON dr.personel_id = d_per.id
        WHERE y.poliklinik_id = ?
        ORDER BY 
            CASE y.durum 
                WHEN 'Ameliyatta' THEN 1 
                WHEN 'Serviste' THEN 2 
                WHEN 'Taburcu' THEN 3 
                WHEN 'Vefat' THEN 4 
                ELSE 5 
            END ASC, 
            y.giris_tarihi DESC
    ");
    $hastalar_sorgu->execute([$mevcut_doktor['poliklinik_id']]);
    $yatan_hastalar = $hastalar_sorgu->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) { die("Veritabanı Hatası: " . $e->getMessage()); }
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Nexus - Yatan Hastalar (Doktor)</title>
    <link rel="icon" type="image/png" href="img/nexuslogo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        body { background-color: #f5f7fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .text-teal { color: #00bfa5 !important; }
        .bg-teal { background-color: #00bfa5 !important; }
        
        /* Orijinal Doktor Paneli CSS'i (Tasarım Kaymasını Önler) */
        .sidebar { height: 100vh; width: 280px; position: fixed; top: 0; left: 0; background-color: #ffffff; box-shadow: 2px 0 15px rgba(0,0,0,0.05); padding: 30px 20px; z-index: 1000; overflow-y: auto; }
        .main-content { margin-left: 280px; padding: 40px; }
        
        .list-group-item { transition: all 0.2s ease; border-radius: 10px !important; margin-bottom: 8px; border: none !important; }
        .list-group-item:hover { background-color: #f8f9fa; }
        .list-group-item.active { background-color: #e0f7f4 !important; color: #00bfa5 !important; font-weight: bold; }
        
        .table-custom { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.03); border: none !important; }
        .table-custom thead { background-color: #f8f9fa; }
        .table-custom th { font-weight: 600; letter-spacing: 0.5px; border-bottom: 2px solid #edf2f9; padding: 15px; }
        .table-custom td { vertical-align: middle; border-bottom: 1px solid #edf2f9; padding: 15px; }
        
        .btn-custom { transition: all 0.3s ease; }
        .btn-custom:hover { transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="doctor-profile text-center mb-5">
        <img src="<?php echo $profil_resmi; ?>" class="rounded-circle mb-3 shadow" width="110" height="110" style="border: 3px solid #e0f7f4; object-fit: cover;">
        <h5 class="fw-bold text-dark mb-1"><?php echo $mevcut_doktor['ad_soyad']; ?></h5>
        <span class="badge bg-light text-success border px-3 py-2 mt-2 text-wrap shadow-sm"><?php echo $mevcut_doktor['bolum_adi']; ?> Uzmanı</span>
    </div>
    <div class="list-group list-group-flush mt-4">
        <a href="doktor_paneli.php" class="list-group-item list-group-item-action p-3 text-secondary">
            <i class="fas fa-calendar-check text-teal me-2"></i> Randevularım
        </a>
        <a href="yatan_hastalar.php" class="list-group-item list-group-item-action active p-3 shadow-sm">
            <i class="fas fa-procedures me-2"></i> Klinik & Yatan Hastalar
        </a>
        <a href="logout.php" class="list-group-item list-group-item-action text-danger p-3 mt-4">
            <i class="fas fa-sign-out-alt me-2"></i> Güvenli Çıkış
        </a>
    </div>
</div>

<div class="main-content">
    <div class="main-header mb-4">
        <h3 class="fw-bold text-dark mb-1">Servis Yönetimi</h3>
        <p class="text-muted small">
            <i class="fas fa-hospital-user text-teal me-1"></i> <?php echo $mevcut_doktor['bolum_adi']; ?> servisinde yatan veya ameliyatta olan hastalar.
        </p>
    </div>

    <div class="table-custom border">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr class="text-secondary small text-uppercase">
                    <th style="width: 20%;">Hasta Bilgisi</th>
                    <th style="width: 10%;">Oda</th>
                    <th style="width: 20%;">İşlem Detayı</th>
                    <th style="width: 15%;">Yatış Tarihi</th>
                    <th style="width: 10%;">Durum</th>
                    <th class="text-center" style="width: 25%;">Tıbbi Eylem</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($yatan_hastalar)): foreach($yatan_hastalar as $h): ?>
                    <tr>
                        <td>
                            <div class="fw-bold text-dark"><?php echo $h['hasta_adi']; ?></div>
                            <div class="text-muted small">TC: <?php echo $h['hasta_tc']; ?></div>
                        </td>
                        <td><span class="badge bg-secondary px-3 py-2 fs-6 rounded-pill"><?php echo $h['oda_no']; ?></span></td>
                        <td>
                            <div class="fw-bold text-primary"><?php echo $h['islem_turu']; ?></div>
                            <div class="text-secondary small fst-italic"><?php echo $h['islem_detay']; ?></div>
                            <?php if($h['sorumlu_doktor_id'] != $doctor_id): ?>
                                <div class="text-muted small mt-1"><i class="fas fa-user-md text-teal me-1"></i><?php echo $h['doktor_adi']; ?>'nin hastası</div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="text-dark fw-bold"><i class="far fa-calendar-alt text-teal me-1"></i> <?php echo date('d.m.Y', strtotime($h['giris_tarihi'])); ?></div>
                            <div class="text-muted small mt-1"><i class="far fa-clock me-1"></i> <?php echo date('H:i', strtotime($h['giris_tarihi'])); ?></div>
                        </td>
                        <td>
                            <?php 
                                if($h['durum'] == 'Ameliyatta') echo '<span class="badge bg-danger px-3 py-2 shadow-sm"><i class="fas fa-heartbeat me-1"></i>Ameliyatta</span>';
                                else if($h['durum'] == 'Serviste') echo '<span class="badge bg-info text-dark px-3 py-2 shadow-sm">Serviste</span>';
                                else if($h['durum'] == 'Taburcu') echo '<span class="badge bg-success px-3 py-2 shadow-sm">Taburcu Edildi</span>';
                                else echo '<span class="badge bg-dark px-3 py-2 shadow-sm"><i class="fas fa-cross me-1"></i>Vefat</span>';
                            ?>
                        </td>
                        <td class="text-center">
                            <?php if($h['sorumlu_doktor_id'] == $doctor_id && $h['durum'] != 'Taburcu' && $h['durum'] != 'Vefat'): ?>
                                <form method="POST" action="yatan_hastalar.php" class="d-flex justify-content-center gap-2 m-0">
                                    <input type="hidden" name="durum_guncelle" value="1">
                                    <input type="hidden" name="yatis_id" value="<?php echo $h['id']; ?>">
                                    
                                    <?php if($h['durum'] == 'Serviste'): ?>
                                        <button type="submit" name="yeni_durum" value="Ameliyatta" class="btn btn-sm btn-outline-danger btn-custom fw-bold shadow-sm" title="Ameliyata Al">
                                            <i class="fas fa-procedures"></i> Ameliyat
                                        </button>
                                    <?php elseif($h['durum'] == 'Ameliyatta'): ?>
                                        <button type="submit" name="yeni_durum" value="Serviste" class="btn btn-sm btn-outline-info btn-custom fw-bold shadow-sm" title="Servise Geri Çıkar">
                                            <i class="fas fa-arrow-left"></i> Servise Al
                                        </button>
                                    <?php endif; ?>

                                    <button type="submit" name="yeni_durum" value="Taburcu" class="btn btn-sm btn-success btn-custom fw-bold shadow-sm" title="Taburcu Et">
                                        <i class="fas fa-walking"></i> Taburcu
                                    </button>
                                    
                                    <button type="submit" name="yeni_durum" value="Vefat" class="btn btn-sm btn-dark btn-custom fw-bold shadow-sm" title="Vefat" onclick="return confirm('Bu hastayı VEFAT olarak işaretlemek istediğinize emin misiniz?');">
                                        <i class="fas fa-skull"></i>
                                    </button>
                                </form>
                            <?php elseif($h['sorumlu_doktor_id'] == $doctor_id): ?>
                                <span class="badge bg-light text-secondary border px-3 py-2"><i class="fas fa-archive me-1"></i> İşlem Tamamlandı</span>
                            <?php else: ?>
                                <span class="badge bg-light text-danger border px-3 py-2"><i class="fas fa-ban me-1"></i> Yetkiniz Yok</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="fas fa-bed fa-3x text-muted mb-3 opacity-25"></i>
                            <h5 class="text-muted fw-bold">Klinikte Yatan Hasta Yok</h5>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>