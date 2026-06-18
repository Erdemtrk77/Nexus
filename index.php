<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Sağlık - Sağlığınız, Merkezimizde.</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="icon" type="image/png" href="img/nexuslogo.png"> 
    <link rel="stylesheet" href="style.css?v=1001"> 

</head>
<body>

<div class="modal fade" id="appointmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header bg-primary-custom-light text-white rounded-top-4">
                <h5 class="modal-title fw-bold">Online Randevu</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Kapat"></button>
            </div>
            <div class="modal-body p-4">
               <form id="appointmentForm" action="randevu_kaydet.php" method="POST">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label text-secondary small">T.C. Kimlik No</label>
                                <input type="text" class="form-control bg-light border-0 py-2" id="hastaTc" name="hasta_tc" placeholder="11 Haneli TC Numaranız" maxlength="11" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary small">Ad Soyad</label>
                               <input type="text" class="form-control bg-light border-0 py-2" name="hasta_ad" placeholder="Adınız Soyadınız" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-secondary small">Doğum Tarihi</label>
                                <input type="date" class="form-control bg-light border-0 py-2" name="hasta_dogum" max="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary small">Telefon Numarası</label>
                                <input type="tel" class="form-control bg-light border-0 py-2" id="hastaTel" name="hasta_tel" placeholder="05XX XXX XX XX" maxlength="11" required>
                            </div>

                            <div class="col-md-6">
                                <label for="bolumSecim" class="form-label text-secondary small">Bölüm Seçiniz</label>
                                <select id="bolumSecim" name="department" class="form-select bg-light border-0 py-2" required>
                                    <option value="" selected disabled>Bölüm Seçin...</option>
                                    <option value="kardiyoloji">Kardiyoloji</option>
                                    <option value="noroloji">Nöroloji</option>
                                    <option value="gogus_hastaliklari">Göğüs Hastalıkları</option>
                                    <option value="dahiliye">İç Hastalıkları (Dahiliye)</option>
                                    <option value="pediatri">Pediatri (Çocuk Sağlığı)</option>
                                    <option value="ortopedi">Ortopedi ve Travmatoloji</option>
                                    <option value="goz_hastaliklari">Göz Hastalıkları</option>
                                    <option value="kbb">Kulak Burun Boğaz</option>
                                    <option value="cildiye">Cildiye (Dermatoloji)</option>
                                    <option value="kadin_hastaliklari">Kadın Hastalıkları ve Doğum</option>
                                    <option value="dis_sagligi">Ağız ve Diş Sağlığı</option>
                                    <option value="radyoloji">Radyoloji</option>
                                    <option value="psikiyatri">Psikiyatri</option>
                                    <option value="genel_cerrahi">Genel Cerrahi</option>
                                    <option value="genetik">Genetik ve Tüp Bebek</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="doktorSecim" class="form-label text-secondary small">Doktor Seçiniz</label>
                                <select id="doktorSecim" name="doktor_id" class="form-select bg-light border-0 py-2" required>
                                    <option value="" selected disabled>Önce Bölüm Seçiniz...</option>
                                </select>
                            </div>

                                 <div class="col-md-6">
                                <label class="form-label text-secondary small">Tarih</label>
                                <input type="date" class="form-control bg-light border-0 py-2" id="tarihSecim" name="randevu_tarihi" min="<?php echo date('Y-m-d'); ?>" onchange="saatleriKontrolEt()" required>
                            </div>
                            <div class="col-md-6">
                                <label for="saatSecim" class="form-label text-secondary small">Saat Seçiniz</label>
                                <select id="saatSecim" name="randevu_saati" class="form-select bg-light border-0 py-2" required>
                                    <option value="" selected disabled>Saat Seçin...</option>
                                    <option value="09:00">09:00</option> <option value="09:30">09:30</option>
                                    <option value="10:00">10:00</option> <option value="10:30">10:30</option>
                                    <option value="11:00">11:00</option> <option value="11:30">11:30</option>
                                    <option value="13:30">13:30</option> <option value="14:00">14:00</option>
                                    <option value="14:30">14:30</option> <option value="15:00">15:00</option>
                                    <option value="15:30">15:30</option> <option value="16:00">16:00</option>
                                </select>
                            </div>
                            
                            <div class="modal-footer mt-4 px-0 border-0 pb-0">
                                <button type="submit" class="btn btn-primary-custom w-100 py-3 fw-bold rounded-3">Randevu Oluştur</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="doctorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 p-md-5">
                <div class="row align-items-center">
                    <div class="col-md-5 text-center mb-4 mb-md-0" style="border-right: 1px solid #eee;">
                        <img src="" id="doctorModalImg" class="img-fluid rounded-4 shadow-sm mb-3" style="width: 250px; height: 320px; object-fit: cover; border: 5px solid #fff;">
                        <div class="d-flex justify-content-around mt-3">
                            <div class="text-center">
                                <h5 class="fw-bold text-teal mb-0" id="doctorOpCount" style="color: #00bfa5;">0</h5>
                                <small class="text-muted">Ameliyat</small>
                            </div>
                            <div class="text-center px-3">
                                <h5 class="fw-bold text-teal mb-0" id="doctorExp" style="color: #00bfa5;">0</h5>
                                <small class="text-muted">Deneyim</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-7 ps-md-4">
                        <span class="badge rounded-pill px-3 py-2 mb-2" id="doctorModalSpecialty" style="background: #e0f7f4; color: #00bfa5;">Branş</span>
                        <h2 class="fw-bold mb-3" id="doctorModalName" style="color: #0f172a;">Doktor Adı</h2>
                        <div class="mb-3">
                            <h6 class="fw-bold text-dark mb-1"><i class="fas fa-graduation-cap text-teal me-2" style="color: #00bfa5;"></i>Eğitim Geçmişi</h6>
                            <p class="text-muted small mb-0" id="doctorModalEdu">Mezuniyet bilgileri yükleniyor...</p>
                        </div>
                        <div class="mb-4">
                            <h6 class="fw-bold text-dark mb-1"><i class="fas fa-info-circle text-teal me-2" style="color: #00bfa5;"></i>Uzmanlık Bilgisi</h6>
                            <p class="text-muted small mb-0" id="doctorModalDescription"></p>
                        </div>
                        <div class="d-grid">
                            <button class="btn btn-primary-custom py-3 fw-bold rounded-3" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#appointmentModal">Hemen Randevu Al</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="teamModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header bg-primary-custom-light text-white rounded-top-4">
                <h5 class="modal-title fw-bold w-100 text-center" id="teamModalLabel" style="color: #ffffff !important; text-shadow: 2px 2px 6px rgba(0,0,0,0.8);">Nexus Sağlık Ekibi Hakkında</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Kapat"></button>
            </div>
            <div class="modal-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <img src="img/nexuslogo.png" alt="Nexus Logo" style="width: 80px; margin-bottom: 15px;">
                    <h3 class="fw-bold" style="color: #0f172a;">Geleceğin Sağlık Vizyonu</h3>
                </div>
                <p class="text-muted">Nexus Sağlık olarak, 200'den fazla uzman hekim ve 500'ü aşkın sağlık personelimizle sadece tedavi etmeyi değil, sağlığı korumayı hedefliyoruz. Multidisipliner yaklaşımımız sayesinde her hastamızın durumu ilgili tüm birimler tarafından ortaklaşa değerlendirilir.</p>
                <h6 class="fw-bold mt-4" style="color: #00bfa5;"><i class="fas fa-check-circle me-2"></i>Neden Biz?</h6>
                <ul class="text-muted mb-4">
                    <li>Alanında uzman, akademik kariyere sahip güçlü hekim kadrosu.</li>
                    <li>Yapay zeka destekli erken teşhis ve robotik cerrahi sistemleri.</li>
                    <li>7/24 kesintisiz hizmet veren donanımlı acil servis ve yoğun bakım üniteleri.</li>
                    <li>Uluslararası JCI kalite standartlarında hasta güvenliği.</li>
                </ul>
                <div class="alert" style="background-color: #e0f7f4; color: #008f7a; border: none;">
                    <strong>Vizyonumuz:</strong> Sadece bölgemizin değil, sağlık turizmi ile tüm dünyanın güvenle başvurduğu bir sağlık üssü olmak.
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="deptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
            <div class="modal-header text-white border-0" style="background-color: #00bfa5;">
                <h5 class="modal-title fw-bold" id="deptModalTitle">Bölüm Adı</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Kapat"></button>
            </div>
            <div class="modal-body p-0">
                <img src="" id="deptModalImg" class="img-fluid w-100" style="height: 300px; object-fit: cover;">
                <div class="p-4 p-md-5 bg-white">
                    <h4 class="fw-bold mb-3" style="color: #00bfa5;"><i class="fas fa-info-circle me-2"></i>Hakkında</h4>
                    <p class="text-muted" id="deptModalDesc" style="line-height: 1.8; font-size: 1.05rem;"></p>
                    <div class="mt-4 pt-4 border-top text-end">
                        <button id="btnDeptRandevu" class="btn btn-primary-custom py-2 px-4 fw-bold" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#appointmentModal">Bu Bölümden Randevu Al</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="aboutHospitalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered"> 
        <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
            <div class="modal-header text-white border-0" style="background-color: transparent;">
                <h5 class="modal-title fw-bold"><i class="fas fa-hospital-symbol me-2" style="color: #00bfa5;"></i>Nexus Sağlık Kurumu Hakkında</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Kapat"></button>
            </div>
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-5 d-none d-md-block">
                        <img src="img/hastane-bina.png" alt="Nexus Hastanesi" class="img-fluid h-100 w-100" style="object-fit: cover; min-height: 450px;">
                    </div>
                    <div class="col-md-7 p-4 p-lg-5 bg-white d-flex flex-column justify-content-center">
                        <h3 class="fw-bold mb-3" style="color: #00bfa5;">Sağlığınız İçin Geleceği İnşa Ediyoruz</h3>
                        <p class="text-muted" style="line-height: 1.8; font-size: 1.05rem;">Nexus Sağlık, bölgesinin en kapsamlı ve teknolojik donanıma sahip sağlık üssü olarak faaliyet göstermektedir. Kuruluşumuzdan bu yana temel felsefemiz; tıbbi etik değerlerden ödün vermeden, hasta haklarına saygılı ve uluslararası standartlarda ulaşılabilir bir sağlık hizmeti sunmaktır.</p>
                        <div class="row mt-4 g-4">
                            <div class="col-sm-6">
                                <h6 class="fw-bold text-dark"><i class="fas fa-bullseye me-2" style="color: #00bfa5;"></i>Misyonumuz</h6>
                                <p class="small text-muted mb-0">Toplumun yaşam kalitesini yükseltmek için koruyucu ve iyileştirici sağlık hizmetlerini eksiksiz sunmak.</p>
                            </div>
                            <div class="col-sm-6">
                                <h6 class="fw-bold text-dark"><i class="fas fa-eye me-2" style="color: #00bfa5;"></i>Vizyonumuz</h6>
                                <p class="small text-muted mb-0">Türkiye'de ve dünyada referans gösterilen, yenilikçi tıp teknolojilerine öncülük eden lider kurum olmak.</p>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between text-center mt-5 pt-4 border-top">
                            <div>
                                <h3 class="fw-bold text-dark mb-0">200+</h3>
                                <small class="text-muted fw-bold">Uzman Hekim</small>
                            </div>
                            <div>
                                <h3 class="fw-bold text-dark mb-0">500+</h3>
                                <small class="text-muted fw-bold">Sağlık Personeli</small>
                            </div>
                            <div>
                                <h3 class="fw-bold text-dark mb-0">15+</h3>
                                <small class="text-muted fw-bold">Tıbbi Birim</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm py-2">
    <div class="container">
        
        <div class="d-flex" style="flex: 1;">
            <a class="navbar-brand fw-bold d-flex align-items-center m-0" href="#" style="color: #00bfa5;">
                <img src="img/nexuslogo.png" alt="Nexus Sağlık Logo" class="navbar-logo me-2" style="height: 40px; width: auto;">
                Nexus Sağlık
            </a>
        </div>
        
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            
            <ul class="navbar-nav mx-auto justify-content-center align-items-center">
                <li class="nav-item"><a class="nav-link active fw-medium px-3" href="#hero">Ana Sayfa</a></li>
                <li class="nav-item"><a class="nav-link fw-medium px-3" href="#hakkimizda">Hakkımızda</a></li>
                <li class="nav-item"><a class="nav-link fw-medium px-3" href="#birimler">Tıbbi Birimler</a></li>
                <li class="nav-item"><a class="nav-link fw-medium px-3" href="saglik_turizmi.php">Sağlık Turizmi</a></li>
                <li class="nav-item"><a class="nav-link fw-medium px-3" href="#doktorlar">Doktorlarımız</a></li>
                <li class="nav-item"><a class="nav-link fw-medium px-3" href="#iletisim">İletişim</a></li>
            </ul>
            
            <div class="d-flex flex-column flex-lg-row align-items-center justify-content-end gap-3 mt-3 mt-lg-0" style="flex: 1;">
                
                <a class="fw-bold" href="doktor_giris.php" target="_blank" style="color: #0f172a; text-decoration: none; font-size: 0.95rem; white-space: nowrap; transition: 0.3s;" onmouseover="this.style.color='#00bfa5';" onmouseout="this.style.color='#0f172a';">
                    Personel Girişi
                </a>
                
           
                
                <a class="btn fw-bold d-flex align-items-center justify-content-center shadow-sm" href="#" data-bs-toggle="modal" data-bs-target="#sorgulaModal" style="background-color: #00bfa5; color: white; border: 2px solid #00bfa5; border-radius: 8px; height: 45px; padding: 0 25px; white-space: nowrap; font-size: 0.95rem; transition: 0.3s;" onmouseover="this.style.backgroundColor='#008e7a'; this.style.borderColor='#008e7a';" onmouseout="this.style.backgroundColor='#00bfa5'; this.style.borderColor='#00bfa5';">
                    <i class="fas fa-search me-2"></i> Randevu Sorgula
                </a>
                
            </div>
        </div>
    </div>
