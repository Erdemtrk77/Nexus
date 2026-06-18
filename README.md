# 🏥 Nexus Sağlık - Kapsamlı Hastane Yönetim Sistemi

Nexus Sağlık, modern tıp merkezleri ve hastaneler için geliştirilmiş, hasta kayıt süreçlerinden klinik yatan hasta takibine, randevu optimizasyonundan SGK/Özel Sigorta faturalandırmalarına kadar tüm süreçleri dijitalleştiren kapsamlı bir otomasyon sistemidir.

Kullanıcı dostu arayüzü ve güçlü güvenlik altyapısı ile sağlık personelinin iş yükünü hafifletmeyi ve hasta deneyimini üst düzeye çıkarmayı hedefler.

## 🚀 Öne Çıkan Özellikler

### 👥 Hasta ve Randevu Modülü
* **Akıllı Randevu Sistemi:** Bölüm ve doktor bazlı, çakışmaları ve geçmiş tarihleri otomatik engelleyen dinamik randevu alma ekranı.
* **T.C. Kimlik Doğrulama:** Randevu sorgulama ve iptal işlemlerinde güvenli doğrulama.

### 🩺 Doktor Paneli
* **Klinik ve Yatan Hasta Yönetimi:** Sayfa yenilemeden (AJAX/Tab) çalışan, doktorun kendi servisindeki yatan hastaları anlık takip edebildiği dinamik arayüz.
* **Randevu Takibi:** Günlük randevuların listelenmesi ve onay/iptal süreçleri.

### 💉 Hemşire ve Servis Paneli (2000 Yatak Kapasiteli)
* **Kapasite ve Yatak Yönetimi:** Hastanenin doluluk oranını, boş yatakları ve günlük taburcu verilerini canlı hesaplayan istatistik motoru.
* **Reçete ve İlaç Sistemi:** Yatan hastalar için saatlik/günlük ilaç girişleri ve takibi.
* **Gelişmiş Faturalandırma:** SGK (%80 İndirim), Özel Sigorta ve Yeşil Kart entegrasyonlu, normal oda ve yoğun bakım gün sayısına göre otomatik fatura ve taburcu hesaplaması.

### 🛡️ Güvenlik ve Mimari (Pentagon Standartları)
* **XSS Kalkanı:** Kullanıcı girdilerinden gelebilecek zararlı betiklere karşı `htmlspecialchars` katmanı.
* **SQL Injection Koruması:** Tüm veritabanı işlemleri PDO (PHP Data Objects) ve Prepared Statements ile güvence altına alınmıştır.
* **Zaman Yolcusu Engeli:** Formlarda mantıksız tarih (eksi gün veya geçmişe randevu/doğum tarihi) girişlerini engelleyen backend/frontend kontrolleri.
* **Yetkilendirme:** Oturum (Session) hırsızlığını ve yetkisiz erişimi engelleyen katı yönlendirme kuralları.

## 💻 Kullanılan Teknolojiler

* **Backend:** PHP 8+ (PDO Mimari)
* **Veritabanı:** MySQL
* **Frontend:** HTML5, CSS3, JavaScript
* **UI/UX Framework:** Bootstrap 5
* **Etkileşim:** SweetAlert2 (Dinamik Uyarılar), FontAwesome 6

## 📸 Ekran Görüntüleri
*(Buraya projenden 2-3 tane güzel ekran görüntüsü ekleyebilirsin. Örn: Doktor Paneli, Randevu Ekranı)*
> `![Ana Sayfa](img/ornek1.png)`

## 🛠️ Kurulum ve Çalıştırma

Projeyi kendi lokal ortamınızda (XAMPP, WAMP, Laragon vb.) çalıştırmak için aşağıdaki adımları izleyin:

1. Projeyi bilgisayarınıza klonlayın:
```bash
   git clone [https://github.com/KULLANICI_ADIN/nexus-saglik.git](https://github.com/KULLANICI_ADIN/nexus-saglik.git)
