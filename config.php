<?php
// ==============================================================================
// SAMET UZUN — PHP / BACKEND & FULL-STACK WEB GELİŞTİRİCİ PORTFOLYO YAPILANDIRMASI
// Güncel CV ile %100 uyumlu tek doğruluk kaynağı (Single Source of Truth)
// ==============================================================================

$isLocal = in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost', '127.0.0.1'])
    || (isset($_SERVER['SERVER_NAME']) && in_array($_SERVER['SERVER_NAME'], ['localhost', '127.0.0.1']));
$baseUrl = $isLocal ? 'http://localhost/sametuzun' : 'https://sametuzun.com.tr';

return [
    'site' => [
        'title' => 'Samet Uzun — PHP Backend Geliştirici',
        'domain' => 'sametuzun.com.tr',
        'url' => $baseUrl,
        'canonical' => 'https://sametuzun.com.tr',
        'description' => 'Samet Uzun | PHP, CodeIgniter 4 ve MySQL ile web uygulamaları, ilan eşleştirme sistemleri ve bildirim otomasyonları geliştiren PHP Backend Geliştirici.',
        'keywords' => 'Samet Uzun, PHP Developer, Backend Geliştirici, Full-Stack Web Geliştirici, CodeIgniter 4, MySQL, MariaDB, Tailwind CSS, PHPUnit, Telegram Bot API, Bilecik, Remote',
        'author' => 'Samet Uzun',
        'lang' => 'tr',
        'status_badge' => 'Uzaktan / Hibrit Çalışmaya Uygun',
        'location' => 'Bilecik, Türkiye • Uzaktan / Hibrit',
        'military' => 'Tecilli (2031)',
        'google_verification' => '',
    ],

    'profile' => [
        'name' => 'Samet Uzun',
        'brand' => 'Samet Uzun',
        'monogram' => 'SU',
        'role' => 'PHP Backend Geliştirici',
        'headline' => 'PHP ile web uygulamaları ve otomasyon sistemleri geliştiriyorum.',
        'bio' => 'PHP ve CodeIgniter 4 ile MySQL tabanlı web uygulamaları geliştiriyorum. Kamu Takip projemde ilan eşleştirme ve Telegram bildirimleri üzerine çalışıyorum. Yazılım projelerime Porland Ar-Ge deneyimimden gelen test ve kök neden analizi disiplinini taşıyorum.',
        'cv_url' => 'assets/samet_uzun_cv_backend.pdf',
    ],

    'contact' => [
        'email' => 'sametuzun2626@gmail.com',
        'phone' => '+90 530 975 83 00',
        'whatsapp' => '905309758300',
        'whatsapp_msg' => 'Merhaba Samet, portföy siteni inceledim; bir proje veya iş fırsatı hakkında görüşmek istiyorum.',
        'github' => 'https://github.com/sametuzun26',
        'github_username' => 'sametuzun26',
        'linkedin' => 'https://linkedin.com/in/sametuzun26',
        'linkedin_username' => 'sametuzun26',
        'telegram_bot' => 'https://t.me/kamutakip_bot',
    ],

    'nav' => [
        ['label' => 'Projeler', 'href' => '#work-section'],
        ['label' => 'Yetkinlikler', 'href' => '#skills-section'],
        ['label' => 'Deneyim', 'href' => '#experience-section'],
        ['label' => 'Hakkımda', 'href' => '#about-section'],
        ['label' => 'İletişim', 'href' => '#contact-section'],
    ],

    // Hero Altı Somut Göstergeler (CV ile Birebir Uyumlu)
    'credentials' => [
        [
            'value' => '2023+',
            'label' => 'Kurumsal Ar-Ge Disiplini',
            'detail' => 'Porland Porselen • IBM AS/400 & Test',
        ],
        [
            'value' => '2021+',
            'label' => 'Aktif Web Geliştirme',
            'detail' => 'Freelance & Proje Bazlı Teslimatlar',
        ],
        [
            'value' => '40+ Test',
            'label' => 'PHPUnit & GitHub CI',
            'detail' => 'Birim, Veritabanı ve Smoke Doğrulama',
        ],
        [
            'value' => 'Uçtan Uca',
            'label' => 'Canlı Altyapı Yönetimi',
            'detail' => 'Plesk, Cloudflare DNS/SSL, GitHub Deploy',
        ],
    ],

    // Öne Çıkan Projeler (Güncel CV ile Birebir)
    'projects' => [
        [
            'id' => 'kamutakip',
            'title' => 'Kamu Takip | İlan Eşleştirme ve Bildirim Sistemi',
            'short_name' => '@kamutakip_bot',
            'status' => 'Aktif Geliştirme / Pilot',
            'status_tone' => 'amber',
            'category' => 'backend',
            'category_label' => 'BACKEND & OTOMASYON',
            'domain_label' => 't.me/kamutakip_bot',
            'demo_url' => 'https://t.me/kamutakip_bot',
            'demo_label' => 'Telegram Botunu Aç',
            'desc' => 'SBB, Kariyer Kapısı ve İŞKUR kaynaklarındaki kamu ilanlarını toplayıp yapılandıran; kullanıcıların KPSS puanı, nitelik kodu ve şehir tercihlerine göre otomatik eşleştirme ve Telegram bildirimi yapan uçtan uca platform.',
            'problem' => 'Farklı resmi kurumlardaki dağınık ilan metinlerinin manuel takip edilmesi zor ve hata yapmaya açık; adaylar KPSS puanı ile nitelik koduna uyan fırsatları sıkça kaçırıyor.',
            'solution' => 'CodeIgniter 4 CLI Spark komutları, PositionMatcher eşleştirme motoru, Gemini API destekli gölge veri çıkarımı (AI Shadow), Outbox kuyruk yapısı (DispatchOutbox), aday web portalı, admin paneli ve 40+ PHPUnit testiyle çalışan güvenilir bir mimari kurgulandı.',
            'highlights' => [
                'SBB, Kariyer Kapısı ve İŞKUR kaynak tarama + KPSS/nitelik/şehir bazlı PositionMatcher motoru',
                'Gemini API destekli AI Shadow veri çıkarımı ve yapılandırılmış şema doğrulama mekanizması',
                'CLI Spark + Outbox bildirim kuyruğu (DispatchOutbox) ve kontrollü pilot gönderim akışı',
                'Aday web portalı, ilan/rapor admin paneli, 8 veritabanı migration dosyası ve 40+ PHPUnit / GitHub Actions CI testi',
            ],
            'metrics' => [
                ['label' => 'TEST KAPSAMI', 'val' => '40+ PHPUnit Testi'],
                ['label' => 'KUYRUK MİMARİSİ', 'val' => 'CLI Spark & Outbox'],
                ['label' => 'VERİ ÇIKARIMI', 'val' => 'Gemini AI Shadow'],
            ],
            'tags' => ['PHP 8', 'CodeIgniter 4', 'CLI Spark', 'MySQL', 'Telegram Bot API', 'Gemini API', 'PHPUnit', 'GitHub Actions'],
            'preview' => [
                'type' => 'pipeline',
                'badge' => 'PHPUNIT • 40+ TEST',
                'steps' => [
                    ['code' => '01', 'title' => 'Collector & Discovery', 'meta' => 'SBB • Kariyer Kapısı • İŞKUR'],
                    ['code' => '02', 'title' => 'AI Shadow + PositionMatcher', 'meta' => 'Gemini Extraction & KPSS/Nitelik'],
                    ['code' => '03', 'title' => 'DispatchOutbox & Portal', 'meta' => 'Telegram Webhook • Aday Web Paneli'],
                ],
            ],
        ],
        [
            'id' => 'yazariz',
            'title' => 'yazariz.com — Çok Rollü İçerik ve İlan Platformu',
            'short_name' => 'yazariz.com',
            'status' => 'Yayında',
            'status_tone' => 'emerald',
            'category' => 'platform',
            'category_label' => 'FULL-STACK WEB PLATFORMU',
            'domain_label' => 'yazariz.com',
            'demo_url' => 'https://yazariz.com',
            'demo_label' => 'Canlı Siteye Git',
            'desc' => 'Farklı kullanıcı rollerine ve yetkilendirme seviyelerine sahip içerik yayınlama, moderasyon ve ilan yönetimi sunan, canlı sunucuda aktif olarak çalışan çok katmanlı web platformu.',
            'problem' => 'İçerik üreticileri, editörler ve ilan verenler için farklı yetkilendirme kurallarını, moderasyon akışlarını ve hızlı sayfa deneyimini tek bir bakımı kolay mimaride birleştirme ihtiyacı.',
            'solution' => 'CodeIgniter 4 MVC ve servis katmanı mimarisiyle normalize MySQL veritabanı tasarlandı; Tailwind CSS ile responsive arayüz geliştirildi; Plesk, Cloudflare DNS/SSL ve GitHub tabanlı deployment akışı kuruldu.',
            'highlights' => [
                'Çok rollü kullanıcı yetkilendirme, içerik yayınlama, moderasyon ve ilan yönetimi',
                'CodeIgniter 4 MVC + servis katmanı mimarisi ve ilişkisel MySQL veritabanı tasarımı',
                'Tailwind CSS ile mobil uyumlu modern arayüz ve dahili REST API uç noktaları',
                'Plesk sunucu yapılandırması, Cloudflare DNS/SSL/güvenlik ve GitHub deployment yönetimi',
            ],
            'metrics' => [
                ['label' => 'MİMARİ', 'val' => 'CI4 MVC + Services'],
                ['label' => 'YETKİLENDİRME', 'val' => 'Çok Rollü Yetki'],
                ['label' => 'ALTYAPI', 'val' => 'Plesk + Cloudflare'],
            ],
            'tags' => ['PHP 8', 'CodeIgniter 4', 'MySQL', 'Tailwind CSS', 'REST API', 'Plesk', 'Cloudflare', 'GitHub'],
            'preview' => [
                'type' => 'modules',
                'badge' => 'PRODUCTION • CLOUDFLARE SSL',
                'modules' => [
                    ['label' => 'İçerik & Moderasyon', 'desc' => 'Rol tabanlı yayın akışı ve editör onayı'],
                    ['label' => 'İlan & API Katmanı', 'desc' => 'Filtrelenebilir ilanlar ve servis mimarisi'],
                    ['label' => 'Plesk & GitHub Deploy', 'desc' => 'Cloudflare önbellek, DNS ve HTTPS yönetimi'],
                    ['label' => 'Responsive UI', 'desc' => 'Tailwind CSS ile hızlı ve temiz okuma deneyimi'],
                ],
            ],
        ],
        [
            'id' => 'ankatur',
            'title' => 'polatliankatur.com (Anka Tur) — Kurumsal Tur & Servis Platformu',
            'short_name' => 'polatliankatur.com',
            'status' => 'Yayında',
            'status_tone' => 'emerald',
            'category' => 'platform',
            'category_label' => 'KURUMSAL WEB & CMS',
            'domain_label' => 'polatliankatur.com',
            'demo_url' => 'https://polatliankatur.com',
            'demo_label' => 'Canlı Siteye Git',
            'desc' => 'Kurumsal tur ve personel/servis taşımacılığı hizmetleri için geliştirilmiş, özel yönetim paneli sayesinde teknik destek gerektirmeden güncellenebilen canlı kurumsal web platformu.',
            'problem' => 'Kurumsal taşımacılık hizmetlerinin ve duyurularının hızlı güncellenememesi, güven vermeyen eski web görünümü ve SSL/sunucu tarafında sürdürülebilir yönetim eksikliği.',
            'solution' => 'CodeIgniter 4 ve MySQL ile hafif, özel bir yönetim paneli (CMS) geliştirildi; canlı sunucu kurulumu, alan adı yönlendirmesi ve SSL/HTTPS güvenlik yapılandırmaları tamamlanarak anahtar teslim yayına alındı.',
            'highlights' => [
                'Kurumsal tur ve servis taşımacılığı hizmetlerini tanıtan mobil uyumlu web arayüzü',
                'İçerik ve hizmetlerin kolayca güncellenmesini sağlayan özel yönetim paneli',
                'Canlı Plesk sunucu kurulumu, alan adı yapılandırması ve SSL/HTTPS güvenliği',
            ],
            'metrics' => [
                ['label' => 'ÇERÇEVE', 'val' => 'CodeIgniter 4'],
                ['label' => 'YÖNETİM', 'val' => 'Özel Admin Paneli'],
                ['label' => 'YAYIN', 'val' => 'Plesk & SSL Aktif'],
            ],
            'tags' => ['PHP 8', 'CodeIgniter 4', 'MySQL', 'HTML5 / CSS3', 'Plesk', 'SSL / HTTPS'],
            'preview' => [
                'type' => 'modules',
                'badge' => 'LIVE CORPORATE PLATFORM',
                'modules' => [
                    ['label' => 'Kurumsal Vitrin', 'desc' => 'Tur, personel ve öğrenci taşımacılığı sayfaları'],
                    ['label' => 'Dinamik Yönetim', 'desc' => 'Teknik destek gerektirmeyen içerik güncelleme'],
                    ['label' => 'Sunucu & Güvenlik', 'desc' => 'Plesk ortam kurulumu, DNS ve 256-bit SSL'],
                    ['label' => 'Teknik SEO', 'desc' => 'Semantik HTML5 yapısı ve hızlı sayfa yükleme'],
                ],
            ],
        ],
    ],

    // Teknik Yetkinlikler Matrisi (CV ile 1:1 Birebir, Next.js Yok)
    'skill_groups' => [
        [
            'icon' => 'dns',
            'title' => 'Backend & Veritabanı',
            'subtitle' => 'Sunucu tarafı mimari, veri modelleme ve API entegrasyonları',
            'items' => [
                'PHP 8',
                'CodeIgniter 4 (MVC, CLI Spark, Migrations)',
                'Outbox & Kuyruk Yapıları',
                'MySQL / MariaDB',
                'İlişkisel Veritabanı Tasarımı',
                'OOP',
                'REST API',
                'Telegram Bot API',
                'Gemini API Entegrasyonu',
            ],
        ],
        [
            'icon' => 'web',
            'title' => 'Frontend & Arayüz',
            'subtitle' => 'Temiz, erişilebilir ve her ekranda düzenli kullanıcı arayüzleri',
            'items' => [
                'JavaScript (ES6+)',
                'Tailwind CSS',
                'HTML5',
                'CSS3',
                'Mobil Uyumlu (Responsive) Tasarım',
                'Teknik SEO & Semantik Yapı',
            ],
        ],
        [
            'icon' => 'deployed_code_history',
            'title' => 'Test, CI & Altyapı',
            'subtitle' => 'Otomatik doğrulama, sürüm kontrolü ve canlı sunucu operasyonları',
            'items' => [
                'PHPUnit (Birim, DB & Smoke Testleri)',
                'Git & GitHub',
                'GitHub Actions (CI)',
                'GitHub Deployment',
                'Plesk Panel',
                'Cloudflare (DNS, SSL, Güvenlik)',
                'Linux Sunucu & SSL/HTTPS',
            ],
        ],
        [
            'icon' => 'fact_check',
            'title' => 'Kurumsal Sistemler & Süreç Disiplini',
            'subtitle' => 'Kurumsal Ar-Ge merkezinden yazılım süreçlerine aktarılan alışkanlıklar',
            'items' => [
                'IBM AS/400',
                'Kök Neden Analizi',
                'Test & Doğrulama Süreçleri',
                'Teknik Dokümantasyon & Raporlama',
                'MS Office (Excel Veri Takibi)',
            ],
        ],
    ],

    // İş Deneyimi (Güncel CV ile Birebir)
    'experience' => [
        [
            'role' => 'Web Geliştirici',
            'company' => 'Freelance',
            'location' => 'Uzaktan',
            'period' => '2021 – Devam Ediyor',
            'type' => 'Freelance',
            'current' => true,
            'bullets' => [
                'Kurumsal ve bireysel müşteriler için mobil uyumlu (responsive) web arayüzleri ve dinamik web projeleri (PHP 8, CodeIgniter 4, Tailwind CSS, HTML5/CSS3, JavaScript) tasarlayıp geliştiriyorum.',
                'İhtiyaç analizi, alan adı/hosting ve sunucu kurulumu, teknik SEO yapılandırması ve canlı yayın sonrası bakım süreçlerini uçtan uca yürütüyorum.',
            ],
            'tags' => ['PHP 8', 'CodeIgniter 4', 'Tailwind CSS', 'Plesk & Cloudflare', 'Teknik SEO'],
        ],
        [
            'role' => 'Ar-Ge Laboratuvar Teknik Personeli',
            'company' => 'Porland Porselen',
            'location' => 'Bilecik',
            'period' => '2023 – Devam Ediyor',
            'type' => 'Tam Zamanlı',
            'current' => true,
            'bullets' => [
                'Hammadde analizi ve belirlenen teknik kriterlere uygun formülasyon/reçete geliştirme süreçlerini veri odaklı bir yaklaşımla yürütüyorum.',
                'Laboratuvar ve üretim ortamlarında prototip test senaryolarını uygulayarak süreç sapmalarında sistematik kök neden analizi ile kalıcı iyileştirme süreçlerine katkı sağlıyorum.',
                'Kalite standartları çerçevesinde test verilerinin kayıt altına alınması, teknik dokümantasyonu ve ilgili birimlere periyodik raporlamasını gerçekleştiriyorum.',
                'Kurumsal veri takibi ve operasyonel süreçlerin yönetiminde IBM AS/400 sistemini aktif olarak kullanıyorum.',
            ],
            'tags' => ['IBM AS/400', 'Kök Neden Analizi', 'Test Disiplini', 'Teknik Dokümantasyon'],
        ],
        [
            'role' => 'Web Geliştirici',
            'company' => 'PixelByte',
            'location' => 'Eskişehir (Uzaktan)',
            'period' => '2022 – 2025',
            'type' => 'Freelance / Proje Bazlı',
            'current' => false,
            'bullets' => [],
            'tags' => [],
        ],
    ],

    // Eğitim (Güncel CV ile Birebir)
    'education' => [
        [
            'school' => 'Manisa Celal Bayar Üniversitesi',
            'program' => 'Bilgisayar Programcılığı',
            'degree' => 'Ön Lisans — Mezun',
            'period' => '2021 – 2023',
            'detail' => 'Algoritmalar, Nesne Yönelimli Programlama (OOP), İlişkisel Veritabanı Sistemleri (SQL) ve Web Programlama temeli.',
        ],
        [
            'school' => 'Anadolu Üniversitesi (AÖF)',
            'program' => 'Çalışma Ekonomisi ve Endüstri İlişkileri',
            'degree' => 'Lisans — 3. Sınıf, Devam Ediyor',
            'period' => '2024 – Devam Ediyor',
            'detail' => '',
        ],
    ],

    // Hakkımda & Mühendislik Yaklaşımı
    'about' => [
        'paragraphs' => [
            'Bilgisayar Programcılığı eğitimimi Manisa Celal Bayar Üniversitesi\'nde tamamladıktan sonra, 2021\'den bu yana bağımsız olarak ve proje bazlı iş birlikleriyle gerçek kullanıma açık web uygulamaları ve backend sistemleri geliştiriyorum.',
            'Sadece arayüz kodlamakla sınırlı kalmayıp; veritabanı şeması tasarımı, CodeIgniter 4 MVC/servis mimarisi, CLI Spark kuyruk yapıları, PHPUnit otomatik testleri, GitHub Actions CI ve Plesk/Cloudflare canlı sunucu yönetimi dahil bir ürünün tüm teknik yaşam döngüsünde sorumluluk alıyorum.',
            'Eş zamanlı olarak Porland Porselen Ar-Ge Merkezi\'nde tam zamanlı sürdürdüğüm görev bana kurumsal iş disiplini, sistematik kök neden analizi, veri odaklı doğrulama ve IBM AS/400 gibi kurumsal sistemlerle çalışma alışkanlığı kazandırdı.',
        ],
        'principles' => [
            [
                'icon' => 'architecture',
                'title' => 'Temiz & Okunabilir Mimari',
                'desc' => 'Günü kurtaran karmaşık yamalar yerine; CodeIgniter 4 MVC, servis katmanı ve normalize MySQL şemalarıyla bakımı kolay sistemler kurarım.',
            ],
            [
                'icon' => 'verified',
                'title' => 'Test & Otomasyon Disiplini',
                'desc' => 'Kritik iş kurallarını PHPUnit birim/entegrasyon testleri ve GitHub Actions CI akışlarıyla doğrulayarak sürpriz hataları en aza indiririm.',
            ],
            [
                'icon' => 'cloud_done',
                'title' => 'Uçtan Uca Yayın Sorumluluğu',
                'desc' => 'Kod yazımından GitHub deployment, Plesk sunucu yapılandırması, Cloudflare DNS/SSL ve canlı takibe kadar sürecin tamamını yönetirim.',
            ],
            [
                'icon' => 'troubleshoot',
                'title' => 'Veri Odaklı Problem Çözme',
                'desc' => 'Kurumsal Ar-Ge kökeninden gelen kök neden analizi ve dokümantasyon disipliniyle belirsizlikleri sistemli şekilde çözerim.',
            ],
        ],
    ],

    // Sıkça Sorulan Sorular (Sade ve CV ile Uyumlu)
    'faq' => [
        [
            'q' => 'Ağırlıklı olarak hangi teknolojilerle çalışıyorsun?',
            'a' => 'Ana odağım PHP 8, CodeIgniter 4, MySQL/MariaDB, JavaScript (ES6+), Tailwind CSS ve REST/Telegram Bot API entegrasyonları. Test ve dağıtım tarafında PHPUnit, GitHub Actions CI, Plesk ve Cloudflare kullanıyorum.',
        ],
        [
            'q' => 'Tam zamanlı yazılım pozisyonlarına veya freelance projelere açık mısın?',
            'a' => 'Evet. PHP backend ve web geliştirme rollerinde uzaktan (remote) ve hibrit çalışma fırsatlarına açığım; aynı zamanda kurumsal web platformları ve özel otomasyon projeleri için proje bazlı iş birlikleri yürütüyorum.',
        ],
        [
            'q' => 'Bir web projesini veya backend sistemini nasıl teslim ediyorsun?',
            'a' => 'Önce teknik gereksinimleri ve veritabanı şemasını netleştiriyorum. Ardından sürüm kontrolü (Git) ve test adımlarıyla modüler geliştirme yapıp, sunucu/SSL/Cloudflare ayarları tamamlanmış ve yönetilebilir şekilde teslim ediyorum.',
        ],
        [
            'q' => 'Referans bilgilerine veya güncel CV\'ne nasıl ulaşabilirim?',
            'a' => 'Güncel özgeçmişimi bu sitedeki CV İndir butonundan indirebilirsiniz. Referanslar görüşme sürecinde istek üzerine paylaşılır.',
        ],
    ],
];