</nav>

    <section class="hero-section" id="hero">
        <div class="container text-center text-white">
            <h1>SAĞLIĞINIZ, <span>MERKEZİMİZDE</span></h1>
        </div>
    </section>

 <<section class="section" id="hakkimizda">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <div class="p-5 text-white department-card bg-primary-custom-light rounded-4">
                        <h4 class="text-white">Nexus Sağlık Ekibi</h4>
                        <p class="mt-3 text-white fw-medium" style="text-shadow: 1px 1px 4px rgba(0,0,0,0.8);">Yenilikçi yaklaşımımızla hizmetinizdeyiz. Büyüyen ailemize katılmak ister misiniz?</p>
                        
                        <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 mt-4">
                            
                            <a href="#" class="btn px-4 rounded-pill btn-detay-beyaz fw-bold" data-bs-toggle="modal" data-bs-target="#teamModal">
                                Ekibi İncele
                            </a>
                            
                            <a href="basvuru.php" target="_blank" class="btn px-4 rounded-pill shadow-sm fw-bold d-flex align-items-center justify-content-center" style="background-color: #00bfa5; color: white; border: 1px solid #00bfa5; transition: 0.3s;" onmouseover="this.style.backgroundColor='#008e7a'; this.style.borderColor='#008e7a';" onmouseout="this.style.backgroundColor='#00bfa5'; this.style.borderColor='#00bfa5';">
                                <i class="fas fa-briefcase me-2"></i> Kariyer (İşe Alım)
                            </a>
                            
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <h2 class="section-title text-start mb-4">Hakkımızda</h2>
                    <p class="lead fw-medium" style="color: #334155;">Nexus Sağlık olarak, en değerli varlığınız olan sağlığınız için çalışıyoruz.</p>
                    <p>Modern tıbbın imkanlarını uzman kadromuzla birleştiriyor ve hasta odaklı bir hizmet anlayışı sunuyoruz. Her zaman en iyi ve en güncel tedavi yöntemlerini sizlere ulaştırmakta sağlık misyonu edinerek...</p>
                    <p>Hastanemiz, son teknoloji cihazlarla donatılmış olup, uluslararası kalite standartlarında sağlık hizmeti sunmaktadır. Kuruluşumuzdan bu yana temel ilkelerimiz: <strong>Güven, Kalite ve İnsana Saygı</strong> olmuştur.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section bg-light-custom" id="birimler">
    <div class="container">
        <h2 class="section-title">Tıbbi Birimlerimiz</h2>
        <div class="row g-4">
            <div class="col-md-4 col-lg-4 col-sm-6">
                <div class="department-card h-100 d-flex flex-column">
                    <div class="icon"><i class="fas fa-heartbeat"></i></div>
                    <h5>Kardiyoloji</h5>
                    <p class="text-muted small flex-grow-1 mb-4">Kalp ve damar hastalıklarının tanı ve tedavisinde uzman ekibimiz.</p>
                    <button class="btn btn-outline-teal w-100 mt-auto" data-bs-toggle="modal" data-bs-target="#deptModal" data-dept-id="kardiyoloji">Detaylı Bilgi</button>
                </div>
            </div>
            <div class="col-md-4 col-lg-4 col-sm-6">
                <div class="department-card h-100 d-flex flex-column">
                    <div class="icon"><i class="fas fa-brain"></i></div>
                    <h5>Nöroloji</h5>
                    <p class="text-muted small flex-grow-1 mb-4">Beyin, sinir sistemi ve kas hastalıkları üzerine uzmanlaşmış kadro.</p>
                    <button class="btn btn-outline-teal w-100 mt-auto" data-bs-toggle="modal" data-bs-target="#deptModal" data-dept-id="noroloji">Detaylı Bilgi</button>
                </div>
            </div>
            <div class="col-md-4 col-lg-4 col-sm-6">
                <div class="department-card h-100 d-flex flex-column">
                    <div class="icon"><i class="fas fa-lungs"></i></div>
                    <h5>Göğüs Hastalıkları</h5>
                    <p class="text-muted small flex-grow-1 mb-4">Solunum yolu ve akciğer hastalıklarında kesin çözümler sunuyoruz.</p>
                    <button class="btn btn-outline-teal w-100 mt-auto" data-bs-toggle="modal" data-bs-target="#deptModal" data-dept-id="gogus_hastaliklari">Detaylı Bilgi</button>
                </div>
            </div>
            <div class="col-md-4 col-lg-4 col-sm-6">
                <div class="department-card h-100 d-flex flex-column">
                    <div class="icon"><i class="fas fa-user-md"></i></div>
                    <h5>İç Hastalıkları (Dahiliye)</h5>
                    <p class="text-muted small flex-grow-1 mb-4">Genel sağlık kontrolü, diyabet, tiroid ve böbrek hastalıkları tanı ve takibi.</p>
                    <button class="btn btn-outline-teal w-100 mt-auto" data-bs-toggle="modal" data-bs-target="#deptModal" data-dept-id="dahiliye">Detaylı Bilgi</button>
                </div>
            </div>
            <div class="col-md-4 col-lg-4 col-sm-6">
                <div class="department-card h-100 d-flex flex-column">
                    <div class="icon"><i class="fas fa-baby"></i></div>
                    <h5>Kadın Hastalıkları</h5>
                    <p class="text-muted small flex-grow-1 mb-4">Gebelik takibi, doğum, tüp bebek ve kadın üreme sağlığı hizmetleri.</p>
                    <button class="btn btn-outline-teal w-100 mt-auto" data-bs-toggle="modal" data-bs-target="#deptModal" data-dept-id="kadin_hastaliklari">Detaylı Bilgi</button>
                </div>
            </div>
            <div class="col-md-4 col-lg-4 col-sm-6">
                <div class="department-card h-100 d-flex flex-column">
                    <div class="icon"><i class="fas fa-eye"></i></div>
                    <h5>Göz Hastalıkları</h5>
                    <p class="text-muted small flex-grow-1 mb-4">Katarakt, glokom ve tüm göz bozukluklarının en güncel yöntemlerle tedavisi.</p>
                    <button class="btn btn-outline-teal w-100 mt-auto" data-bs-toggle="modal" data-bs-target="#deptModal" data-dept-id="goz_hastaliklari">Detaylı Bilgi</button>
                </div>
            </div>
            <div class="col-md-4 col-lg-4 col-sm-6">
                <div class="department-card h-100 d-flex flex-column">
                    <div class="icon"><i class="fas fa-bone"></i></div>
                    <h5>Ortopedi</h5>
                    <p class="text-muted small flex-grow-1 mb-4">Kemik, kas ve eklem yaralanmaları ile iskelet sistemi sorunları.</p>
                    <button class="btn btn-outline-teal w-100 mt-auto" data-bs-toggle="modal" data-bs-target="#deptModal" data-dept-id="ortopedi">Detaylı Bilgi</button>
                </div>
            </div>
            <div class="col-md-4 col-lg-4 col-sm-6">
                <div class="department-card h-100 d-flex flex-column">
                    <div class="icon"><i class="fas fa-deaf"></i></div>
                    <h5>Kulak Burun Boğaz</h5>
                    <p class="text-muted small flex-grow-1 mb-4">İşitme kayıpları, sinüzit, burun estetiği ve ses teli rahatsızlıkları.</p>
                    <button class="btn btn-outline-teal w-100 mt-auto" data-bs-toggle="modal" data-bs-target="#deptModal" data-dept-id="kbb">Detaylı Bilgi</button>
                </div>
            </div>
            <div class="col-md-4 col-lg-4 col-sm-6">
                <div class="department-card h-100 d-flex flex-column">
                    <div class="icon"><i class="fas fa-allergies"></i></div>
                    <h5>Cildiye (Dermatoloji)</h5>
                    <p class="text-muted small flex-grow-1 mb-4">Deri, saç ve tırnak hastalıklarının modern tanı ve tedavisi.</p>
                    <button class="btn btn-outline-teal w-100 mt-auto" data-bs-toggle="modal" data-bs-target="#deptModal" data-dept-id="cildiye">Detaylı Bilgi</button>
                </div>
            </div>
        </div>
    </div>
    </section>

