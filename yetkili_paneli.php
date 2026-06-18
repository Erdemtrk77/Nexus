<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['yetkili_id'])) { 
    header("Location: doktor_giris.php"); 
    exit(); 
}

include 'baglanti.php'; 
$yetkili_id = $_SESSION['yetkili_id'];

$islem_mesaji = "";
if (isset($_SESSION['mesaj'])) {
    $islem_mesaji = $_SESSION['mesaj'];
    unset($_SESSION['mesaj']); 
}

$sayfa = isset($_GET['sayfa']) ? $_GET['sayfa'] : 'ik';

try {
    $y_sorgu = $db->prepare("SELECT * FROM yetkililer WHERE id = ?");
    $y_sorgu->execute([$yetkili_id]);
    $yetkili = $y_sorgu->fetch(PDO::FETCH_ASSOC);

    $foto_yolu = "img/erdem.png";
    if (file_exists($foto_yolu)) {
        $profil_resmi = $foto_yolu;
    } else {
        $profil_resmi = 'https://ui-avatars.com/api/?name=' . urlencode($yetkili['ad_soyad']) . '&background=00bfa5&color=ffffff';
    }

    $bekleyen_basvuru_sayisi = $db->query("SELECT COUNT(id) FROM ik_basvurular WHERE durum = 'Bekliyor'")->fetchColumn();

    // ==========================================
    // 1. İNSAN KAYNAKLARI (HR)
    // ==========================================
    if($sayfa == 'ik') {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['personel_ekle'])) {
            $ekle = $db->prepare("INSERT INTO ik_personel (ad_soyad, tc_kimlik, departman, gorev_alani, maas, ise_giris_tarihi, kalan_izin, tecrube_yil, durum) VALUES (?, ?, ?, ?, ?, ?, 14, ?, 'Aktif')");
            $ekle->execute([trim($_POST['ad_soyad']), trim($_POST['tc_kimlik']), $_POST['departman'], trim($_POST['gorev_alani']), (float)$_POST['maas'], date('Y-m-d'), (int)$_POST['tecrube_yil']]);
            $_SESSION['mesaj'] = "<div class='alert alert-success shadow-sm fw-bold'><i class='fas fa-user-plus me-2'></i> Yeni personel eklendi!</div>";
            header("Location: yetkili_paneli.php?sayfa=ik"); exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['personel_duzenle'])) {
            $db->prepare("UPDATE ik_personel SET maas = ?, kalan_izin = ?, durum = ? WHERE id = ?")->execute([(float)$_POST['yeni_maas'], (int)$_POST['kalan_izin'], $_POST['yeni_durum'], $_POST['duzenle_id']]);
            $_SESSION['mesaj'] = "<div class='alert alert-info shadow-sm fw-bold'><i class='fas fa-check-circle me-2'></i> Personel güncellendi!</div>";
            header("Location: yetkili_paneli.php?sayfa=ik"); exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['personel_sil'])) {
            $db->prepare("DELETE FROM ik_personel WHERE id = ?")->execute([$_POST['silinecek_id']]);
            $_SESSION['mesaj'] = "<div class='alert alert-danger shadow-sm text-dark fw-bold'><i class='fas fa-user-times me-2 text-danger'></i> Personel silindi!</div>";
            header("Location: yetkili_paneli.php?sayfa=ik"); exit();
        }

        $toplam_personel = $db->query("SELECT COUNT(id) FROM ik_personel")->fetchColumn();
        $aktif_personel = $db->query("SELECT COUNT(id) FROM ik_personel WHERE durum = 'Aktif'")->fetchColumn();
        $izinli_personel = $db->query("SELECT COUNT(id) FROM ik_personel WHERE durum IN ('Yıllık İzinde', 'Raporlu')")->fetchColumn();
        $toplam_maas = $db->query("SELECT SUM(maas) FROM ik_personel WHERE durum != 'İşten Ayrıldı'")->fetchColumn() ?: 0;
        
        $personeller = $db->query("SELECT * FROM ik_personel ORDER BY departman ASC, maas DESC")->fetchAll(PDO::FETCH_ASSOC);

        $dep_dagilim = $db->query("SELECT departman, COUNT(*) as sayi FROM ik_personel GROUP BY departman")->fetchAll(PDO::FETCH_ASSOC);
        $grafik_etiketler = []; $grafik_veriler = [];
        foreach($dep_dagilim as $d) { $grafik_etiketler[] = $d['departman']; $grafik_veriler[] = $d['sayi']; }
    }

    // ==========================================
    // 2. FİNANS VE MUHASEBE
    // ==========================================
    if($sayfa == 'finans') {
        $ciro_sorgu = $db->query("SELECT SUM(toplam_tutar) FROM faturalar")->fetchColumn() ?: 0;
        $tahsil_edilen = $db->query("SELECT SUM(toplam_tutar) FROM faturalar WHERE durum = 'Ödendi'")->fetchColumn() ?: 0;
        $alacaklar = $db->query("SELECT SUM(toplam_tutar) FROM faturalar WHERE durum = 'Ödenmedi'")->fetchColumn() ?: 0;

        $faturalar = $db->query("SELECT f.*, h.ad_soyad as hasta_adi, y.islem_turu FROM faturalar f JOIN hastalar h ON f.hasta_id = h.id JOIN yatis_islemleri y ON f.yatis_id = y.id ORDER BY f.fatura_tarihi DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    // ==========================================
    // 3. İŞ BAŞVURULARI (CV PDF EKLENTİLİ)
    // ==========================================
    if($sayfa == 'basvuru') {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['basvuru_reddet'])) {
            $db->prepare("UPDATE ik_basvurular SET durum = 'Reddedildi' WHERE id = ?")->execute([$_POST['basvuru_id']]);
            $_SESSION['mesaj'] = "<div class='alert alert-danger shadow-sm border-0 fw-bold'><i class='fas fa-times-circle me-2'></i> Başvuru reddedildi.</div>";
            header("Location: yetkili_paneli.php?sayfa=basvuru"); exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['basvuru_onayla'])) {
            $b_id = $_POST['basvuru_id']; $ad = $_POST['ad']; $tc = $_POST['tc']; $dep = $_POST['departman']; $tecrube = $_POST['tecrube'];
            $gorev = trim($_POST['gorev_alani']); $maas = (float)$_POST['maas'];

            $db->prepare("INSERT INTO ik_personel (ad_soyad, tc_kimlik, departman, gorev_alani, maas, ise_giris_tarihi, kalan_izin, tecrube_yil, durum) VALUES (?, ?, ?, ?, ?, ?, 14, ?, 'Aktif')")->execute([$ad, $tc, $dep, $gorev, $maas, date('Y-m-d'), $tecrube]);
            $db->prepare("UPDATE ik_basvurular SET durum = 'Onaylandı' WHERE id = ?")->execute([$b_id]);

            $_SESSION['mesaj'] = "<div class='alert alert-success shadow-sm border-0 fw-bold'><i class='fas fa-handshake me-2'></i> $ad adlı aday işe alındı!</div>";
            header("Location: yetkili_paneli.php?sayfa=basvuru"); exit();
        }

        // CV Dosya yolunu da çekecek şekilde güncellendi
        $basvurular = $db->query("SELECT * FROM ik_basvurular WHERE durum = 'Bekliyor' ORDER BY basvuru_tarihi DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

} catch (PDOException $e) { die("Veritabanı Hatası: " . $e->getMessage()); }
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Nexus Hastane Yönetimi</title>
    <link rel="icon" type="image/png" href="img/nexuslogo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <?php if($sayfa == 'ik' || $sayfa == 'finans') echo '<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>'; ?>
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .text-teal { color: #00bfa5 !important; }
        .bg-teal { background-color: #00bfa5 !important; color: white !important; }
        .btn-teal { background-color: #00bfa5; color: white; border: none; transition: 0.3s; }
        .btn-teal:hover { background-color: #008e7a; color: white; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,191,165,0.3); }

        .sidebar { height: 100vh; width: 280px; position: fixed; top: 0; left: 0; background-color: #0d1b2a; box-shadow: 2px 0 15px rgba(0,0,0,0.2); padding: 30px 20px; color: white; z-index:100;}
        .main-content { margin-left: 280px; padding: 40px; }
        
        .list-group-item { background: transparent; color: rgba(255,255,255,0.6); border: none; transition: 0.3s; margin-bottom: 5px; border-radius: 10px; }
        .list-group-item:hover { background: rgba(255,255,255,0.1); color: white; }
        .list-group-item.active { background: linear-gradient(45deg, #00bfa5, #008e7a); color: #fff; font-weight: bold; box-shadow: 0 4px 10px rgba(0,191,165,0.3);}
        
        .stat-card { border-radius: 15px; border: none; transition: 0.3s; background: white; border-left: 5px solid #0d1b2a; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .icon-box { width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; border-radius: 12px; background: rgba(13, 27, 42, 0.1); color: #0d1b2a; }
        
        .table-custom { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .table-custom th { font-weight: 600; color: #0d1b2a; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.5px; }
        
        .filter-btn { border-radius: 20px; font-weight: bold; transition: 0.3s; margin-right: 5px; margin-bottom: 10px;}
        
        .dep-Doktor { background-color: #e0f7f4; color: #00bfa5; border: 1px solid #b2dfdb; }
        .dep-Hemşire { background-color: #e3f2fd; color: #1565c0; border: 1px solid #bbdefb; }
        .dep-Güvenlik { background-color: #f5f5f5; color: #616161; border: 1px solid #e0e0e0; }
        .dep-Temizlik { background-color: #fff3e0; color: #f57c00; border: 1px solid #ffe0b2; }
        .dep-İdari { background-color: #f3e5f5; color: #4a148c; border: 1px solid #e1bee7; }
        
        .profile-img { width: 120px; height: 120px; object-fit: cover; border: 4px solid rgba(0,191,165,0.5); }
        .chart-container { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); margin-bottom: 30px;}
    </style>
</head>
<body>

<div class="sidebar">
    <div class="text-center mb-5 border-bottom border-secondary pb-4">
        <img src="<?php echo $profil_resmi; ?>" class="rounded-circle mb-3 shadow-lg profile-img">
        <h5 class="fw-bold text-white mb-1"><?php echo $yetkili['ad_soyad']; ?></h5>
        <span class="badge bg-teal px-3 py-2 mt-1 text-wrap rounded-pill shadow-sm">Nexus Hastane Yönetimi</span>
    </div>
    <div class="list-group list-group-flush">
        <a href="yetkili_paneli.php?sayfa=ik" class="list-group-item list-group-item-action <?php echo ($sayfa=='ik')?'active':''; ?> px-4 py-3"><i class="fas fa-users-cog me-3"></i> İnsan Kaynakları</a>
        
        <a href="yetkili_paneli.php?sayfa=basvuru" class="list-group-item list-group-item-action <?php echo ($sayfa=='basvuru')?'active':''; ?> px-4 py-3 d-flex justify-content-between align-items-center">
            <div><i class="fas fa-user-tie me-3"></i> Gelen Başvurular</div>
            <?php if($bekleyen_basvuru_sayisi > 0): ?>
                <span class="badge bg-danger rounded-pill"><?php echo $bekleyen_basvuru_sayisi; ?></span>
            <?php endif; ?>
        </a>

        <a href="yetkili_paneli.php?sayfa=finans" class="list-group-item list-group-item-action <?php echo ($sayfa=='finans')?'active':''; ?> px-4 py-3"><i class="fas fa-chart-line me-3"></i> Finans Raporları</a>
        <a href="logout.php" class="list-group-item list-group-item-action text-danger px-4 py-3 mt-4"><i class="fas fa-power-off me-3"></i> Sistemi Kapat</a>
    </div>
</div>

<div class="main-content">
    <?php if($islem_mesaji != "") { echo $islem_mesaji; } ?>

    <?php if($sayfa == 'ik'): ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h2 class="fw-bold text-dark mb-1">İnsan Kaynakları (HR) Paneli</h2><p class="text-muted">Personel kadrosu, maaş ödemeleri ve departman yönetimi.</p></div>
        <button class="btn btn-teal fw-bold rounded-pill px-4 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#ekleModal"><i class="fas fa-user-plus me-2"></i>Yeni Personel Ekle</button>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-md-3"><div class="card stat-card shadow-sm p-4"><div class="d-flex justify-content-between align-items-center"><div><p class="mb-1 text-muted fw-bold small">TOPLAM PERSONEL</p><h3 class="mb-0 fw-bold text-dark"><?php echo $toplam_personel; ?></h3></div><div class="icon-box"><i class="fas fa-users fa-2x"></i></div></div></div></div>
        <div class="col-md-3"><div class="card stat-card shadow-sm p-4" style="border-left-color: #00bfa5;"><div class="d-flex justify-content-between align-items-center"><div><p class="mb-1 text-muted fw-bold small">AKTİF ÇALIŞAN</p><h3 class="mb-0 fw-bold text-dark"><?php echo $aktif_personel; ?></h3></div><div class="icon-box" style="background: #e0f7f4; color: #00bfa5;"><i class="fas fa-user-check fa-2x"></i></div></div></div></div>
        <div class="col-md-3"><div class="card stat-card shadow-sm p-4" style="border-left-color: #f9a825;"><div class="d-flex justify-content-between align-items-center"><div><p class="mb-1 text-muted fw-bold small">İZİNLİ / RAPORLU</p><h3 class="mb-0 fw-bold text-dark"><?php echo $izinli_personel; ?></h3></div><div class="icon-box" style="background: #fff8e1; color: #f9a825;"><i class="fas fa-plane-departure fa-2x"></i></div></div></div></div>
        <div class="col-md-3"><div class="card stat-card shadow-sm p-4" style="border-left-color: #c62828;"><div class="d-flex justify-content-between align-items-center"><div><p class="mb-1 text-muted fw-bold small">AYLIK MAAŞ GİDERİ</p><h3 class="mb-0 fw-bold text-dark">₺<?php echo number_format($toplam_maas/1000, 0, ',', '.'); ?>K</h3></div><div class="icon-box" style="background: #ffebee; color: #c62828;"><i class="fas fa-lira-sign fa-2x"></i></div></div></div></div>
    </div>
    <div class="mb-3">
        <button class="btn btn-dark filter-btn active" onclick="filtrele('Hepsi', this)">Tüm Personeller</button>
        <button class="btn btn-outline-dark filter-btn" onclick="filtrele('Doktor', this)"><i class="fas fa-user-md me-1"></i> Doktor</button>
        <button class="btn btn-outline-dark filter-btn" onclick="filtrele('Hemşire', this)"><i class="fas fa-user-nurse me-1"></i> Hemşire</button>
        <button class="btn btn-outline-dark filter-btn" onclick="filtrele('İdari', this)"><i class="fas fa-calculator me-1"></i> İdari</button>
        <button class="btn btn-outline-dark filter-btn" onclick="filtrele('Güvenlik', this)"><i class="fas fa-shield-alt me-1"></i> Güvenlik</button>
        <button class="btn btn-outline-dark filter-btn" onclick="filtrele('Temizlik', this)"><i class="fas fa-broom me-1"></i> Temizlik</button>
    </div>
    <div class="table-custom border shadow-sm mb-5">
        <table class="table table-hover align-middle mb-0" id="personelTablosu">
            <thead class="bg-light"><tr><th class="p-3 ps-4">Personel Adı</th><th>Departman & Görev</th><th>İşe Giriş</th><th>Maaş & Durum</th><th class="text-center">İşlem</th></tr></thead>
            <tbody>
                <?php if(!empty($personeller)): foreach($personeller as $p): ?>
                    <tr class="personel-satir <?php echo ($p['durum'] == 'İşten Ayrıldı') ? 'opacity-50 bg-light' : ''; ?>" data-departman="<?php echo $p['departman']; ?>">
                        <td class="p-3 ps-4 fw-bold"><?php echo $p['ad_soyad']; ?> <br> <span class="text-muted small fw-normal">TC: <?php echo $p['tc_kimlik']; ?></span></td>
                        <td><span class="badge dep-<?php echo $p['departman']; ?> px-2 py-1"><?php echo $p['departman']; ?></span><br><span class="small fw-bold text-muted"><?php echo $p['gorev_alani']; ?></span></td>
                        <td><?php echo date('d.m.Y', strtotime($p['ise_giris_tarihi'])); ?></td>
                        <td><span class="fw-bold">₺<?php echo number_format($p['maas'], 0, ',', '.'); ?></span><br><span class="small text-primary fw-bold"><?php echo $p['durum']; ?></span></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-dark fw-bold rounded-pill px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $p['id']; ?>"><i class="fas fa-edit"></i></button>
                        </td>
                    </tr>
                    <div class="modal fade" id="editModal<?php echo $p['id']; ?>" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 shadow-lg"><div class="modal-header text-white border-0" style="background-color: #0d1b2a;"><h5 class="modal-title fw-bold"><i class="fas fa-user-cog me-2"></i> Personel Yönetimi</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><form method="POST" action="yetkili_paneli.php?sayfa=ik"><div class="modal-body p-4 bg-light text-start"><input type="hidden" name="duzenle_id" value="<?php echo $p['id']; ?>"><div class="row g-3 mb-3"><div class="col-md-6"><label class="form-label fw-bold small">Aylık Maaş (₺)</label><input type="number" name="yeni_maas" class="form-control fw-bold" value="<?php echo $p['maas']; ?>" required></div><div class="col-md-6"><label class="form-label fw-bold small">Durum</label><select name="yeni_durum" class="form-select fw-bold"><option value="Aktif" <?php if($p['durum'] == 'Aktif') echo 'selected'; ?>>Aktif</option><option value="Yıllık İzinde" <?php if($p['durum'] == 'Yıllık İzinde') echo 'selected'; ?>>Yıllık İzinde</option><option value="İşten Ayrıldı" <?php if($p['durum'] == 'İşten Ayrıldı') echo 'selected'; ?>>İşten Ayrıldı</option></select></div><input type="hidden" name="kalan_izin" value="<?php echo $p['kalan_izin']; ?>"></div></div><div class="modal-footer"><button type="submit" name="personel_sil" class="btn btn-danger" onclick="return confirm('Silinsin mi?');">Sil</button><button type="submit" name="personel_duzenle" class="btn btn-teal">Kaydet</button></div></form></div></div></div>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>

    <div class="modal fade" id="ekleModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content border-0 shadow-lg"><div class="modal-header text-white border-0" style="background-color: #0d1b2a;"><h5 class="modal-title fw-bold"><i class="fas fa-user-plus me-2"></i> Yeni Personel Formu</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><form method="POST" action="yetkili_paneli.php?sayfa=ik"><div class="modal-body p-4 bg-light"><div class="row g-3"><div class="col-md-6"><label class="form-label fw-bold small">Adı Soyadı</label><input type="text" name="ad_soyad" class="form-control" required></div><div class="col-md-6"><label class="form-label fw-bold small">T.C. Kimlik</label><input type="text" name="tc_kimlik" class="form-control" maxlength="11" required></div><div class="col-md-6"><label class="form-label fw-bold small">Departman (Zümre)</label><select name="departman" class="form-select fw-bold text-teal" required><option value="Doktor">Doktor</option><option value="Hemşire">Hemşire</option><option value="İdari">İdari</option><option value="Güvenlik">Güvenlik</option><option value="Temizlik">Temizlik</option></select></div><div class="col-md-6"><label class="form-label fw-bold small">Görev Alanı</label><input type="text" name="gorev_alani" class="form-control" required></div><div class="col-md-6"><label class="form-label fw-bold small">Net Maaş (₺)</label><input type="number" name="maas" class="form-control fw-bold text-success" required></div><div class="col-md-6"><label class="form-label fw-bold small">Tecrübe (Yıl)</label><input type="number" name="tecrube_yil" class="form-control" required></div></div></div><div class="modal-footer bg-white border-top-0"><button type="submit" name="personel_ekle" class="btn btn-teal rounded-pill px-4 fw-bold shadow-sm">Kaydı Tamamla</button></div></form></div></div></div>
    
    <script>
    function filtrele(departman, btn) {
        document.querySelectorAll('.filter-btn').forEach(b => { b.classList.remove('btn-dark'); b.classList.add('btn-outline-dark'); });
        btn.classList.remove('btn-outline-dark'); btn.classList.add('btn-dark');
        document.querySelectorAll('.personel-satir').forEach(satir => {
            satir.style.display = (departman === 'Hepsi' || satir.getAttribute('data-departman') === departman) ? '' : 'none';
        });
    }
    </script>
    <?php endif; ?>

    <?php if($sayfa == 'finans'): ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h2 class="fw-bold text-dark mb-1">Finans ve Gelir Raporları</h2><p class="text-muted">Hastanenin kesilen faturaları ve tahsilatları.</p></div>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-md-4"><div class="card shadow-sm p-4" style="background-color: #0d1b2a; color: white;"><p class="mb-1 small text-white-50">TOPLAM CİRO</p><h3 class="fw-bold">₺<?php echo number_format($ciro_sorgu, 2, ',', '.'); ?></h3></div></div>
        <div class="col-md-4"><div class="card shadow-sm p-4 bg-teal text-white"><p class="mb-1 small text-white-50">TAHSİL EDİLEN</p><h3 class="fw-bold">₺<?php echo number_format($tahsil_edilen, 2, ',', '.'); ?></h3></div></div>
        <div class="col-md-4"><div class="card shadow-sm p-4" style="background-color: #c62828; color: white;"><p class="mb-1 small text-white-50">BEKLEYEN ALACAK</p><h3 class="fw-bold">₺<?php echo number_format($alacaklar, 2, ',', '.'); ?></h3></div></div>
    </div>
    <div class="table-custom border shadow-sm">
        <div class="bg-light p-3 border-bottom"><h5 class="m-0 fw-bold text-dark"><i class="fas fa-file-invoice text-teal me-2"></i>Kesilen Tüm Faturalar</h5></div>
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-white"><tr><th class="p-3 ps-4">Fatura No</th><th>Hasta Bilgisi</th><th>İşlem Türü</th><th>Tarih</th><th>Tutar</th><th class="text-center">Durum</th></tr></thead>
            <tbody>
                <?php if(!empty($faturalar)): foreach($faturalar as $f): ?>
                    <tr>
                        <td class="p-3 ps-4 fw-bold text-secondary">NXS-<?php echo str_pad($f['id'], 6, '0', STR_PAD_LEFT); ?></td>
                        <td><div class="fw-bold text-dark fs-6"><?php echo $f['hasta_adi']; ?></div></td>
                        <td class="text-muted small fw-bold"><?php echo $f['islem_turu']; ?></td>
                        <td class="text-muted"><i class="far fa-calendar-alt me-1"></i> <?php echo date('d.m.Y', strtotime($f['fatura_tarihi'])); ?></td>
                        <td class="fw-bold text-dark fs-6">₺<?php echo number_format($f['toplam_tutar'], 2, ',', '.'); ?></td>
                        <td class="text-center">
                            <?php if($f['durum'] == 'Ödendi'): ?> <span class="badge bg-teal px-3 py-2 rounded-pill"><i class="fas fa-check me-1"></i> Tahsil Edildi</span>
                            <?php else: ?> <span class="badge bg-danger px-3 py-2 rounded-pill"><i class="fas fa-clock me-1"></i> Bekliyor</span> <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="6" class="text-center py-5 text-muted">Henüz fatura bulunmamaktadır.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <?php if($sayfa == 'basvuru'): ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h2 class="fw-bold text-dark mb-1">İnsan Kaynakları Başvuru Havuzu</h2><p class="text-muted">Web sitesi üzerinden yapılan CV başvuruları.</p></div>
    </div>
    <div class="table-custom border shadow-sm mb-5">
        <div class="bg-light p-3 border-bottom"><h5 class="m-0 fw-bold text-dark"><i class="fas fa-inbox text-teal me-2"></i>Bekleyen Başvurular (<?php echo $bekleyen_basvuru_sayisi; ?>)</h5></div>
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-white"><tr><th class="p-3 ps-4">Aday Bilgisi</th><th>İletişim</th><th>Departman & Tecrübe</th><th>CV / Ön Yazı</th><th class="text-center">Değerlendirme</th></tr></thead>
            <tbody>
                <?php if(!empty($basvurular)): foreach($basvurular as $b): ?>
                    <tr>
                        <td class="p-3 ps-4">
                            <div class="fw-bold text-dark fs-6"><?php echo $b['ad_soyad']; ?></div>
                            <div class="text-muted small">TC: <?php echo $b['tc_kimlik']; ?></div>
                        </td>
                        <td class="fw-bold text-secondary"><i class="fas fa-phone-alt me-1 text-teal"></i> <?php echo $b['telefon']; ?></td>
                        <td><span class="badge dep-<?php echo $b['departman']; ?> px-3 py-2 rounded-pill mb-1"><?php echo $b['departman']; ?></span><div class="text-dark small fw-bold mt-1"><?php echo $b['tecrube_yil']; ?> Yıl Tecrübe</div></td>
                        
                        <td style="width: 150px;">
                            <button class="btn btn-sm btn-light border text-dark shadow-sm mb-1 w-100" data-bs-toggle="modal" data-bs-target="#cvModal<?php echo $b['id']; ?>">
                                <i class="fas fa-file-alt text-primary me-1"></i> Ön Yazı
                            </button>
                            <?php if(!empty($b['cv_dosya'])): ?>
                                <a href="<?php echo htmlspecialchars($b['cv_dosya']); ?>" target="_blank" class="btn btn-sm btn-outline-danger shadow-sm fw-bold w-100 mt-1">
                                    <i class="fas fa-file-pdf"></i> PDF İndir
                                </a>
                            <?php endif; ?>
                        </td>

                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <form method="POST" action="yetkili_paneli.php?sayfa=basvuru" class="m-0"><input type="hidden" name="basvuru_id" value="<?php echo $b['id']; ?>"><button type="submit" name="basvuru_reddet" class="btn btn-sm btn-outline-danger fw-bold rounded-pill px-3 shadow-sm"><i class="fas fa-times me-1"></i> Reddet</button></form>
                                <button class="btn btn-sm btn-teal fw-bold rounded-pill px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#iseAlModal<?php echo $b['id']; ?>"><i class="fas fa-check me-1"></i> İşe Al</button>
                            </div>
                        </td>
                    </tr>
                    
                    <div class="modal fade" id="cvModal<?php echo $b['id']; ?>" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 shadow-lg"><div class="modal-header bg-light border-0"><h5 class="modal-title fw-bold text-dark"><i class="fas fa-file-signature text-teal me-2"></i> <?php echo $b['ad_soyad']; ?> - Ön Yazı</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body p-4 bg-white text-start"><p class="mb-0 text-dark" style="line-height: 1.6;"><?php echo nl2br(htmlspecialchars($b['cv_notu'])); ?></p></div></div></div></div>
                    
                    <div class="modal fade" id="iseAlModal<?php echo $b['id']; ?>" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 shadow-lg"><div class="modal-header text-white border-0" style="background-color: #0d1b2a;"><h5 class="modal-title fw-bold"><i class="fas fa-handshake me-2"></i> İşe Alım Onayı</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><form method="POST" action="yetkili_paneli.php?sayfa=basvuru"><div class="modal-body p-4 bg-light text-start"><input type="hidden" name="basvuru_id" value="<?php echo $b['id']; ?>"><input type="hidden" name="ad" value="<?php echo $b['ad_soyad']; ?>"><input type="hidden" name="tc" value="<?php echo $b['tc_kimlik']; ?>"><input type="hidden" name="departman" value="<?php echo $b['departman']; ?>"><input type="hidden" name="tecrube" value="<?php echo $b['tecrube_yil']; ?>"><div class="mb-3"><label class="form-label fw-bold small text-secondary">Adaya Verilecek Görev / Unvan</label><input type="text" name="gorev_alani" class="form-control fw-bold border-teal" required></div><div class="mb-3"><label class="form-label fw-bold small text-secondary">Aylık Net Maaşı (₺)</label><input type="number" step="0.01" name="maas" class="form-control fw-bold text-success border-success" required></div></div><div class="modal-footer bg-white border-top-0 justify-content-center"><button type="submit" name="basvuru_onayla" class="btn btn-teal rounded-pill px-5 fw-bold shadow-sm w-100">Personeli Kaydet ve İşe Al</button></div></form></div></div></div>
                <?php endforeach; else: ?>
                    <tr><td colspan="5" class="text-center py-5 text-muted">Bekleyen başvuru bulunmamaktadır.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>