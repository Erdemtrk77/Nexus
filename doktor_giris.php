<?php
session_start();
include 'baglanti.php';

$hata = "";

// 1. DOKTOR GİRİŞİ
if (isset($_POST['doktor_giris'])) {
    $tc = trim($_POST['kullanici']);
    $sifre = trim($_POST['sifre']);
    
    $sorgu = $db->prepare("SELECT d.id as doktor_id, p.sifre_hash FROM doktorlar d JOIN personeller p ON d.personel_id = p.id WHERE p.tc_kimlik = ?");
    $sorgu->execute([$tc]);
    $hesap = $sorgu->fetch();
    
    if ($hesap && (password_verify($sifre, $hesap['sifre_hash']) || $sifre == $hesap['sifre_hash'])) { 
        $_SESSION['doktor_id'] = $hesap['doktor_id']; 
        header("Location: doktor_paneli.php"); 
        exit(); 
    } else { 
        $hata = "Hatalı Doktor TC veya Şifre!"; 
    }
}

// 2. HEMŞİRE GİRİŞİ (Artık hata vermeyecek, personeller tablosundan çekecek)
if (isset($_POST['hemsire_giris'])) {
    $tc = trim($_POST['kullanici']);
    $sifre = trim($_POST['sifre']);
    
    $sorgu = $db->prepare("SELECT h.id as hemsire_id, p.sifre_hash FROM hemsireler h JOIN personeller p ON h.personel_id = p.id WHERE p.tc_kimlik = ?");
    $sorgu->execute([$tc]);
    $hesap = $sorgu->fetch();
    
    if ($hesap && (password_verify($sifre, $hesap['sifre_hash']) || $sifre == $hesap['sifre_hash'])) { 
        $_SESSION['hemsire_id'] = $hesap['hemsire_id']; 
        header("Location: hemsire_paneli.php"); 
        exit(); 
    } else { 
        $hata = "Hatalı Hemşire TC veya Şifre!"; 
    }
}

// 3. YETKİLİ (MÜDÜR) GİRİŞİ
if (isset($_POST['yetkili_giris'])) {
    $kadi = trim($_POST['kullanici']);
    $sifre = trim($_POST['sifre']);
    
    $sorgu = $db->prepare("SELECT * FROM yetkililer WHERE kullanici_adi = ? AND sifre = ?");
    $sorgu->execute([$kadi, $sifre]);
    $yetkili = $sorgu->fetch();
    
    if ($yetkili) { 
        $_SESSION['yetkili_id'] = $yetkili['id']; 
        header("Location: yetkili_paneli.php"); 
        exit(); 
    } else { 
        $hata = "Hatalı Yetkili Kullanıcı Adı veya Şifre!"; 
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Nexus Hastanesi - Portal Girişi</title>
    <link rel="icon" type="image/png" href="img/nexuslogo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { 
            background: linear-gradient(135deg, #e0f7f4 0%, #f5f7fa 100%); 
            height: 100vh; display: flex; align-items: center; justify-content: center; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-box { 
            background: white; padding: 40px; border-radius: 20px; 
            box-shadow: 0 15px 30px rgba(0, 191, 165, 0.15); max-width: 400px; width: 100%; 
            border-top: 8px solid #00bfa5; 
        }
        .text-teal { color: #00bfa5 !important; }
        
        .btn-doktor { background-color: #00bfa5; color: white; border: none; transition: 0.3s; }
        .btn-doktor:hover { background-color: #008e7a; color: white; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,191,165,0.3); }
        
        .btn-hemsire { background-color: #26a69a; color: white; border: none; transition: 0.3s; }
        .btn-hemsire:hover { background-color: #00796b; color: white; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(38,166,154,0.3); }
        
        .btn-yetkili { background-color: #1a237e; color: white; border: none; transition: 0.3s; }
        .btn-yetkili:hover { background-color: #0d47a1; color: white; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(26,35,126,0.3); }

        .input-group-text { background-color: #e0f7f4; border-color: #e0f7f4; color: #00bfa5; border-radius: 10px 0 0 10px !important; }
        .form-control { border-radius: 0 10px 10px 0 !important; }
        .form-control:focus { border-color: #00bfa5; box-shadow: 0 0 0 0.25rem rgba(0,191,165,0.25); background-color: white !important;}
    </style>
</head>
<body>
    <div class="login-box text-center">
        <div class="mb-4">
            <i class="fas fa-hospital fa-4x text-teal mb-2"></i>
            <h3 class="fw-bold text-dark mb-0" style="letter-spacing: 1px;">NEXUS SAĞLIK</h3>
            <p class="text-muted small">Personel Yönetim Portalı</p>
        </div>
        
        <?php if($hata != "") echo "<div class='alert alert-danger shadow-sm border-0 small fw-bold'><i class='fas fa-exclamation-circle me-1'></i> $hata</div>"; ?>

        <form method="POST">
            <div class="mb-3 text-start">
                <label class="form-label fw-bold text-secondary small">TC Kimlik veya Kullanıcı Adı</label>
                <div class="input-group shadow-sm">
                    <span class="input-group-text border-0"><i class="fas fa-user"></i></span>
                    <input type="text" name="kullanici" class="form-control form-control-lg border-0 bg-light" required placeholder="Giriş bilginiz">
                </div>
            </div>
            <div class="mb-4 text-start">
                <label class="form-label fw-bold text-secondary small">Şifreniz</label>
                <div class="input-group shadow-sm">
                    <span class="input-group-text border-0"><i class="fas fa-lock"></i></span>
                    <input type="password" name="sifre" class="form-control form-control-lg border-0 bg-light" required placeholder="••••••••">
                </div>
            </div>

            <div class="d-grid gap-3 mt-4">
                <button type="submit" name="doktor_giris" class="btn btn-doktor btn-lg fw-bold rounded-pill shadow-sm">
                    <i class="fas fa-user-md me-2"></i>Doktor Girişi
                </button>
                <button type="submit" name="hemsire_giris" class="btn btn-hemsire btn-lg fw-bold rounded-pill shadow-sm">
                    <i class="fas fa-user-nurse me-2"></i>Hemşire Girişi
                </button>
                
                <div class="position-relative my-2 text-center">
                    <hr class="text-muted opacity-25">
                    <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 small text-muted fw-bold">YÖNETİM</span>
                </div>

                <button type="submit" name="yetkili_giris" class="btn btn-yetkili btn-lg fw-bold rounded-pill shadow-sm">
                    <i class="fas fa-user-tie me-2"></i>Başhekim / Müdür
                </button>
            </div>
        </form>
    </div>
</body>
</html>