<section class="py-5 bg-light" id="saglik-dergisi">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold" style="color: #0f172a;">Sağlık <span style="color: #00bfa5;">Dergisi</span> </h2>
                <p class="text-muted">Geleceğin tıp teknolojilerini keşfedin.</p>
            </div>
            <a href="makale_detay.php?id=1" class="btn btn-outline-teal rounded-pill px-4 fw-bold" style="border: 2px solid #00bfa5; color: #00bfa5; background: transparent;">Tümünü Gör</a>
        </div>

        <div class="magazine-wrapper position-relative">
            <div class="magazine-container d-flex" id="magazineSlider" style="overflow-x: auto; scroll-behavior: smooth; gap: 20px; scrollbar-width: none; -ms-overflow-style: none; padding: 20px 5px;">
                
                <div class="magazine-item" style="flex: 0 0 350px; min-width: 350px;">
                    <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden bg-white text-start">
                        <img src="https://images.unsplash.com/photo-1530210124550-912dc1381cb8?auto=format&fit=crop&w=500" class="card-img-top" style="height: 200px; object-fit: cover;">
                        <div class="card-body p-4 text-start">
                            <span class="badge rounded-pill px-3 py-2 mb-3" style="background: #fef3c7; color: #d97706;">Nano 🔬</span>
                            <h5 class="fw-bold">Mikro Robotlar</h5>
                            <p class="small text-muted">Damarlarda gezen akıllı tedavi kapsülleri.</p>
                            <a href="makale_detay.php?id=4" class="btn btn-link p-0 fw-bold text-decoration-none mt-2" style="color: #00bfa5;">Devamını Oku →</a>
                        </div>
                    </div>
                </div>

                <div class="magazine-item" style="flex: 0 0 350px; min-width: 350px;">
                    <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden bg-white text-start">
                        <img src="https://images.unsplash.com/photo-1581056771107-24ca5f033842?auto=format&fit=crop&w=500" class="card-img-top" style="height: 200px; object-fit: cover;">
                        <div class="card-body p-4 text-start">
                            <span class="badge rounded-pill px-3 py-2 mb-3" style="background: #f3f4f6; color: #4b5563;">VR 🥽</span>
                            <h5 class="fw-bold">Sanal Ameliyathane</h5>
                            <p class="small text-muted">VR gözlüklerle cerrahi eğitim dönemi.</p>
                            <a href="makale_detay.php?id=6" class="btn btn-link p-0 fw-bold text-decoration-none mt-2" style="color: #00bfa5;">Devamını Oku →</a>
                        </div>
                    </div>
                </div>

                <div class="magazine-item" style="flex: 0 0 350px; min-width: 350px;">
                    <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden bg-white text-start">
                        <img src="https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=500" class="card-img-top" style="height: 200px; object-fit: cover;">
                        <div class="card-body p-4 text-start">
                            <span class="badge rounded-pill px-3 py-2 mb-3" style="background: #fbcfe8; color: #db2777;">Biyo 🖨️</span>
                            <h5 class="fw-bold">3D Organ Baskısı</h5>
                            <p class="small text-muted">Laboratuvar ortamında üretilen canlı dokular.</p>
                            <a href="makale_detay.php?id=7" class="btn btn-link p-0 fw-bold text-decoration-none mt-2" style="color: #00bfa5;">Devamını Oku →</a>
                        </div>
                    </div>
                </div>

                <div class="magazine-item" style="flex: 0 0 350px; min-width: 350px;">
                    <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden bg-white text-start">
                        <img src="https://images.unsplash.com/photo-1677442136019-21780ecad995?w=500" class="card-img-top" style="height: 200px; object-fit: cover;">
                        <div class="card-body p-4 text-start">
                            <span class="badge rounded-pill px-3 py-2 mb-3" style="background: #e0f7f4; color: #00bfa5;">Yapay Zeka 🤖</span>
                            <h5 class="fw-bold">AI Teşhis Süreçleri</h5>
                            <p class="small text-muted">Yapay zeka hastalıkları erkenden teşhis ediyor.</p>
                            <a href="makale_detay.php?id=1" class="btn btn-link p-0 fw-bold text-decoration-none mt-2" style="color: #00bfa5;">Devamını Oku →</a>
                        </div>
                    </div>
                </div>

                <div class="magazine-item" style="flex: 0 0 350px; min-width: 350px;">
                    <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden bg-white text-start">
                        <img src="https://images.unsplash.com/photo-1551076805-e1869033e561?w=500" class="card-img-top" style="height: 200px; object-fit: cover;">
                        <div class="card-body p-4 text-start">
                            <span class="badge rounded-pill px-3 py-2 mb-3" style="background: #fee2e2; color: #dc2626;">Cerrahi 🦾</span>
                            <h5 class="fw-bold">Robotik Ameliyatlar</h5>
                            <p class="small text-muted">Robotik kollarla hatasız operasyonlar.</p>
                            <a href="makale_detay.php?id=2" class="btn btn-link p-0 fw-bold text-decoration-none mt-2" style="color: #00bfa5;">Devamını Oku →</a>
                        </div>
                    </div>
                </div>

