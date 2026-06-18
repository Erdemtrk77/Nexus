<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Sağlık - Global Health Tourism</title>
    
    <link rel="stylesheet" href="style.css">
    
    <link rel="icon" type="image/png" href="img/airplane.png?v=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Montserrat:wght@700&display=swap" rel="stylesheet">
    
    <style>
        :root { 
            --nexus-teal: #00bfa5; 
            --nexus-dark: #1a237e; /* Kurumsal Lacivert */
            --nexus-gray: #455a64;
            --soft-bg: #f8f9fa;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            color: var(--nexus-gray);
            line-height: 1.6;
        }

        /* Hero Section */
        .hero-tourism { 
            background: linear-gradient(rgba(26, 35, 126, 0.85), rgba(0, 191, 165, 0.7)), 
                        url('https://images.unsplash.com/photo-1544161515-4ab6ce6db874?auto=format&fit=crop&w=1500');
            background-size: cover; 
            background-position: center; 
            height: 70vh; 
            display: flex; 
            align-items: center; 
            color: white;
        }

        .hero-tourism h1 {
            font-weight: 800;
            letter-spacing: -1px;
        }

        /* Feature Cards */
        .feature-box { 
            background: white; 
            padding: 40px 30px; 
            border-radius: 16px; 
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            height: 100%;
            border: 1px solid rgba(0,0,0,0.05);
        }

        .feature-box:hover { 
            transform: translateY(-10px); 
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            border-color: var(--nexus-teal);
        }

        .icon-circle { 
            width: 80px; 
            height: 80px; 
            background: #e0f7f4; 
            color: var(--nexus-teal); 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            border-radius: 20px; 
            margin: 0 auto 25px; 
            font-size: 2rem;
        }

        /* Step Cards */
        .step-card { 
            border: none; 
            border-radius: 20px; 
            background: white; 
            padding: 40px 30px; 
            position: relative; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            border-top: 5px solid var(--nexus-teal);
        }

        .step-badge { 
            position: absolute; 
            top: -15px; 
            left: 30px; 
            background: var(--nexus-dark); 
            color: white;
            padding: 6px 18px; 
            border-radius: 8px; 
            font-weight: 700; 
            font-size: 0.75rem;
            letter-spacing: 1px;
        }

        .btn-whatsapp {
            background-color: #25d366;
            color: white;
            border: none;
            transition: 0.3s;
        }

        .btn-whatsapp:hover {
            background-color: #128c7e;
            color: white;
            transform: scale(1.05);
        }

        .section-title {
            font-weight: 700;
            color: var(--nexus-dark);
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>

    <section class="hero-tourism text-center">
        <div class="container">
            <h1 class="display-3">Global Sağlık Rehberiniz</h1>
            <p class="lead fs-4 mb-4 opacity-90">Dünyanın neresinde olursanız olun, VIP standartlarda sağlık hizmeti yanınızda.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="https://wa.me/905444766482" class="btn btn-lg btn-whatsapp px-5 rounded-pill shadow-lg fw-bold">
                    <i class="fab fa-whatsapp me-2"></i> WhatsApp Destek
                </a>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="section-title">Ayrıcalıklı Hizmetlerimiz</h2>
                <p class="text-muted">Tedavi sürecinizin her anında yanınızdayız.</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="feature-box text-center">
                        <div class="icon-circle">
                            <i class="fas fa-hotel"></i>
                        </div>
                        <h5 class="fw-bold">Lüks Konaklama</h5>
                        <p class="text-muted small mb-0">Anlaşmalı 5 yıldızlı otellerde iyileşme sürecinizi huzurla geçirin.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-box text-center">
                        <div class="icon-circle">
                            <i class="fas fa-shuttle-van"></i>
                        </div>
                        <h5 class="fw-bold">VIP Transfer</h5>
                        <p class="text-muted small mb-0">Havalimanı, otel ve hastane arasındaki ulaşımınız özel şoförle sağlanır.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-box text-center">
                        <div class="icon-circle">
                            <i class="fas fa-language"></i>
                        </div>
                        <h5 class="fw-bold">Tercüman Desteği</h5>
                        <p class="text-muted small mb-0">7/24 yanınızda olacak asistanınızla ana dilinizde iletişim kurun.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-box text-center">
                        <div class="icon-circle">
                            <i class="fas fa-check-double"></i>
                        </div>
                        <h5 class="fw-bold">Global Garanti</h5>
                        <p class="text-muted small mb-0">Uluslararası akreditasyonlara sahip yüksek kalite standartları.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container py-5">
            <h2 class="text-center section-title mb-5">Süreç Nasıl İşliyor?</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="step-card h-100">
                        <div class="step-badge">ADIM 01</div>
                        <h5 class="fw-bold mt-2">Ücretsiz Planlama</h5>
                        <p class="small text-muted mb-0">Raporlarınızı gönderin, uzman doktorlarımız online konsültasyon ile tedavi planınızı hazırlasın.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card h-100">
                        <div class="step-badge">ADIM 02</div>
                        <h5 class="fw-bold mt-2">Seyahat & Tedavi</h5>
                        <p class="small text-muted mb-0">Uçağınızdan indiğiniz andan itibaren tüm süreciniz Nexus ekibi tarafından profesyonelce yönetilir.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card h-100">
                        <div class="step-badge">ADIM 03</div>
                        <h5 class="fw-bold mt-2">Sağlıklı Dönüş</h5>
                        <p class="small text-muted mb-0">Tedaviniz sonrası tüm kontrolleriniz tamamlanır ve ülkenize sağlıkla uğurlanırsınız.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-5 text-center text-white" style="background: var(--nexus-dark);">
        <div class="container">
            <h3 class="fw-bold mb-3">Dünyanın 120 Ülkesinden Güven</h3>
            <p class="opacity-75 mb-4">Nexus Sağlık ile sınırları aşan tedavi standartlarını keşfedin.</p>
<a href="https://mail.google.com/mail/?view=cm&fs=1&to=erdemtrk7@gmail.com&su=Sağlık Turizmi Hakkında&body=Merhaba, bilgi almak istiyorum." 
   target="_blank" 
   class="floating-mail-btn shadow-lg">
    <div class="blinking-dot-mail"></div>
    <i class="fas fa-envelope-open-text fa-lg"></i>
    <span>Bize E-Posta Gönder</span>
</a>
        </div>
    </footer>

        <a href="index.php" class="back-to-home shadow-sm">
    <i class="fas fa-chevron-left me-2"></i>
    <span>Ana Sayfaya Dön</span>
</a>
        
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        
</body>
</html>