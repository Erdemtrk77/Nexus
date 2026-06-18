document.addEventListener('DOMContentLoaded', function () {
    
    // ==========================================
    // DOKTORLAR VE BÖLÜMLERİ LİSTESİ
    // ==========================================
    const doktorlar = {
        kardiyoloji: [{ id: 1, ad: 'Dr. Elif Yılmaz' }],
        noroloji: [{ id: 2, ad: 'Dr. Ahmet Kaya' }],
        gogus_hastaliklari: [{ id: 3, ad: 'Dr. Zeynep Öztürk' }],
        dahiliye: [{ id: 4, ad: 'Dr. Can Demir' }],
        ortopedi: [{ id: 5, ad: 'Dr. Mehmet Şahin' }],
        pediatri: [{ id: 6, ad: 'Dr. Ayşe Yılmaz' }],
        goz_hastaliklari: [{ id: 7, ad: 'Dr. Burak Akın' }],
        kbb: [{ id: 8, ad: 'Dr. Selin Demirci' }],
        cildiye: [{ id: 9, ad: 'Dr. Aslı Çelik' }], 
        kadin_hastaliklari: [{ id: 9, ad: 'Dr. Aslı Çelik' }], // Aynı ID kalmış ama sistem şimdilik idare eder
        dis_sagligi: [{ id: 10, ad: 'Dt. Kemal Yücel' }, { id: 11, ad: 'Dt. Merve Taş' }],
        radyoloji: [{ id: 12, ad: 'Dr. Hakan Fidan' }],
        psikiyatri: [{ id: 13, ad: 'Dr. Pelin Su' }],
        genel_cerrahi: [{ id: 14, ad: 'Dr. Tarık Akan' }],
        genetik: [{ id: 15, ad: 'Dr. Cansu Dere' }]
    };

    const bolumSecim = document.getElementById('bolumSecim');
    const doktorSecim = document.getElementById('doktorSecim');
    const tarihSecim = document.getElementById('tarihSecim');   
    const saatSecim = document.getElementById('saatSecim');     

    // BÖLÜM SEÇİLİNCE DOKTORLARI GETİR
    if (bolumSecim && doktorSecim) {
        bolumSecim.addEventListener('change', function() {
            const secilenBolum = this.value;
            doktorSecim.innerHTML = '';
            
            if (doktorlar[secilenBolum] && doktorlar[secilenBolum].length > 0) {
                doktorSecim.innerHTML = '<option value="" selected disabled>Doktor Seçiniz...</option>';
                doktorlar[secilenBolum].forEach(doktor => {
                    const opt = document.createElement('option');
                    opt.value = doktor.id;
                    opt.textContent = doktor.ad;
                    doktorSecim.appendChild(opt);
                });
                doktorSecim.disabled = false;
            } else {
                doktorSecim.innerHTML = '<option value="" selected disabled>Şu an doktor bulunmamaktadır.</option>';
                doktorSecim.disabled = true;
            }
        });
    }

    // ==========================================
    // OTOMATİK DOKTOR SEÇİM SİSTEMİ (MODAL'DAN)
    // ==========================================
    const doctorModal = document.getElementById('doctorModal');
    let btnDocRandevu = null;
    
    if (doctorModal) {
        btnDocRandevu = doctorModal.querySelector('[data-bs-target="#appointmentModal"]');

        doctorModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget; 
            const docName = button.getAttribute('data-doctor-name');
            
            this.querySelector('#doctorModalName').textContent = docName || "Belirtilmedi";
            this.querySelector('#doctorModalSpecialty').textContent = button.getAttribute('data-doctor-specialty') || "Belirtilmedi";
            this.querySelector('#doctorModalDescription').textContent = button.getAttribute('data-doctor-description') || "Bilgi Yok";
            
            const imgElement = this.querySelector('#doctorModalImg');
            if (imgElement) imgElement.src = button.getAttribute('data-doctor-img') || "";
            
            this.querySelector('#doctorModalEdu').innerHTML = button.getAttribute('data-doctor-edu') || "Bilgi Yok";
            
            const opCountElement = this.querySelector('#doctorOpCount');
            if(opCountElement) opCountElement.textContent = button.getAttribute('data-doctor-op') || "0";
            
            const expElement = this.querySelector('#doctorExp');
            if(expElement) expElement.textContent = button.getAttribute('data-doctor-exp') || "0";

            if (btnDocRandevu && docName) {
                btnDocRandevu.setAttribute('data-target-doc-name', docName);
            }
        });
    }

    if (btnDocRandevu) {
        btnDocRandevu.addEventListener('click', function() {
            const docName = this.getAttribute('data-target-doc-name');
            let foundDept = '';
            let foundId = '';
            
            for (const [dept, docs] of Object.entries(doktorlar)) {
                const matchedDoc = docs.find(d => d.ad === docName);
                if (matchedDoc) {
                    foundDept = dept;
                    foundId = matchedDoc.id;
                    break;
                }
            }
            
            // İŞTE SENİN YANLIŞ YERE YAPIŞTIRDIĞIN KODUN DOĞRU YERİ BURASI DAYI
            if (bolumSecim && foundDept) {
                bolumSecim.value = foundDept;
                bolumSecim.dispatchEvent(new Event('change')); 
                
                if (doktorSecim && foundId) {
                    setTimeout(() => {
                        doktorSecim.value = foundId; 
                        // Sistem doktorun değiştiğini anlasın diye tetikliyoruz!
                        doktorSecim.dispatchEvent(new Event('change')); 
                    }, 50); 
                }
            }
        });
    }

    // ==========================================
    // NAVBAR MENÜ RENKLENDİRME VE SABİTLEME
    // ==========================================
    const sections = document.querySelectorAll("section");
    const navLinks = document.querySelectorAll(".navbar-nav .nav-link");
    const navbar = document.querySelector('.navbar');

    navLinks.forEach(link => {
        link.addEventListener("click", function() {
            navLinks.forEach(nav => nav.classList.remove("active"));
            this.classList.add("active");
        });
    });

    window.addEventListener('scroll', function() {
        let current = "";
        sections.forEach(section => {
            if (pageYOffset >= (section.offsetTop - section.clientHeight / 3)) {
                current = section.getAttribute("id");
            }
        });

        navLinks.forEach(link => {
            link.classList.remove("active");
            if (current && link.getAttribute("href").includes(current)) {
                link.classList.add("active");
            }
        });

        if (navbar) {
            if (window.scrollY > 50) navbar.classList.add('scrolled');
            else navbar.classList.remove('scrolled');
        }
    });

    // ==========================================
    // BÖLÜM DETAYLARI MODAL İŞLEMLERİ
    // ==========================================
    const bolumDetaylari = {
        "kardiyoloji": { baslik: "Kardiyoloji Bölümü", resim: "img/kardiyoloji_detay.png", metin: "Kardiyoloji bölümümüzde kalp krizi, kalp yetmezliği ve hipertansiyon gibi rahatsızlıklar teşhis ve tedavi edilmektedir." },
        "noroloji": { baslik: "Nöroloji Bölümü", resim: "img/noroloji_detay.png", metin: "Beyin, omurilik ve sinir sistemi hastalıklarının tedavisi üzerine özelleşmiş birimimizdir." },
        "gogus_hastaliklari": { baslik: "Göğüs Hastalıkları", resim: "img/gogus_detay.png", metin: "Astım, KOAH, bronşit, zatürre ve akciğer hastalıklarının erken teşhis ve tedavisi yapılmaktadır." },
        "dahiliye": { baslik: "İç Hastalıkları (Dahiliye)", resim: "https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=800", metin: "Diyabet, tiroid hastalıkları, tansiyon, mide-bağırsak sorunları tanı, tedavi ve takibi titizlikle yapılmaktadır." },
        "kadin_hastaliklari": { baslik: "Kadın Hastalıkları", resim: "img/kadin_dogum_detay.png", metin: "Rutin jinekolojik muayeneler, riskli gebelik takibi ve kadın sağlığı alanlarında güvenilir hizmet sunuyoruz." },
        "goz_hastaliklari": { baslik: "Göz Hastalıkları", resim: "img/goz_detay.png", metin: "Katarakt cerrahisi, lazerle göz çizdirme, glokom hastalıklarının tedavisi uzman hekimlerimiz tarafından uygulanır." },
        "ortopedi": { baslik: "Ortopedi ve Travmatoloji", resim: "img/ortopedi_detay.png", metin: "Spor yaralanmaları, kırık-çıkık tedavileri, diz ve kalça protez ameliyatları ile omurga cerrahisi hizmeti." },
        "kbb": { baslik: "Kulak Burun Boğaz", resim: "img/kbb_detay.png", metin: "İşitme kayıpları, baş dönmesi, sinüzit tedavisi ile estetik burun cerrahisi yöntemlerle yapılmaktadır." },
        "cildiye": { baslik: "Cildiye (Dermatoloji)", resim: "img/cildiye_detay.png", metin: "Akne tedavisi, egzama, sedef, mantar hastalıkları ve saç dökülmesi tedavisi titizlikle yapılmaktadır." }
    };

    const deptModal = document.getElementById('deptModal');
    const btnDeptRandevu = document.getElementById('btnDeptRandevu'); 
    
    if (deptModal) {
        deptModal.addEventListener('show.bs.modal', function (event) {
            try {
                const button = event.relatedTarget; 
                if (!button) return; 

                const deptId = button.getAttribute('data-dept-id'); 
                const data = bolumDetaylari[deptId]; 
                
                if (data) {
                    const titleBox = this.querySelector('#deptModalTitle');
                    const imgBox = this.querySelector('#deptModalImg');
                    const descBox = this.querySelector('#deptModalDesc');

                    if (titleBox) titleBox.textContent = data.baslik;
                    if (imgBox) imgBox.src = data.resim;
                    if (descBox) descBox.textContent = data.metin;
                    
                    if (btnDeptRandevu) {
                        btnDeptRandevu.setAttribute('data-target-dept', deptId);
                    }
                }
            } catch (error) { console.log(error); }
        });
    }

    if (btnDeptRandevu) {
        btnDeptRandevu.addEventListener('click', function() {
            try {
                const targetDept = this.getAttribute('data-target-dept');
                if (bolumSecim && targetDept) {
                    bolumSecim.value = targetDept;
                    bolumSecim.dispatchEvent(new Event('change'));
                }
            } catch (e) {}
        });
    }

    // ==========================================
    // FORMLAR İÇİN GÜVENLİK VE UYARI SİSTEMLERİ
    // ==========================================
    if (doktorSecim && bolumSecim) {
        doktorSecim.addEventListener('mousedown', function(e) {
            if (!bolumSecim.value) {
                e.preventDefault(); 
                Swal.fire({
                    icon: 'warning',
                    title: 'Bölüm Seçilmedi!',
                    text: 'Doktor seçebilmek için lütfen önce muayene olmak istediğiniz bölümü seçiniz.',
                    confirmButtonColor: '#00bfa5',
                    customClass: { popup: 'rounded-4' }
                });
            }
        });
    }

    const tcInput = document.getElementById('hastaTc');
    const telInput = document.getElementById('hastaTel');

    if (tcInput) tcInput.addEventListener('input', function() { this.value = this.value.replace(/[^0-9]/g, ''); });
    if (telInput) telInput.addEventListener('input', function() { this.value = this.value.replace(/[^0-9]/g, ''); });

    const randevuForm = document.getElementById('appointmentForm');
    if (randevuForm) {
        randevuForm.addEventListener('submit', function(e) {
            const tc = tcInput.value.trim();
            const tel = telInput.value.trim();

            if (tc.length !== 11) {
                e.preventDefault();
                Swal.fire({ icon: 'error', title: 'Hatalı T.C. Kimlik!', text: 'T.C. Kimlik Numarası tam olarak 11 haneli olmalıdır.', confirmButtonColor: '#00bfa5', customClass: { popup: 'rounded-4' }});
                return;
            }

            if (tel.length !== 11 || !tel.startsWith('0')) {
                e.preventDefault();
                Swal.fire({ icon: 'error', title: 'Hatalı Telefon No!', text: 'Telefon numarası "0" ile başlamalı ve tam 11 haneli olmalıdır. (Örn: 05551234567)', confirmButtonColor: '#00bfa5', customClass: { popup: 'rounded-4' }});
                return;
            }
        });
    }

    // ==========================================
    // DOLU SAATLERİ GRİ YAPAN ANA MOTOR
    // ==========================================
    function saatleriGuncelle() {
        if (!doktorSecim || !tarihSecim || !saatSecim) return;

        const doktorId = doktorSecim.value;
        let tarih = tarihSecim.value; 

        if (tarih && tarih.includes('.')) {
            let parcalar = tarih.split('.');
            tarih = `${parcalar[2]}-${parcalar[1]}-${parcalar[0]}`; 
        }

        // Bütün saatleri başta serbest bırak
        Array.from(saatSecim.options).forEach(opt => {
            if(opt.value !== "") { 
                opt.disabled = false;          
                opt.style.color = '#1e293b';   
                opt.text = opt.value;          
            }
        });

        // Veritabanına ajan gönder
        if (doktorId && tarih) {
            fetch(`/dolu_saatleri_getir.php?doktor_id=${doktorId}&tarih=${tarih}`)
                .then(response => response.json())
                .then(doluSaatler => {
                    Array.from(saatSecim.options).forEach(opt => {
                        let formSaati = opt.value.trim();
                        if(formSaati.length > 5) {
                            formSaati = formSaati.substring(0, 5); 
                        }

                        if (doluSaatler.includes(formSaati)) {
                            opt.disabled = true;                
                            opt.style.color = '#94a3b8';        
                            opt.text = formSaati + ' (Dolu)';   
                        }
                    });
                })
                .catch(error => console.error('Saatler çekilemedi:', error));
        }
    }

    if(doktorSecim && tarihSecim && saatSecim) {
        doktorSecim.addEventListener('change', saatleriGuncelle);
        tarihSecim.addEventListener('change', saatleriGuncelle);
    }

}); // EN BÜYÜK DOMContentLoaded KAPANIŞI BURADA!

// ==========================================
// AKILLI KAYDIRMA MOTORU (Burası dışarıda kalmalı)
// ==========================================
function scrollSlider(sliderId, direction) {
    const slider = document.getElementById(sliderId);
    if (!slider) {
        console.log("Dayı, " + sliderId + " id'li alanı bulamadım, HTML'de id'yi kontrol et!");
        return;
    }
    const scrollAmount = sliderId === 'doctorSlider' ? 340 : 370;
    slider.scrollBy({ left: direction * scrollAmount, behavior: 'smooth' });
}