<div class="magazine-item" style="flex: 0 0 350px; min-width: 350px;">
    <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden bg-white text-start">
        <img src="https://images.unsplash.com/photo-1510017803434-a899398421b3?auto=format&fit=crop&w=500" class="card-img-top" style="height: 200px; object-fit: cover;">
        <div class="card-body p-4 text-start">
            <span class="badge rounded-pill px-3 py-2 mb-3" style="background: #e0e7ff; color: #4338ca;">Takip ⌚</span>
            <h5 class="fw-bold">Giyilebilir Teknoloji</h5>
            <p class="small text-muted">Akıllı saatler artık birer sağlık asistanı gibi çalışarak sağlığınızı takip ediyor.</p>
            <a href="makale_detay.php?id=3" class="btn btn-link p-0 fw-bold text-decoration-none mt-2" style="color: #00bfa5;">Devamını Oku →</a>
        </div>
    </div>
</div>

<div class="magazine-item" style="flex: 0 0 350px; min-width: 350px;">
    <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden bg-white text-start">
        <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=500" class="card-img-top" style="height: 200px; object-fit: cover;">
        <div class="card-body p-4 text-start">
            <span class="badge rounded-pill px-3 py-2 mb-3" style="background: #cffafe; color: #0891b2;">Dijital 🌐</span>
            <h5 class="fw-bold">Tele-Tıp Dönemi</h5>
            <p class="small text-muted">Doktorunuzla evden görüntülü görüşerek muayene olma konforunu keşfedin.</p>
            <a href="makale_detay.php?id=8" class="btn btn-link p-0 fw-bold text-decoration-none mt-2" style="color: #00bfa5;">Devamını Oku →</a>
        </div>
    </div>
</div>

            </div> <div class="slider-controls mt-4 d-flex justify-content-center gap-3">
                <button type="button" class="elit-nav-btn" onclick="scrollSlider('magazineSlider', -1)">
                    <i class="fas fa-arrow-left"></i>
                </button>
                <button type="button" class="elit-nav-btn" onclick="scrollSlider('magazineSlider', 1)">
                    <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>
</section>

