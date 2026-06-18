<?php
session_start();
include 'baglanti.php';

// Hasta TC numarası POST veya GET ile gelebilir
$tc_kimlik = isset($_POST['sorgu_tc']) ? trim($_POST['sorgu_tc']) : (isset($_GET['sorgu_tc']) ? trim($_GET['sorgu_tc']) : '');

if (empty($tc_kimlik)) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Randevu Sorgulama Sonucu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background-color: #f4f7f6; font-family: 'Poppins', sans-serif; }
        .card-custom { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: transform 0.3s; }
        .card-custom:hover { transform: translateY(-5px); }
        .text-teal { color: #00bfa5 !important; }
        .bg-teal { background-color: #00bfa5 !important; }
    </style>
</head>
<body>

<?php
if (isset($_GET['iptal_id'])) {
    $iptal_id = $_GET['iptal_id'];
    
    $iptal_sorgu = $db->prepare("
        UPDATE randevular r 
        JOIN hastalar h ON r.hasta_id = h.id 
        SET r.durum = 'İptal' 
        WHERE r.id = ? AND h.tc_kimlik = ?
    ");
    
    if ($iptal_sorgu->execute([$iptal_id, $tc_kimlik])) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'İptal Edildi!',
                    text: 'Randevunuz başarıyla iptal edilmiştir.',
                    icon: 'success',
                    confirmButtonColor: '#00bfa5',
                    confirmButtonText: 'Tamam',
                    background: '#ffffff',
                    customClass: { popup: 'rounded-4' }
                }).then(() => {
                    window.location.href = 'randevu_sorgula.php?sorgu_tc=$tc_kimlik';
                });
            });
        </script>";
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold text-dark mb-0"><i class="fas fa-clipboard-list text-teal me-2"></i>Aktif Randevularınız</h3>
                <a href="index.php" class="btn btn-outline-secondary rounded-pill px-4 fw-bold">
                    <i class="fas fa-arrow-left me-2"></i>Ana Sayfa
                </a>
            </div>

            <?php
            try {
                // İŞTE SİHİRLİ DOKUNUŞ: CURDATE() (Bugünden büyük olma şartı) KALDIRILDI!
                // Randevu test aşamasında hangi güne alınırsa alınsın görünecek.
                $sorgu = $db->prepare("
                    SELECT r.id as randevu_id, r.randevu_tarihi, r.randevu_saati, r.durum, d.id as doktor_id, p.ad_soyad as doktor_ad, pol.bolum_adi, h.ad_soyad as hasta_ad
                    FROM randevular r
                    JOIN hastalar h ON r.hasta_id = h.id
                    JOIN doktorlar d ON r.doktor_id = d.id
                    JOIN personeller p ON d.personel_id = p.id
                    JOIN poliklinikler pol ON d.poliklinik_id = pol.id
                    WHERE h.tc_kimlik = ? 
                    AND (r.durum NOT IN ('İptal', 'İptal Edildi', 'Tamamlandı') OR r.durum IS NULL) 
                    ORDER BY r.randevu_tarihi ASC, r.randevu_saati ASC
                ");
                $sorgu->execute([$tc_kimlik]);
                $randevular = $sorgu->fetchAll(PDO::FETCH_ASSOC);

                if (count($randevular) > 0):
                    $hasta_ismi = $randevular[0]['hasta_ad'];
                    echo "<p class=".'text-muted mb-4'.">Sayın <strong class='text-dark'>".ucwords($hasta_ismi)."</strong>, aşağıdaki listede yaklaşan randevularınızı görebilirsiniz.</p>";

                    foreach ($randevular as $r):
                        $gosterilen_durum = empty($r['durum']) ? 'Onaylandı' : $r['durum'];
                        if($gosterilen_durum == 'Bekliyor') $gosterilen_durum = 'Onaylandı'; 
            ?>
                <div class="card card-custom mb-4 p-3 border-0">
                    <div class="card-body">
                        <div class="row align-items-center">
                            
                            <div class="col-md-3 text-center text-md-start mb-3 mb-md-0 border-end">
                                <h4 class="fw-bold text-teal mb-0"><?php echo date('d.m.Y', strtotime($r['randevu_tarihi'])); ?></h4>
                                <p class="text-muted fw-bold mb-0 fs-5"><i class="far fa-clock me-1"></i> <?php echo substr($r['randevu_saati'], 0, 5); ?></p>
                            </div>
                            
                            <div class="col-md-5 text-center text-md-start mb-3 mb-md-0 ps-md-4">
                                <span class="badge bg-light text-secondary border px-3 py-2 mb-2 rounded-pill"><?php echo $r['bolum_adi']; ?></span>
                                <h5 class="fw-bold text-dark mb-1">Dr. <?php echo ucwords($r['doktor_ad']); ?></h5>
                                <p class="text-muted small mb-0">Durum: <span class="text-success fw-bold"><i class="fas fa-check-circle me-1"></i> <?php echo $gosterilen_durum; ?></span></p>
                            </div>
                            
                            <div class="col-md-4 text-center text-md-end">
                                <button onclick="iptalOnayi(<?php echo $r['randevu_id']; ?>, '<?php echo $tc_kimlik; ?>')" class="btn btn-outline-danger fw-bold rounded-pill w-100">
                                    <i class="fas fa-ban me-2"></i>Gelemeyeceğim
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            <?php 
                    endforeach;
                else: 
            ?>
                <div class="text-center py-5 bg-white rounded-4 shadow-sm mt-4">
                    <i class="fas fa-calendar-times fa-4x text-light mb-3" style="color: #e0e0e0 !important;"></i>
                    <h4 class="text-muted fw-bold">Aktif Randevunuz Bulunmamaktadır</h4>
                    <p class="text-secondary mb-4"><strong><?php echo htmlspecialchars($tc_kimlik); ?></strong> T.C. Kimlik numarasına ait bekleyen bir randevu kaydı bulunamadı.</p>
                   <a href="index.php?otomatik=randevu" class="btn text-white px-4 py-2 rounded-pill fw-bold" style="background-color: #00bfa5;">Hemen Randevu Al</a>
                </div>
            <?php 
                endif;
            } catch (PDOException $e) {
                echo "<div class='alert alert-danger'>Sistem Hatası: " . $e->getMessage() . "</div>";
            }
            ?>

        </div>
    </div>
</div>

<script>
function iptalOnayi(randevuId, tcKimlik) {
    Swal.fire({
        title: 'Randevu İptali',
        text: "Bu randevuya gelemeyeceğinizi onaylıyor musunuz? İşlem geri alınamaz.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Evet, İptal Et',
        cancelButtonText: 'Vazgeç',
        background: '#ffffff',
        customClass: { popup: 'rounded-4' }
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `randevu_sorgula.php?iptal_id=${randevuId}&sorgu_tc=${tcKimlik}`;
        }
    });
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>