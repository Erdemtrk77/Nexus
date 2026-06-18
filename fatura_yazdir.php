<?php
session_start();
include 'baglanti.php';

if (!isset($_GET['yatis_id'])) { die("Fatura bulunamadı!"); }
$yatis_id = $_GET['yatis_id'];

try {
    $sorgu = $db->prepare("
        SELECT f.*, h.ad_soyad as hasta_adi, h.tc_kimlik, y.giris_tarihi, y.cikis_tarihi, y.oda_no, p.bolum_adi, d_per.ad_soyad as doktor_adi
        FROM faturalar f
        JOIN hastalar h ON f.hasta_id = h.id
        JOIN yatis_islemleri y ON f.yatis_id = y.id
        JOIN poliklinikler p ON y.poliklinik_id = p.id
        JOIN doktorlar d ON y.sorumlu_doktor_id = d.id
        JOIN personeller d_per ON d.personel_id = d_per.id
        WHERE f.yatis_id = ?
    ");
    $sorgu->execute([$yatis_id]);
    $fatura = $sorgu->fetch(PDO::FETCH_ASSOC);

    if (!$fatura) { die("Bu yatışa ait kesilmiş bir fatura yok!"); }

} catch (PDOException $e) { die("Hata: " . $e->getMessage()); }
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Fatura - <?php echo $fatura['hasta_adi']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f0f0; padding: 20px; font-family: Arial, sans-serif; }
        .invoice-box { max-width: 800px; margin: auto; padding: 40px; background: #fff; box-shadow: 0 0 15px rgba(0,0,0,0.1); border-top: 10px solid #00bfa5; }
        .logo { font-size: 28px; font-weight: bold; color: #00bfa5; }
        .watermark { position: absolute; top: 40%; left: 30%; font-size: 100px; color: rgba(0, 191, 165, 0.05); transform: rotate(-45deg); z-index: 0; pointer-events: none; }
        .content { z-index: 1; position: relative; }
        @media print {
            body { background: #fff; padding: 0; }
            .invoice-box { box-shadow: none; border-top: 5px solid #00bfa5; }
            .btn-print { display: none; }
        }
    </style>
</head>
<body>

<div class="invoice-box position-relative">
    <div class="watermark">NEXUS SAĞLIK</div>
    <div class="content">
        <div class="row border-bottom pb-3 mb-4">
            <div class="col-6">
                <div class="logo">NEXUS SAĞLIK A.Ş.</div>
                <div class="small text-muted">Kahramanmaraş Sütçü İmam Üni. Kampüsü<br>Tel: 0850 123 45 67<br>Vergi No: 1234567890</div>
            </div>
            <div class="col-6 text-end">
                <h2 class="text-secondary fw-bold">FATURA</h2>
                <div class="fw-bold">Fatura No: <span class="text-danger">NXS-<?php echo str_pad($fatura['id'], 6, '0', STR_PAD_LEFT); ?></span></div>
                <div class="small">Tarih: <?php echo date('d.m.Y H:i', strtotime($fatura['fatura_tarihi'])); ?></div>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-6">
                <h6 class="fw-bold text-muted border-bottom pb-1">Hasta Bilgileri</h6>
                <div><strong>Ad Soyad:</strong> <?php echo $fatura['hasta_adi']; ?></div>
                <div><strong>T.C. Kimlik:</strong> <?php echo $fatura['tc_kimlik']; ?></div>
            </div>
            <div class="col-6 text-end">
                <h6 class="fw-bold text-muted border-bottom pb-1">Yatış Bilgileri</h6>
                <div><strong>Bölüm:</strong> <?php echo $fatura['bolum_adi']; ?></div>
                <div><strong>Sorumlu Hekim:</strong> Dr. <?php echo $fatura['doktor_adi']; ?></div>
                <div><strong>Oda No:</strong> <?php echo $fatura['oda_no']; ?></div>
            </div>
        </div>

        <table class="table table-bordered mb-4">
            <thead class="table-light">
                <tr>
                    <th>Açıklama</th>
                    <th class="text-center">Yatış Tarihi</th>
                    <th class="text-center">Çıkış Tarihi</th>
                    <th class="text-end">Tutar (KDV Dahil)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Tıbbi İşlem ve Yatak Ücreti Bedeli</td>
                    <td class="text-center"><?php echo date('d.m.Y', strtotime($fatura['giris_tarihi'])); ?></td>
                    <td class="text-center"><?php echo date('d.m.Y', strtotime($fatura['cikis_tarihi'])); ?></td>
                    <td class="text-end fw-bold"><?php echo number_format($fatura['toplam_tutar'], 2, ',', '.'); ?> TL</td>
                </tr>
            </tbody>
        </table>

        <div class="row">
            <div class="col-6">
                <div class="p-3 bg-light rounded">
                    <strong>Ödeme Durumu:</strong> 
                    <?php if($fatura['durum'] == 'Ödendi'): ?>
                        <span class="text-success fw-bold">Tahsil Edildi (ÖDENDİ)</span>
                    <?php else: ?>
                        <span class="text-danger fw-bold">Açık Hesap (ÖDENMEDİ)</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-6 text-end">
                <h4 class="fw-bold text-teal">GENEL TOPLAM: <?php echo number_format($fatura['toplam_tutar'], 2, ',', '.'); ?> TL</h4>
            </div>
        </div>

        <div class="text-center mt-5 pt-3 border-top btn-print">
            <button onclick="window.print()" class="btn btn-lg btn-success px-5 rounded-pill shadow"><i class="fas fa-print me-2"></i> PDF Olarak Kaydet / Yazdır</button>
        </div>
    </div>
</div>

</body>
</html>