<style>
    .magazine-container::-webkit-scrollbar { display: none; }
    
    .elit-nav-btn {
        width: 50px;
        height: 50px;
        border-radius: 50%; /* Tam yuvarlak */
        border: 2px solid #e0f7f4;
        background: #ffffff;
        color: #00bfa5;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .elit-nav-btn:hover {
        background: #00bfa5;
        color: #ffffff;
        border-color: #00bfa5;
        transform: scale(1.1);
    }
    
    /* Kartların mobilde küçülmemesi için zırh */
    .magazine-item {
        scroll-snap-align: start;
    }
</style>

<script>
function scrollSlider(sliderId, direction) {
    const slider = document.getElementById(sliderId);
    if (slider) {
        // Her tıklamada 370px (350 kart + 20 gap) kaydır
        slider.scrollBy({ left: direction * 370, behavior: 'smooth' });
    }
}
</script>

    <section class="section" id="doktorlar">
        <div class="container">     
            <h2 class="section-title">Uzman Doktorlarımız</h2>
            <div class="d-flex" id="doctorSlider" style="overflow-x: auto; scroll-behavior: smooth; gap: 20px; scrollbar-width: none; -ms-overflow-style: none; padding: 20px 5px;">
                <div class="doctor-col">
                    <div class="doctor-card text-center rounded-4 overflow-hidden shadow-sm" data-bs-toggle="modal" data-bs-target="#doctorModal" data-doctor-name="Dr. Elif Yılmaz" data-doctor-specialty="Kardiyoloji Uzmanı" data-doctor-description="Kalp yetmezliği ve anjiyografi konularında deneyimli kardiyoloji uzmanı." data-doctor-img="img/elif.png" data-doctor-edu="Hacettepe Tıp Fakültesi" data-doctor-op="850+" data-doctor-exp="12 Yıl">
                        <div class="p-5 text-white" style="background-color: #0f172a; background-image: url('img/elif.png'); background-size: cover; background-position: center top; height: 350px;"></div>
                        <div class="card-body bg-white">
                            <h6 class="specialty fw-bold mt-2 mb-0">Dr. Elif Yılmaz</h6>
                            <p class="text-muted small">Kardiyoloji</p>
                        </div>
                    </div>
                </div>
                <div class="doctor-col">
                    <div class="doctor-card text-center rounded-4 overflow-hidden shadow-sm" data-bs-toggle="modal" data-bs-target="#doctorModal" data-doctor-name="Dr. Ahmet Kaya" data-doctor-specialty="Nöroloji Uzmanı" data-doctor-description="Alzheimer, MS ve epilepsi teşhisinde öncü araştırmalara sahip." data-doctor-img="img/ahmet.png" data-doctor-edu="Gazi Tıp Fakültesi" data-doctor-op="120+" data-doctor-exp="15 Yıl">
                        <div class="p-5 text-white" style="background-color: #0f172a; background-image: url('img/ahmet.png'); background-size: cover; background-position: center top; height: 350px;"></div>
                        <div class="card-body bg-white">
                            <h6 class="specialty fw-bold mt-2 mb-0">Dr. Ahmet Kaya</h6>
                            <p class="text-muted small">Nöroloji</p>
                        </div>
                    </div>
                </div>
                <div class="doctor-col">
                    <div class="doctor-card text-center rounded-4 overflow-hidden shadow-sm" data-bs-toggle="modal" data-bs-target="#doctorModal" data-doctor-name="Dr. Zeynep Öztürk" data-doctor-specialty="Göğüs Hastalıkları Uzmanı" data-doctor-description="KOAH ve Astım takibi konusunda uzmanlaşmış hekim." data-doctor-img="img/zeynep.png" data-doctor-edu="Ege Tıp Fakültesi" data-doctor-op="300+" data-doctor-exp="8 Yıl">
                        <div class="p-5 text-white" style="background-color: #0f172a; background-image: url('img/zeynep.png'); background-size: cover; background-position: center top; height: 350px;"></div>
                        <div class="card-body bg-white">
                            <h6 class="specialty fw-bold mt-2 mb-0">Dr. Zeynep Öztürk</h6>
                            <p class="text-muted small">Göğüs Hastalıkları</p>
                        </div>
                    </div>
                </div>
                <div class="doctor-col">
                    <div class="doctor-card text-center rounded-4 overflow-hidden shadow-sm" data-bs-toggle="modal" data-bs-target="#doctorModal" data-doctor-name="Dr. Can Demir" data-doctor-specialty="Dahiliye Uzmanı" data-doctor-description="Diyabet, tiroid ve kronik hastalıklar yönetimi." data-doctor-img="img/can.png" data-doctor-edu="Ankara Tıp Fakültesi" data-doctor-op="50+" data-doctor-exp="10 Yıl">
                        <div class="p-5 text-white" style="background-color: #0f172a; background-image: url('img/can.png'); background-size: cover; background-position: center top; height: 350px;"></div>
                        <div class="card-body bg-white">
                            <h6 class="specialty fw-bold mt-2 mb-0">Dr. Can Demir</h6>
                            <p class="text-muted small">Dahiliye (İç Hastalıkları)</p>
                        </div>
                    </div>
                </div>
                <div class="doctor-col">
                    <div class="doctor-card text-center rounded-4 overflow-hidden shadow-sm" data-bs-toggle="modal" data-bs-target="#doctorModal" data-doctor-name="Dr. Mehmet Şahin" data-doctor-specialty="Ortopedi ve Travmatoloji" data-doctor-description="Spor yaralanmaları, diz ve kalça protez ameliyatları uzmanı." data-doctor-img="img/mehmet.png" data-doctor-edu="Cerrahpaşa Tıp Fakültesi" data-doctor-op="1200+" data-doctor-exp="18 Yıl">
                        <div class="p-5 text-white" style="background-color: #0f172a; background-image: url('img/mehmet.png'); background-size: cover; background-position: center top; height: 350px;"></div>
                        <div class="card-body bg-white">
                            <h6 class="specialty fw-bold mt-2 mb-0">Dr. Mehmet Şahin</h6>
                            <p class="text-muted small">Ortopedi</p>
                        </div>
                    </div>
                </div>
                <div class="doctor-col">
                    <div class="doctor-card text-center rounded-4 overflow-hidden shadow-sm" data-bs-toggle="modal" data-bs-target="#doctorModal" data-doctor-name="Dr. Ayşe Yılmaz" data-doctor-specialty="Çocuk Sağlığı ve Hastalıkları" data-doctor-description="Bebek gelişimi ve çocukluk çağı hastalıklarında şefkatli yaklaşım." data-doctor-img="img/ayse.png" data-doctor-edu="Marmara Tıp Fakültesi" data-doctor-op="0" data-doctor-exp="7 Yıl">
                        <div class="p-5 text-white" style="background-color: #0f172a; background-image: url('img/ayse.png'); background-size: cover; background-position: center top; height: 350px;"></div>
                        <div class="card-body bg-white">
                            <h6 class="specialty fw-bold mt-2 mb-0">Dr. Ayşe Yılmaz</h6>
                            <p class="text-muted small">Pediatri</p>
                        </div>
                    </div>
                </div>
                <div class="doctor-col">
                    <div class="doctor-card text-center rounded-4 overflow-hidden shadow-sm" data-bs-toggle="modal" data-bs-target="#doctorModal" data-doctor-name="Dr. Burak Akın" data-doctor-specialty="Göz Hastalıkları Uzmanı" data-doctor-description="Lazer göz çizdirme (Lasik) ve katarakt cerrahisi." data-doctor-img="img/burak.png" data-doctor-edu="Dokuz Eylül Tıp Fakültesi" data-doctor-op="2000+" data-doctor-exp="14 Yıl">
                        <div class="p-5 text-white" style="background-color: #0f172a; background-image: url('img/burak.png'); background-size: cover; background-position: center top; height: 350px;"></div>
                        <div class="card-body bg-white">
                            <h6 class="specialty fw-bold mt-2 mb-0">Dr. Burak Akın</h6>
                            <p class="text-muted small">Göz Hastalıkları</p>
                        </div>
                    </div>
                </div>
                <div class="doctor-col">
                    <div class="doctor-card text-center rounded-4 overflow-hidden shadow-sm" data-bs-toggle="modal" data-bs-target="#doctorModal" data-doctor-name="Dr. Selin Demirci" data-doctor-specialty="Kulak Burun Boğaz Uzmanı" data-doctor-description="Estetik burun cerrahisi (Rinoplasti) ve sinüzit operasyonları." data-doctor-img="img/selin.png" data-doctor-edu="Akdeniz Tıp Fakültesi" data-doctor-op="900+" data-doctor-exp="9 Yıl">
                        <div class="p-5 text-white" style="background-color: #0f172a; background-image: url('img/selin.png'); background-size: cover; background-position: center top; height: 350px;"></div>
                        <div class="card-body bg-white">
                            <h6 class="specialty fw-bold mt-2 mb-0">Dr. Selin Demirci</h6>
                            <p class="text-muted small">KBB</p>
                        </div>
                    </div>
                </div>
                <div class="doctor-col">
                    <div class="doctor-card text-center rounded-4 overflow-hidden shadow-sm" data-bs-toggle="modal" data-bs-target="#doctorModal" data-doctor-name="Dr. Aslı Çelik" data-doctor-specialty="Kadın Hastalıkları ve Doğum" data-doctor-description="Gebelik takibi, riskli gebelikler ve kadın sağlığı uzmanı." data-doctor-img="img/asli.png" data-doctor-edu="İstanbul Tıp Fakültesi" data-doctor-op="600+" data-doctor-exp="11 Yıl">
                        <div class="p-5 text-white" style="background-color: #0f172a; background-image: url('img/asli.png'); background-size: cover; background-position: center top; height: 350px;"></div>
                        <div class="card-body bg-white">
                            <h6 class="specialty fw-bold mt-2 mb-0">Dr. Aslı Çelik</h6>
                            <p class="text-muted small">Kadın Doğum</p>
                        </div>
                    </div>
                </div>
                <div class="doctor-col">
                    <div class="doctor-card text-center rounded-4 overflow-hidden shadow-sm" data-bs-toggle="modal" data-bs-target="#doctorModal" data-doctor-name="Dt. Kemal Yücel" data-doctor-specialty="Ağız ve Diş Sağlığı" data-doctor-description="İmplant, gülüş tasarımı ve çene cerrahisi alanlarında uzman." data-doctor-img="img/kemal.png" data-doctor-edu="Marmara Diş Hekimliği" data-doctor-op="3500+" data-doctor-exp="16 Yıl">
                        <div class="p-5 text-white" style="background-color: #0f172a; background-image: url('img/kemal.png'); background-size: cover; background-position: center top; height: 350px;"></div>
                        <div class="card-body bg-white">
                            <h6 class="specialty fw-bold mt-2 mb-0">Dt. Kemal Yücel</h6>
                            <p class="text-muted small">Diş Hekimi</p>
                        </div>
                    </div>
                </div>
                <div class="doctor-col">
                    <div class="doctor-card text-center rounded-4 overflow-hidden shadow-sm" data-bs-toggle="modal" data-bs-target="#doctorModal" data-doctor-name="Dt. Merve Taş" data-doctor-specialty="Pedodonti (Çocuk Diş Hekimliği)" data-doctor-description="Çocuklarda diş gelişimi, çürük tedavisi ve koruyucu hekimlik." data-doctor-img="img/merve.png" data-doctor-edu="Ankara Diş Hekimliği" data-doctor-op="1200+" data-doctor-exp="6 Yıl">
                        <div class="p-5 text-white" style="background-color: #0f172a; background-image: url('img/merve.png'); background-size: cover; background-position: center top; height: 350px;"></div>
                        <div class="card-body bg-white">
                            <h6 class="specialty fw-bold mt-2 mb-0">Dt. Merve Taş</h6>
                            <p class="text-muted small">Çocuk Diş Hekimi</p>
                        </div>
                    </div>
                </div>
                <div class="doctor-col">
                    <div class="doctor-card text-center rounded-4 overflow-hidden shadow-sm" data-bs-toggle="modal" data-bs-target="#doctorModal" data-doctor-name="Dr. Hakan Fidan" data-doctor-specialty="Radyoloji Uzmanı" data-doctor-description="Girişimsel radyoloji, detaylı ultrason ve MR raporlama." data-doctor-img="img/hakan.png" data-doctor-edu="GATA Tıp Fakültesi" data-doctor-op="0" data-doctor-exp="20 Yıl">
                        <div class="p-5 text-white" style="background-color: #0f172a; background-image: url('img/hakan.png'); background-size: cover; background-position: center top; height: 350px;"></div>
                        <div class="card-body bg-white">
                            <h6 class="specialty fw-bold mt-2 mb-0">Dr. Hakan Fidan</h6>
                            <p class="text-muted small">Radyoloji</p>
                        </div>
                    </div>
                </div>
                <div class="doctor-col">
                    <div class="doctor-card text-center rounded-4 overflow-hidden shadow-sm" data-bs-toggle="modal" data-bs-target="#doctorModal" data-doctor-name="Dr. Pelin Su" data-doctor-specialty="Psikiyatri Uzmanı" data-doctor-description="Anksiyete bozuklukları, depresyon ve EMDR terapisi." data-doctor-img="img/pelin.png" data-doctor-edu="Çukurova Tıp Fakültesi" data-doctor-op="0" data-doctor-exp="9 Yıl">
                        <div class="p-5 text-white" style="background-color: #0f172a; background-image: url('img/pelin.png'); background-size: cover; background-position: center top; height: 350px;"></div>
                        <div class="card-body bg-white">
                            <h6 class="specialty fw-bold mt-2 mb-0">Dr. Pelin Su</h6>
                            <p class="text-muted small">Psikiyatri</p>
                        </div>
                    </div>
                </div>
                <div class="doctor-col">
                    <div class="doctor-card text-center rounded-4 overflow-hidden shadow-sm" data-bs-toggle="modal" data-bs-target="#doctorModal" data-doctor-name="Dr. Tarık Akan" data-doctor-specialty="Genel Cerrahi Uzmanı" data-doctor-description="Kapalı (Laparoskopik) ameliyatlar ve obezite cerrahisi." data-doctor-img="img/tarik.png" data-doctor-edu="Ege Tıp Fakültesi" data-doctor-op="2100+" data-doctor-exp="22 Yıl">
                        <div class="p-5 text-white" style="background-color: #0f172a; background-image: url('img/tarik.png'); background-size: cover; background-position: center top; height: 350px;"></div>
                        <div class="card-body bg-white">
                            <h6 class="specialty fw-bold mt-2 mb-0">Dr. Tarık Akan</h6>
                            <p class="text-muted small">Genel Cerrahi</p>
                        </div>
                    </div>
                </div>
