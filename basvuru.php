<?php
// HATA DEDEKTİFİ: Sunucunun 500 basmasını engeller, hatayı ekrana yazar!
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'baglanti.php';

$mesaj = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['basvuru_yap'])) {
    $ad = trim($_POST['ad_soyad']);
    $tc = trim($_POST['tc_kimlik']);
    $tel = trim($_POST['telefon']);
    $dep = $_POST['departman'];
    $tecrube = (int)$_POST['tecrube_yil'];
    $not = trim($_POST['cv_notu']);
    $tarih = date('Y-m-d H:i:s');
    $cv_yolu = null;

    try {
        $kontrol = $db->prepare("SELECT id FROM ik_basvurular WHERE tc_kimlik = ? AND durum = 'Bekliyor'");
        $kontrol->execute([$tc]);
        
        if($kontrol->fetch()) {
            $mesaj = "<div class='alert alert-warning shadow-sm border-0 fw-bold'><i class='fas fa-exclamation-triangle me-2'></i> Zaten değerlendirilmekte olan bir başvurunuz var! Lütfen İnsan Kaynakları departmanımızın size ulaşmasını bekleyin.</div>";
        } else {
            // DOSYA YÜKLEME ALANI
            if(isset($_FILES['cv_dosya']) && $_FILES['cv_dosya']['error'] == 0) {
                $uzanti = strtolower(pathinfo($_FILES['cv_dosya']['name'], PATHINFO_EXTENSION));
                if($uzanti == 'pdf') {
                    // InfinityFree hata vermesin diye @ koyduk
                    if(!is_dir('uploads/')) { @mkdir('uploads/', 0777, true); }
                    
                    $yeni_ad = "cv_" . time() . "_" . rand(1000,9999) . ".pdf";
                    $hedef = "uploads/" . $yeni_ad;
                    
                    if(@move_uploaded_file($_FILES['cv_dosya']['tmp_name'], $hedef)) {
                        $cv_yolu = $hedef;
                    }
                } else {
                    $mesaj = "<div class='alert alert-danger shadow-sm border-0 fw-bold'><i class='fas fa-times-circle me-2'></i> Lütfen sadece PDF formatında CV yükleyiniz!</div>";
                }
            }

            if($mesaj == "") {
                $ekle = $db->prepare("INSERT INTO ik_basvurular (ad_soyad, tc_kimlik, telefon, departman, tecrube_yil, cv_notu, cv_dosya, basvuru_tarihi) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $ekle->execute([$ad, $tc, $tel, $dep, $tecrube, $not, $cv_yolu, $tarih]);
                
                $mesaj = "<div class='alert alert-success shadow-sm border-0 fw-bold'><i class='fas fa-check-circle me-2'></i> Başvurunuz Nexus Sağlık İnsan Kaynakları havuzuna başarıyla iletildi! Uygun görülmesi halinde sizinle iletişime geçilecektir.</div>";
            }
        }
    } catch (PDOException $e) {
        $mesaj = "<div class='alert alert-danger'>Veritabanı Hatası: " . $e->getMessage() . "</div>";
    } catch (Exception $e) {
        $mesaj = "<div class='alert alert-danger'>Sistem Hatası: " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kariyer - Nexus Sağlık</title>
    <link rel="icon" type="image/png" href="img/nexuslogo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { 
            background: linear-gradient(135deg, #f5f7fa 0%, #e0f7f4 100%); 
            min-height: 100vh; display: flex; align-items: center; justify-content: center; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 40px 0;
        }
        .career-box { 
            background: white; border-radius: 20px; 
            box-shadow: 0 20px 40px rgba(0, 191, 165, 0.15); overflow: hidden; max-width: 900px; width: 100%; 
        }
        .bg-teal { background-color: #00bfa5 !important; }
        .text-teal { color: #00bfa5 !important; }
        .btn-teal { background-color: #00bfa5; color: white; border: none; transition: 0.3s; }
        .btn-teal:hover { background-color: #008e7a; color: white; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,191,165,0.3); }
        
        .left-panel { background: linear-gradient(135deg, #0d1b2a, #1b263b); color: white; padding: 50px; display: flex; flex-direction: column; justify-content: center; }
        .right-panel { padding: 50px; }
        
        .form-control, .form-select { border-radius: 10px; border: 1px solid #e0e0e0; background-color: #f9fbfc; padding: 12px; }
        .form-control:focus, .form-select:focus { border-color: #00bfa5; box-shadow: 0 0 0 0.25rem rgba(0,191,165,0.25); background-color: white;}
    </style>
</head>
<body>

    <div class="container">
        <div class="career-box row g-0 mx-auto">
            <div class="col-md-5 left-panel text-center text-md-start">
                <i class="fas fa-hospital fa-4x text-teal mb-4"></i>
                <h2 class="fw-bold mb-3">Nexus Sağlık Kariyer</h2>
                <p class="text-white-50 mb-4">Geleceğin sağlık teknolojilerini inşa eden ekibimize katılın. Birlikte hayat kurtaralım.</p>
                
                <div class="d-none d-md-block mt-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-teal rounded-circle p-2 me-3"><i class="fas fa-user-md text-white"></i></div>
                        <span class="fw-bold text-white-50">Uzman Kadro</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-teal rounded-circle p-2 me-3"><i class="fas fa-chart-line text-white"></i></div>
                        <span class="fw-bold text-white-50">Kariyer Gelişimi</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="bg-teal rounded-circle p-2 me-3"><i class="fas fa-heartbeat text-white"></i></div>
                        <span class="fw-bold text-white-50">Modern Tesisler</span>
                    </div>
                </div>
            </div>

            <div class="col-md-7 right-panel">
                <h4 class="fw-bold text-dark mb-1">İş Başvuru Formu</h4>
                <p class="text-muted small mb-4">Aşağıdaki bilgileri doldurup CV'nizi PDF olarak ekleyin.</p>

                <?php if($mesaj != "") echo $mesaj; ?>

                <form method="POST" action="basvuru.php" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold text-secondary small">Adı Soyadı</label>
                            <input type="text" name="ad_soyad" class="form-control" placeholder="Örn: Burak Yılmaz" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary small">T.C. Kimlik No</label>
                            <input type="text" name="tc_kimlik" class="form-control" maxlength="11" placeholder="11 Haneli" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary small">Telefon Numarası</label>
                            <input type="text" name="telefon" class="form-control" placeholder="05XX XXX XX XX" required>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label fw-bold text-secondary small">Başvurulan Departman</label>
                            <select name="departman" class="form-select fw-bold text-teal" required>
                                <option value="">Seçiniz...</option>
                                <option value="Doktor">Doktor Hekim Kadrosu</option>
                                <option value="Hemşire">Hemşire / Sağlık Memuru</option>
                                <option value="İdari">İdari Yönetim / Muhasebe</option>
                                <option value="Güvenlik">Güvenlik Personeli</option>
                                <option value="Temizlik">Temizlik Personeli</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold text-secondary small">Tecrübe (Yıl)</label>
                            <input type="number" name="tecrube_yil" class="form-control" min="0" placeholder="Örn: 3" required>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold text-secondary small"><i class="fas fa-file-pdf text-danger me-1"></i> Detaylı CV'nizi Yükleyin (Sadece PDF)</label>
                            <input type="file" name="cv_dosya" class="form-control border-danger" accept=".pdf" required>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold text-secondary small">Ön Yazı / Kısa CV Özeti</label>
                            <textarea name="cv_notu" class="form-control" rows="2" placeholder="Kendinizden, uzmanlık alanlarınızdan kısaca bahsedin..." required></textarea>
                        </div>

                        <div class="col-md-12 mt-4">
                            <button type="submit" name="basvuru_yap" class="btn btn-teal w-100 btn-lg fw-bold rounded-pill shadow-sm">
                                <i class="fas fa-paper-plane me-2"></i> Başvurumu Gönder
                            </button>
                        </div>
                        
                        <div class="col-md-12 text-center mt-3">
                            <a href="doktor_giris.php" class="text-muted small text-decoration-none"><i class="fas fa-lock me-1"></i> Personel Giriş Portalı</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>