<div class="doctor-col">
                <div class="doctor-card text-center rounded-4 overflow-hidden shadow-sm" data-bs-toggle="modal" data-bs-target="#doctorModal" data-doctor-name="Dr. Cansu Dere" data-doctor-specialty="Genetik ve Tüp Bebek Uzmanı" data-doctor-description="Kişiye özel IVF tedavisi ve embriyo genetik ayıklama (PGT)." data-doctor-img="img/cansu.png" data-doctor-edu="Koç Tıp Fakültesi" data-doctor-op="400+" data-doctor-exp="13 Yıl">
                    
                    <div class="p-5 text-white" style="background-color: #0f172a; background-image: url('img/cansu.png'); background-size: cover; background-position: center top; height: 350px;"></div>
                    
                    <div class="card-body bg-white p-3">
                        <h5 class="fw-bold mb-1" style="color: #0f172a;">Dr. Cansu Dere</h5>
                        <p class="small fw-bold mb-0" style="color: #00bfa5;">Genetik ve Tüp Bebek Uzmanı</p>
                    </div>

                </div>
            </div>

        </div> <div class="slider-controls mt-4 d-flex justify-content-center gap-3 w-100">
            <button type="button" class="elit-nav-btn" onclick="scrollSlider('doctorSlider', -1)">
                <i class="fas fa-arrow-left"></i>
            </button>
            <button type="button" class="elit-nav-btn" onclick="scrollSlider('doctorSlider', 1)">
                <i class="fas fa-arrow-right"></i>
            </button>
        </div>

    </div>
</section>

    <section class="section py-5" id="neden-biz">
        <div class="container mt-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="d-flex justify-content-between align-items-end mb-4">
                        <h2 class="fw-bold mb-0" style="color: var(--primary-color);">Neden Bizi Seçmelisiniz?</h2>
                        <a href="#" class="text-muted text-decoration-none border-bottom border-secondary pb-1 small fw-bold" data-bs-toggle="modal" data-bs-target="#aboutHospitalModal">Daha fazla bilgi <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                    <p class="text-muted mb-3" style="font-size: 1.05rem;">Nexus Sağlık, modern teknolojik altyapısı ve alanında uzman hekim kadrosuyla hizmet vermeye başlayan yeni nesil bir sağlık kuruluşudur. Sağlığınızı ön planda tutarak, hasta odaklı yaklaşımımızla yanınızdayız.</p>
                    <p class="text-muted mb-5" style="font-size: 1.05rem;"><strong style="color: var(--primary-color);">Nexus Sağlık</strong> olarak, hasta odaklı hizmet anlayışımız ve modern tıbbi yaklaşımımız ile sağlığınıza değer katıyoruz. Alanında uzman hekimlerimiz ve deneyimli sağlık personelimizle, etik değerleri ve hasta memnuniyetini ön planda tutarak güvenilir ve kaliteli sağlık hizmeti sunmayı amaçlıyoruz.</p>
                    <div class="row g-4 mt-2">
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px; background-color: #e0f7f4; color: var(--primary-color);">
                                    <i class="fas fa-user-md fs-5"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="fw-bold mb-1 text-dark">Uzman Hekimler</h6>
                                    <p class="text-muted small mb-0">Alanında deneyimli uzman kadro</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px; background-color: #e0f7f4; color: var(--primary-color);">
                                    <i class="fas fa-award fs-5"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="fw-bold mb-1 text-dark">Kaliteli Hizmet</h6>
                                    <p class="text-muted small mb-0">Uluslararası standartlarda hizmet</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px; background-color: #e0f7f4; color: var(--primary-color);">
                                    <i class="fas fa-heartbeat fs-5"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="fw-bold mb-1 text-dark">Hasta Odaklı</h6>
                                    <p class="text-muted small mb-0">Kişiselleştirilmiş tedavi yaklaşımı</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px; background-color: #e0f7f4; color: var(--primary-color);">
                                    <i class="fas fa-clock fs-5"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="fw-bold mb-1 text-dark">7/24 Hizmet</h6>
                                    <p class="text-muted small mb-0">Kesintisiz sağlık hizmeti</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="position-relative rounded-4 overflow-hidden shadow-lg h-100" style="min-height: 550px;">
                        <img src="img/hastane-bina.png" alt="Nexus Hastanesi Binası" class="position-absolute w-100 h-100" style="object-fit: cover; top: 0; left: 0;">
                        <div class="position-absolute w-100 h-100" style="background: linear-gradient(to bottom, transparent, rgba(0, 0, 0, 0.4)); top: 0; left: 0;"></div>
                        <div class="position-absolute bottom-0 start-0 w-100 p-4 d-flex align-items-center" style="background-color: var(--primary-color);">
                            <div class="bg-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 me-3 shadow-sm" style="width: 50px; height: 50px; color: var(--primary-color);">
                                <i class="fas fa-ribbon fs-4"></i>
                            </div>
                            <div class="text-white">
                                <h5 class="fw-bold mb-1">Hasta Memnuniyeti</h5>
                                <p class="mb-0 small" style="opacity: 0.85;">Sağlık sektöründe güvenilir hizmet</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<div class="modal fade" id="sorgulaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header text-white rounded-top-4 border-0" style="background-color: #0f172a;">
                <h5 class="modal-title fw-bold"><i class="fas fa-calendar-check me-2" style="color:#00bfa5;"></i>Randevu Sorgulama</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Kapat"></button>
            </div>
            <div class="modal-body p-4 p-md-5 text-center">
                <p class="text-muted mb-4">Aktif randevularınızı görüntülemek ve iptal etmek için T.C. Kimlik numaranızı giriniz.</p>
                <form action="randevu_sorgula.php" method="POST">
                    <input type="text" class="form-control form-control-lg bg-light border-0 mb-4 text-center fw-bold" name="sorgu_tc" placeholder="T.C. Kimlik Numaranız" required maxlength="11">
                    <button type="submit" class="btn w-100 py-3 fw-bold rounded-3 text-white" style="background-color: #00bfa5;">Randevularımı Bul</button>
                </form>
            </div>
        </div>
    </div>
</div>


    <footer class="footer bg-dark text-white pt-5 pb-3" id="iletisim">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3">Nexus Sağlık</h5>
                    <p class="text-white-50 small">Sağlıkta kaliteden ödün vermeden, modern teknoloji ve uzman kadromuzla yanınızdayız.</p>
                </div>
                <div class="col-md-2 mb-4">
                    <h5 class="fw-bold mb-3">Hızlı Linkler</h5>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="#hero" class="text-white-50 text-decoration-none">Ana Sayfa</a></li>
                        <li class="mb-2"><a href="#hakkimizda" class="text-white-50 text-decoration-none">Hakkımızda</a></li>
                        <li class="mb-2"><a href="#birimler" class="text-white-50 text-decoration-none">Birimler</a></li>
                        <li class="mb-2"><a href="#doktorlar" class="text-white-50 text-decoration-none">Doktorlar</a></li>
                        <li class="mb-2"><a href="basvuru.php" class="text-warning fw-bold text-decoration-none" target="_blank"><i class="fas fa-star me-1"></i> Kariyer (İşe Alım)</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5 class="fw-bold mb-3">İletişim</h5>
                    <ul class="list-unstyled small text-white-50">
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2 text-teal"></i> Konum Cad. No:123, Mersin</li>
                        <li class="mb-2"><i class="fas fa-phone me-2 text-teal"></i> (555) 123 45 67</li>
                        <li class="mb-2"><i class="fas fa-envelope me-2 text-teal"></i> info@nexussaglik.com</li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5 class="fw-bold mb-3">Sosyal Medya</h5>
                    <div class="social-icons d-flex gap-3">
                        <a href="https://www.facebook.com" target="_blank" class="text-white-50 fs-5"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://x.com/?lang=tr" target="_blank" class="text-white-50 fs-5"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.instagram.com/erdemtrk7/" target="_blank" class="text-white-50 fs-5"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.linkedin.com/in/ömür-türk-879a9a331/?skipRedirect=true" target="_blank" class="text-white-50 fs-5"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="row mt-5 mb-2">
                <div class="col-12">
                    <h5 class="fw-bold mb-3 text-white">Haritada Biz</h5>
                    <div class="rounded-4 overflow-hidden shadow-sm" style="height: 300px;">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d102029.07689912061!2d34.5501865910398!3d36.79250431350868!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1527f4a4c0be6e9f%3A0x4eb421d017b2049!2sMersin!5e0!3m2!1str!2str!4v1712217600000!5m2!1str!2str" 
                            width="100%" 
                            height="100%" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
            </div>
            
            
            
            <hr class="mt-4 border-secondary">
            <div class="text-center pt-3 small text-white-50">
                <p class="mb-0">© 2026 Nexus Sağlık. Tüm hakları saklıdır.</p>
            </div>
        </div>
    </footer>

<a href="#" class="floating-appointment-btn" data-bs-toggle="modal" data-bs-target="#appointmentModal">
    <span class="blinking-dot"></span>
    <i class="far fa-calendar-alt"></i> Hemen Randevu Alın <i class="fas fa-arrow-right ms-1"></i>
</a>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js?v=6"></script>

<script>
// --- 1. OTOMATİK RANDEVU EKRANI AÇICI ---
document.addEventListener("DOMContentLoaded", function() {
    const urlParams = new URLSearchParams(window.location.search);
    
    if (urlParams.get('otomatik') === 'randevu') {
        var randevuModal = new bootstrap.Modal(document.getElementById('appointmentModal'));
        randevuModal.show();
        window.history.replaceState({}, document.title, window.location.pathname);
    }
});

// --- 2. ZAMAN MAKİNESİ, DOLU SAAT VE 60 GÜN ENGELLEYİCİ ---
function saatleriKilitle() {
    var tarihInput = document.getElementById('tarihSecim');
    var saatSelect = document.getElementById('saatSecim');
    
    if(!tarihInput || !saatSelect) return;

    // A. BUGÜNÜN TARİHİNİ BUL
    var bugun = new Date();
    var yil = bugun.getFullYear();
    var ay = String(bugun.getMonth() + 1).padStart(2, '0');
    var gun = String(bugun.getDate()).padStart(2, '0');
    var bugunTarih = yil + '-' + ay + '-' + gun;

    // B. MAKSİMUM TARİHİ BUL (Bugün + 60 Gün)
    var maxTarihObje = new Date();
    maxTarihObje.setDate(maxTarihObje.getDate() + 60); 
    var maxYil = maxTarihObje.getFullYear();
    var maxAy = String(maxTarihObje.getMonth() + 1).padStart(2, '0');
    var maxGun = String(maxTarihObje.getDate()).padStart(2, '0');
    var maxTarih = maxYil + '-' + maxAy + '-' + maxGun;

    // GEÇMİŞ VE ÇOK GELECEK TARİH KORUMASI
    if (tarihInput.value && tarihInput.value < bugunTarih) {
        tarihInput.value = bugunTarih; // Geçmişi seçerse bugüne çek
    } else if (tarihInput.value && tarihInput.value > maxTarih) {
        tarihInput.value = maxTarih; // 60 günden sonrasını seçerse 60. güne çek
    }
    
    // HTML takviminde dünü ve 60 gün sonrasını seçmeyi tamamen engelle (Siyah/Gri yapar)
    tarihInput.setAttribute('min', bugunTarih);
    tarihInput.setAttribute('max', maxTarih);

    var suAnkiSaat = String(bugun.getHours()).padStart(2, '0');
    var suAnkiDakika = String(bugun.getMinutes()).padStart(2, '0');
    var suAnkiZaman = suAnkiSaat + ":" + suAnkiDakika;

    var secilenTarih = tarihInput.value;

    for (var i = 0; i < saatSelect.options.length; i++) {
        var option = saatSelect.options[i];
        
        if (option.value === "") continue; 

        // DOLU SAAT KORUMASI: Sadece içinde "Dolu" kelimesi geçiyorsa dolu say!
        var isDolu = option.text.includes('Dolu');

        if (isDolu) {
            // Eğer "Dolu" yazıyorsa beton gibi kilitle
            option.disabled = true;
            option.style.color = "#adb5bd"; 
            option.style.backgroundColor = "#e9ecef";
            option.style.display = ""; 
            option.hidden = false;
        } 
        else if (secilenTarih === bugunTarih && option.value <= suAnkiZaman) {
            // BUGÜNÜN GEÇMİŞ SAATLERİ: Tamamen gizle ve kilitle
            option.disabled = true;
            option.style.display = "none"; 
            option.hidden = true;
        } 
        else {
            // GELECEK VE BOŞ SAATLER: Kilidi aç, görünür yap
            option.disabled = false;
            option.style.display = "";
            option.hidden = false;
            option.style.color = "";
            option.style.backgroundColor = "";
        }
    }
    
    // Geçersiz bir saat seçiliyse temizle
    if(saatSelect.selectedIndex >= 0 && saatSelect.options[saatSelect.selectedIndex].disabled) {
        saatSelect.value = "";
    }
}

document.addEventListener('DOMContentLoaded', function() {
    var tarihInput = document.getElementById('tarihSecim');
    var saatSelect = document.getElementById('saatSecim');
    var modalEl = document.getElementById('appointmentModal');

    if (tarihInput) {
        var bugun = new Date();
        var yil = bugun.getFullYear();
        var ay = String(bugun.getMonth() + 1).padStart(2, '0');
        var gun = String(bugun.getDate()).padStart(2, '0');
        var bugunTarih = yil + '-' + ay + '-' + gun;

        var maxTarihObje = new Date();
        maxTarihObje.setDate(maxTarihObje.getDate() + 60);
        var maxYil = maxTarihObje.getFullYear();
        var maxAy = String(maxTarihObje.getMonth() + 1).padStart(2, '0');
        var maxGun = String(maxTarihObje.getDate()).padStart(2, '0');
        var maxTarih = maxYil + '-' + maxAy + '-' + maxGun;

        tarihInput.setAttribute('min', bugunTarih);
        tarihInput.setAttribute('max', maxTarih);
        
        tarihInput.addEventListener('change', saatleriKilitle);
    }

    if (modalEl) {
        modalEl.addEventListener('shown.bs.modal', function () {
            if(!tarihInput.value) {
                var simdi = new Date();
                tarihInput.value = simdi.getFullYear() + '-' + String(simdi.getMonth() + 1).padStart(2, '0') + '-' + String(simdi.getDate()).padStart(2, '0');
            }
            saatleriKilitle();
        });
    }

    if (saatSelect) {
        saatSelect.addEventListener('focus', saatleriKilitle);
        saatSelect.addEventListener('click', saatleriKilitle);
        saatSelect.addEventListener('change', saatleriKilitle);
    }
});
</script>
</body>
</html>