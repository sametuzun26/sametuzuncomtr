<?php
$config = require_once __DIR__ . '/config.php';
include __DIR__ . '/includes/header.php';
?>

<div class="flex flex-col w-full">

    <!-- 1. HERO SECTION (Executive Split Engineering Hero) -->
    <section class="relative border-b border-line bg-white overflow-hidden">
        <div class="absolute inset-0 hero-grid opacity-70 pointer-events-none" aria-hidden="true"></div>
        <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-white to-transparent pointer-events-none" aria-hidden="true"></div>

        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-14 lg:pt-16 lg:pb-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                <!-- Left Column: Positioning & Actions -->
                <div class="lg:col-span-7 min-w-0 space-y-6">
                    <div class="inline-flex flex-wrap items-center gap-x-2 gap-y-1 max-w-full px-3 py-1.5 rounded-md bg-slate-100 border border-slate-200 text-xs font-medium text-ink-soft">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                        <span><?= htmlspecialchars($config['profile']['role']) ?></span>
                        <span class="text-slate-300 hidden sm:inline">|</span>
                        <span class="text-brand font-semibold">Uzaktan / Hibrit</span>
                    </div>

                    <h1 class="font-display text-3xl sm:text-4xl lg:text-[46px] font-extrabold text-ink leading-[1.14] tracking-tight">
                        <?= htmlspecialchars($config['profile']['headline']) ?>
                    </h1>

                    <p class="text-base sm:text-[17px] text-ink-soft leading-relaxed max-w-2xl">
                        <?= htmlspecialchars($config['profile']['bio']) ?>
                    </p>

                    <!-- Primary CTAs -->
                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="#work-section" class="inline-flex items-center gap-2 px-5 py-3 rounded-lg bg-brand hover:bg-brand-hover text-white text-sm font-semibold transition-colors shadow-sm">
                            <span>Projeleri İncele</span>
                            <span class="material-symbols-outlined" style="font-size: 18px;">arrow_downward</span>
                        </a>

                        <?php if (!empty($config['profile']['cv_url'])): ?>
                            <a href="<?= htmlspecialchars($config['profile']['cv_url']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-5 py-3 rounded-lg bg-white hover:bg-slate-50 text-ink text-sm font-semibold border border-slate-300 transition-colors">
                                <span class="material-symbols-outlined text-brand" style="font-size: 18px;">description</span>
                                <span>CV İndir (PDF)</span>
                            </a>
                        <?php endif; ?>

                        <a href="#contact-section" class="inline-flex items-center gap-1.5 px-4 py-3 rounded-lg text-ink-soft hover:text-ink hover:bg-slate-100 text-sm font-semibold transition-colors">
                            <span>İletişime Geç</span>
                            <span class="material-symbols-outlined" style="font-size: 17px;">arrow_forward</span>
                        </a>
                    </div>

                    <!-- Direct Profile Links -->
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 pt-3 border-t border-slate-100 text-xs sm:text-sm text-muted">
                        <a href="<?= htmlspecialchars($config['contact']['github']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 hover:text-ink transition-colors font-medium">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/></svg>
                            <span>github.com/sametuzun26</span>
                        </a>
                        <a href="<?= htmlspecialchars($config['contact']['linkedin']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 hover:text-ink transition-colors font-medium">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                            <span>linkedin.com/in/sametuzun26</span>
                        </a>
                        <button type="button" data-copy="<?= htmlspecialchars($config['contact']['email']) ?>" class="inline-flex items-center gap-1.5 hover:text-ink transition-colors font-medium" title="E-posta adresini kopyala">
                            <span class="material-symbols-outlined" style="font-size: 16px;">mail</span>
                            <span><?= htmlspecialchars($config['contact']['email']) ?></span>
                        </button>
                    </div>
                </div>

                <!-- Right Column: Clean Engineering Profile Terminal Card -->
                <div class="lg:col-span-5 min-w-0">
                    <div class="rounded-2xl bg-ink border border-slate-800 shadow-xl overflow-hidden text-slate-200">
                        <!-- Top Bar -->
                        <div class="px-4 py-3 bg-slate-900/90 border-b border-slate-800 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5 shrink-0">
                                <span class="w-2.5 h-2.5 rounded-full bg-slate-600"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-slate-600"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-slate-600"></span>
                            </div>
                            <span class="font-code text-[11px] text-slate-400 truncate">sametuzun.com.tr/profile.json</span>
                            <button type="button" id="copy-profile-btn" class="text-slate-400 hover:text-white transition-colors p-1 rounded hover:bg-slate-800 shrink-0" title="Profili kopyala">
                                <span class="material-symbols-outlined" style="font-size: 16px;">content_copy</span>
                            </button>
                        </div>

                        <!-- Structured Code Summary -->
                        <div class="p-4 sm:p-5 font-code text-[11px] sm:text-xs leading-relaxed space-y-1 overflow-x-auto">
                            <p class="text-slate-500">// Teknik Profil Özeti</p>
                            <p><span class="text-slate-400">{</span></p>
                            <p class="pl-3 sm:pl-4"><span class="text-sky-300">"role"</span>: <span class="text-emerald-300">"PHP Backend Geliştirici"</span>,</p>
                            <p class="pl-3 sm:pl-4"><span class="text-sky-300">"backend"</span>: [<span class="text-amber-200">"PHP 8"</span>, <span class="text-amber-200">"CodeIgniter 4"</span>, <span class="text-amber-200">"MySQL"</span>],</p>
                            <p class="pl-3 sm:pl-4"><span class="text-sky-300">"frontend"</span>: [<span class="text-amber-200">"JavaScript"</span>, <span class="text-amber-200">"Tailwind CSS"</span>],</p>
                            <p class="pl-3 sm:pl-4"><span class="text-sky-300">"quality"</span>: [<span class="text-amber-200">"PHPUnit"</span>, <span class="text-amber-200">"GitHub Actions CI"</span>],</p>
                            <p class="pl-3 sm:pl-4"><span class="text-sky-300">"infra"</span>: [<span class="text-amber-200">"Plesk"</span>, <span class="text-amber-200">"Cloudflare"</span>, <span class="text-amber-200">"Git"</span>],</p>
                            <p class="pl-3 sm:pl-4"><span class="text-sky-300">"enterprise"</span>: <span class="text-emerald-300">"Porland Ar-Ge (3 Yıl, IBM AS/400)"</span>,</p>
                            <p class="pl-3 sm:pl-4"><span class="text-sky-300">"education"</span>: <span class="text-emerald-300">"MCBÜ Bilgisayar • AÖF (3. Sınıf)"</span></p>
                            <p><span class="text-slate-400">}</span></p>
                        </div>

                        <!-- Active Systems Footer Strip -->
                        <div class="px-5 py-3.5 bg-slate-900/70 border-t border-slate-800 flex flex-wrap items-center justify-between gap-2 text-[11px] font-code">
                            <span class="text-slate-400">Aktif Sistemler:</span>
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="https://t.me/kamutakip_bot" target="_blank" rel="noopener noreferrer" class="text-emerald-400 hover:underline">@kamutakip_bot</a>
                                <span class="text-slate-600">&bull;</span>
                                <a href="https://yazariz.com" target="_blank" rel="noopener noreferrer" class="text-sky-300 hover:underline">yazariz.com</a>
                                <span class="text-slate-600">&bull;</span>
                                <a href="https://polatliankatur.com" target="_blank" rel="noopener noreferrer" class="text-sky-300 hover:underline">ankatur</a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Factual Credentials Strip -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-12 pt-8 border-t border-slate-200/80">
                <?php foreach ($config['credentials'] as $cred): ?>
                    <div class="p-4 rounded-xl bg-canvas border border-line">
                        <div class="font-display text-xl sm:text-2xl font-extrabold text-brand tracking-tight">
                            <?= htmlspecialchars($cred['value']) ?>
                        </div>
                        <div class="text-xs sm:text-sm font-semibold text-ink mt-1">
                            <?= htmlspecialchars($cred['label']) ?>
                        </div>
                        <div class="text-xs text-muted mt-0.5">
                            <?= htmlspecialchars($cred['detail']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 2. ÖNE ÇIKAN PROJELER (CV Vitrini ile Birebir Sıralama) -->
    <section class="py-16 sm:py-24 scroll-mt-16" id="work-section">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Section Header + Filter Tabs -->
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
                <div class="max-w-xl">
                    <span class="font-code text-xs font-semibold text-brand uppercase tracking-wider">Üretim &amp; Vaka Analizleri</span>
                    <h2 class="font-display text-2xl sm:text-3xl lg:text-4xl font-extrabold text-ink tracking-tight mt-1.5">
                        Öne Çıkan Projeler
                    </h2>
                    <p class="text-sm sm:text-base text-ink-soft mt-2 leading-relaxed">
                        Veritabanı tasarımından sunucu, Cloudflare, test ve dağıtım süreçlerine kadar geliştirdiğim canlı web platformları ve otomasyon sistemleri.
                    </p>
                </div>

                <!-- Category Filters -->
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <button type="button" class="filter-tab shrink-0 px-3.5 py-2 rounded-lg text-xs font-semibold border bg-brand text-white border-brand transition-colors" data-filter="all">
                        Tümü (<?= count($config['projects']) ?>)
                    </button>
                    <button type="button" class="filter-tab shrink-0 px-3.5 py-2 rounded-lg text-xs font-semibold border bg-white text-ink-soft border-slate-200 hover:border-slate-300 hover:text-ink transition-colors" data-filter="backend">
                        Backend &amp; Otomasyon
                    </button>
                    <button type="button" class="filter-tab shrink-0 px-3.5 py-2 rounded-lg text-xs font-semibold border bg-white text-ink-soft border-slate-200 hover:border-slate-300 hover:text-ink transition-colors" data-filter="platform">
                        Web Platformları
                    </button>
                </div>
            </div>

            <!-- 2-Column Symmetrical Flagship Project Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <?php foreach ($config['projects'] as $project):
                    $projectJson = htmlspecialchars(json_encode($project, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
                    $statusClasses = match ($project['status_tone'] ?? 'slate') {
                        'emerald' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'amber'   => 'bg-amber-50 text-amber-800 border-amber-200',
                        default   => 'bg-slate-100 text-slate-700 border-slate-200',
                    };
                    $dotClass = match ($project['status_tone'] ?? 'slate') {
                        'emerald' => 'bg-emerald-500',
                        'amber'   => 'bg-amber-500',
                        default   => 'bg-slate-500',
                    };
                ?>
                    <article class="project-card bg-white rounded-2xl border border-line overflow-hidden flex flex-col justify-between card-pro"
                             data-category="<?= htmlspecialchars($project['category']) ?>">

                        <div>
                            <!-- Bespoke Technical / System Preview Header -->
                            <div class="bg-ink text-slate-200 p-5 border-b border-slate-800">
                                <div class="flex items-center justify-between gap-2 pb-3 mb-3.5 border-b border-slate-800">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="w-2 h-2 rounded-full <?= $dotClass ?> shrink-0"></span>
                                        <span class="font-code text-xs text-slate-300 truncate"><?= htmlspecialchars($project['domain_label']) ?></span>
                                    </div>
                                    <span class="font-code text-[10px] font-semibold tracking-wider text-sky-300 bg-slate-800/90 border border-slate-700 px-2 py-0.5 rounded shrink-0">
                                        <?= htmlspecialchars($project['preview']['badge'] ?? '') ?>
                                    </span>
                                </div>

                                <?php if (($project['preview']['type'] ?? '') === 'pipeline'): ?>
                                    <div class="space-y-2">
                                        <?php foreach ($project['preview']['steps'] as $step): ?>
                                            <div class="flex items-center justify-between gap-3 px-3 py-2 rounded-lg bg-slate-900/90 border border-slate-800">
                                                <div class="flex items-center gap-2.5 min-w-0">
                                                    <span class="font-code text-[10px] font-bold text-sky-300 bg-sky-500/10 border border-sky-500/20 px-1.5 py-0.5 rounded shrink-0"><?= htmlspecialchars($step['code']) ?></span>
                                                    <span class="text-xs font-semibold text-white truncate"><?= htmlspecialchars($step['title']) ?></span>
                                                </div>
                                                <span class="font-code text-[10px] text-slate-400 truncate hidden sm:inline"><?= htmlspecialchars($step['meta']) ?></span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="grid grid-cols-2 gap-2">
                                        <?php foreach ($project['preview']['modules'] as $mod): ?>
                                            <div class="px-3 py-2 rounded-lg bg-slate-900/90 border border-slate-800">
                                                <div class="text-[11px] font-semibold text-white truncate"><?= htmlspecialchars($mod['label']) ?></div>
                                                <div class="text-[10px] text-slate-400 mt-0.5 line-clamp-1"><?= htmlspecialchars($mod['desc']) ?></div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Project Body -->
                            <div class="p-6 space-y-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="font-code text-[11px] font-semibold text-brand uppercase tracking-wider">
                                        <?= htmlspecialchars($project['category_label']) ?>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold border <?= $statusClasses ?>">
                                        <span class="w-1.5 h-1.5 rounded-full <?= $dotClass ?>"></span>
                                        <span><?= htmlspecialchars($project['status']) ?></span>
                                    </span>
                                </div>

                                <h3 class="font-display text-lg sm:text-xl font-bold text-ink leading-snug">
                                    <?= htmlspecialchars($project['title']) ?>
                                </h3>

                                <p class="text-sm text-ink-soft leading-relaxed">
                                    <?= htmlspecialchars($project['desc']) ?>
                                </p>

                                <!-- Key Specs -->
                                <div class="grid grid-cols-3 gap-2 pt-1">
                                    <?php foreach ($project['metrics'] as $metric): ?>
                                        <div class="p-2.5 rounded-lg bg-canvas border border-line">
                                            <span class="font-code text-[9px] text-muted font-semibold uppercase block truncate"><?= htmlspecialchars($metric['label']) ?></span>
                                            <span class="text-xs font-bold text-ink block truncate mt-0.5"><?= htmlspecialchars($metric['val']) ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <!-- Stack Tags -->
                                <div class="flex flex-wrap gap-1.5 pt-1">
                                    <?php foreach ($project['tags'] as $tag): ?>
                                        <span class="px-2.5 py-1 rounded-md bg-slate-100 text-ink-soft font-code text-[11px] font-medium">
                                            <?= htmlspecialchars($tag) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Card Actions Footer -->
                        <div class="px-6 py-4 bg-canvas border-t border-line flex flex-wrap items-center justify-between gap-3">
                            <button type="button"
                                    onclick="openProjectModal(<?= $projectJson ?>)"
                                    class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-brand hover:text-accent transition-colors">
                                <span>Teknik Detayları Gör</span>
                                <span class="material-symbols-outlined" style="font-size: 16px;">open_in_new</span>
                            </button>

                            <?php if (!empty($project['demo_url']) && $project['demo_url'] !== '#'): ?>
                                <a href="<?= htmlspecialchars($project['demo_url']) ?>"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-white hover:bg-slate-100 text-ink text-xs font-semibold border border-slate-300 transition-colors">
                                    <span><?= htmlspecialchars($project['demo_label'] ?? 'Canlı İncele') ?></span>
                                    <span class="material-symbols-outlined" style="font-size: 14px;">arrow_outward</span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- Compact Portfolio Self-Reference Strip -->
            <div class="mt-6 p-4 sm:p-5 rounded-xl bg-white border border-line flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-start sm:items-center gap-3">
                    <span class="w-9 h-9 rounded-lg bg-slate-100 border border-slate-200 text-brand flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined" style="font-size: 18px;">language</span>
                    </span>
                    <div>
                        <div class="text-sm font-bold text-ink">sametuzun.com.tr — Kişisel Portföy Web Sitesi <span class="text-xs font-medium text-emerald-700 ml-1">(Yayında)</span></div>
                        <p class="text-xs text-ink-soft mt-0.5">PHP 8, Tailwind CSS, JavaScript ve teknik SEO prensipleriyle geliştirilmiş hafif kişisel web uygulaması.</p>
                    </div>
                </div>
                <a href="<?= htmlspecialchars($config['contact']['github']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand hover:text-accent shrink-0">
                    <span>GitHub Profilini İncele</span>
                    <span class="material-symbols-outlined" style="font-size: 15px;">arrow_outward</span>
                </a>
            </div>

        </div>
    </section>

    <!-- 3. TEKNİK YETKİNLİKLER (CV ile 1:1 Mühendislik Matrisi) -->
    <section class="py-16 sm:py-24 bg-white border-y border-line scroll-mt-16" id="skills-section">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-10">
                <span class="font-code text-xs font-semibold text-brand uppercase tracking-wider">Teknoloji Yığını</span>
                <h2 class="font-display text-2xl sm:text-3xl lg:text-4xl font-extrabold text-ink tracking-tight mt-1.5">
                    Teknik Yetkinlikler
                </h2>
                <p class="text-sm sm:text-base text-ink-soft mt-2 leading-relaxed">
                    Canlı projelerimde aktif olarak kullandığım backend, frontend, test/CI altyapısı ve kurumsal süreç araçları.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php foreach ($config['skill_groups'] as $group): ?>
                    <div class="p-6 rounded-2xl bg-canvas border border-line card-pro flex flex-col justify-between">
                        <div>
                            <div class="flex items-start gap-3.5 mb-4">
                                <span class="w-10 h-10 rounded-xl bg-white border border-slate-200 text-brand flex items-center justify-center shrink-0 shadow-xs">
                                    <span class="material-symbols-outlined" style="font-size: 20px;"><?= htmlspecialchars($group['icon']) ?></span>
                                </span>
                                <div>
                                    <h3 class="font-display text-base sm:text-lg font-bold text-ink"><?= htmlspecialchars($group['title']) ?></h3>
                                    <p class="text-xs text-muted mt-0.5"><?= htmlspecialchars($group['subtitle']) ?></p>
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-2 pt-2">
                                <?php foreach ($group['items'] as $item): ?>
                                    <span class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs font-medium text-ink-soft">
                                        <?= htmlspecialchars($item) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 4. İŞ DENEYİMİ, EĞİTİM & REFERANSLAR (CV ile %100 Senkron) -->
    <section class="py-16 sm:py-24 scroll-mt-16" id="experience-section">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-10">
                <span class="font-code text-xs font-semibold text-brand uppercase tracking-wider">Kariyer &amp; Akademik Temel</span>
                <h2 class="font-display text-2xl sm:text-3xl lg:text-4xl font-extrabold text-ink tracking-tight mt-1.5">
                    İş Deneyimi ve Eğitim
                </h2>
                <p class="text-sm sm:text-base text-ink-soft mt-2 leading-relaxed">
                    2021’den bu yana freelance web geliştirme deneyimi ve Porland Ar-Ge’den gelen test disiplini.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- Left 7 Cols: Experience Timeline -->
                <div class="lg:col-span-7 min-w-0 space-y-5">
                    <?php foreach ($config['experience'] as $exp): ?>
                        <article class="p-6 rounded-2xl bg-white border border-line card-pro">
                            <div class="flex flex-wrap items-start justify-between gap-2 pb-3 border-b border-slate-100">
                                <div>
                                    <h3 class="font-display text-base sm:text-lg font-bold text-ink">
                                        <?= htmlspecialchars($exp['role']) ?>
                                    </h3>
                                    <p class="text-xs sm:text-sm text-ink-soft mt-0.5">
                                        <strong class="text-ink font-semibold"><?= htmlspecialchars($exp['company']) ?></strong>
                                        <span class="text-slate-300 mx-1.5">&bull;</span>
                                        <span><?= htmlspecialchars($exp['location']) ?></span>
                                    </p>
                                </div>
                                <div class="text-left sm:text-right shrink-0">
                                    <span class="inline-block font-code text-xs font-semibold px-2.5 py-1 rounded-md <?= !empty($exp['current']) ? 'bg-accent-soft text-brand border border-blue-200/70' : 'bg-slate-100 text-ink-soft' ?>">
                                        <?= htmlspecialchars($exp['period']) ?>
                                    </span>
                                    <div class="text-[11px] text-muted font-medium mt-1"><?= htmlspecialchars($exp['type']) ?></div>
                                </div>
                            </div>

                            <?php if (!empty($exp['bullets'])): ?>
                            <ul class="mt-4 space-y-2 text-xs sm:text-sm text-ink-soft leading-relaxed list-disc pl-5">
                                <?php foreach ($exp['bullets'] as $bullet): ?>
                                    <li><?= htmlspecialchars($bullet) ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <?php endif; ?>

                            <?php if (!empty($exp['tags'])): ?>
                                <div class="flex flex-wrap gap-1.5 mt-4 pt-3.5 border-t border-slate-100">
                                    <?php foreach ($exp['tags'] as $tag): ?>
                                        <span class="px-2.5 py-0.5 rounded-md bg-slate-100 text-ink-soft font-code text-[11px] font-medium">
                                            <?= htmlspecialchars($tag) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>

                <!-- Right 5 Cols: Education + References + CV Download -->
                <div class="lg:col-span-5 min-w-0 space-y-5">

                    <!-- Education Card -->
                    <div class="p-6 rounded-2xl bg-white border border-line">
                        <div class="flex items-center gap-2.5 mb-4">
                            <span class="material-symbols-outlined text-brand" style="font-size: 20px;">school</span>
                            <h3 class="font-display text-base font-bold text-ink">Eğitim</h3>
                        </div>

                        <div class="space-y-4">
                            <?php foreach ($config['education'] as $edu): ?>
                                <div class="pb-4 border-b border-slate-100 last:pb-0 last:border-b-0">
                                    <div class="flex items-start justify-between gap-2">
                                        <h4 class="text-sm font-bold text-ink"><?= htmlspecialchars($edu['school']) ?></h4>
                                        <span class="font-code text-[11px] font-semibold text-muted shrink-0"><?= htmlspecialchars($edu['period']) ?></span>
                                    </div>
                                    <p class="text-xs sm:text-sm font-medium text-brand mt-0.5">
                                        <?= htmlspecialchars($edu['program']) ?> <span class="text-muted font-normal">(<?= htmlspecialchars($edu['degree']) ?>)</span>
                                    </p>
                                    <?php if (!empty($edu['detail'])): ?>
                                        <p class="text-xs text-ink-soft mt-1.5 leading-relaxed"><?= htmlspecialchars($edu['detail']) ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>


                    <!-- Resume Download Card -->
                    <?php if (!empty($config['profile']['cv_url'])): ?>
                        <div class="p-6 rounded-2xl bg-ink text-white border border-slate-800 space-y-3.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-code text-[11px] font-semibold text-sky-300 uppercase tracking-wider">Özgeçmiş (PDF)</span>
                                <span class="font-code text-[11px] text-slate-400">Askerlik: <?= htmlspecialchars($config['site']['military']) ?></span>
                            </div>
                            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                                Seçili projelerimi, teknik yetkinliklerimi ve deneyimimi içeren PDF özgeçmişimi indirebilirsiniz.
                            </p>
                            <a href="<?= htmlspecialchars($config['profile']['cv_url']) ?>" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-white hover:bg-slate-100 text-ink text-xs sm:text-sm font-semibold transition-colors">
                                <span class="material-symbols-outlined text-brand" style="font-size: 18px;">download</span>
                                <span>Güncel CV'yi İndir (PDF)</span>
                            </a>
                        </div>
                    <?php endif; ?>

                </div>

            </div>
        </div>
    </section>

    <!-- 5. HAKKIMDA & MÜHENDİSLİK YAKLAŞIMIM -->
    <section class="py-16 sm:py-24 bg-white border-y border-line scroll-mt-16" id="about-section">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

                <!-- Left: Story -->
                <div class="lg:col-span-6 min-w-0 space-y-5">
                    <div>
                        <span class="font-code text-xs font-semibold text-brand uppercase tracking-wider">Hakkımda</span>
                        <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-ink tracking-tight mt-1.5">
                            Kurumsal Disiplin ile Pratik Yazılım Mühendisliği
                        </h2>
                    </div>

                    <div class="space-y-4 text-sm sm:text-base text-ink-soft leading-relaxed">
                        <?php foreach ($config['about']['paragraphs'] as $para): ?>
                            <p><?= htmlspecialchars($para) ?></p>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Right: 4 Engineering Principles -->
                <div class="lg:col-span-6 min-w-0 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?php foreach ($config['about']['principles'] as $item): ?>
                        <div class="p-5 rounded-xl bg-canvas border border-line">
                            <span class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-brand flex items-center justify-center mb-3">
                                <span class="material-symbols-outlined" style="font-size: 20px;"><?= htmlspecialchars($item['icon']) ?></span>
                            </span>
                            <h3 class="font-display text-sm sm:text-base font-bold text-ink"><?= htmlspecialchars($item['title']) ?></h3>
                            <p class="text-xs sm:text-sm text-ink-soft mt-1.5 leading-relaxed"><?= htmlspecialchars($item['desc']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>
    </section>

    <!-- 6. SIKÇA SORULAN SORULAR -->
    <section class="py-16 sm:py-20" id="faq-section">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-xl mx-auto mb-10">
                <span class="font-code text-xs font-semibold text-brand uppercase tracking-wider">S.S.S.</span>
                <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-ink tracking-tight mt-1.5">
                    Sıkça Sorulan Sorular
                </h2>
            </div>

            <div class="space-y-3">
                <?php foreach ($config['faq'] as $index => $item): ?>
                    <div class="bg-white rounded-xl border border-line overflow-hidden">
                        <button type="button" class="faq-toggle w-full px-5 py-4 text-left flex items-center justify-between gap-4 font-semibold text-sm sm:text-base text-ink hover:text-brand transition-colors" data-target="faq-<?= $index ?>">
                            <span><?= htmlspecialchars($item['q']) ?></span>
                            <span class="faq-icon material-symbols-outlined text-muted transition-transform duration-200 shrink-0" style="font-size: 20px;">expand_more</span>
                        </button>
                        <div id="faq-<?= $index ?>" class="faq-content hidden px-5 pb-4 pt-1 text-xs sm:text-sm text-ink-soft leading-relaxed border-t border-slate-100">
                            <?= htmlspecialchars($item['a']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 7. İLETİŞİM (Form + Doğrudan İletişim Kanalları) -->
    <section class="py-16 sm:py-24 bg-white border-t border-line scroll-mt-16" id="contact-section">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- Left 5 Cols: Direct Info -->
                <div class="lg:col-span-5 min-w-0 space-y-6">
                    <div>
                        <span class="font-code text-xs font-semibold text-brand uppercase tracking-wider">İletişim</span>
                        <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-ink tracking-tight mt-1.5">
                            Görüşelim
                        </h2>
                        <p class="text-sm sm:text-base text-ink-soft mt-2 leading-relaxed">
                            PHP backend ve web geliştirme pozisyonları, teknik görüşmeler ya da yeni web projeleri için doğrudan ulaşabilirsiniz.
                        </p>
                    </div>

                    <div class="p-5 rounded-2xl bg-canvas border border-line space-y-3.5 text-sm">
                        <div class="flex items-center justify-between gap-3 pb-3 border-b border-slate-200/70">
                            <span class="text-xs font-medium text-muted">E-Posta</span>
                            <button type="button" data-copy="<?= htmlspecialchars($config['contact']['email']) ?>" class="font-semibold text-brand hover:underline text-xs sm:text-sm" title="Kopyala">
                                <?= htmlspecialchars($config['contact']['email']) ?>
                            </button>
                        </div>
                        <div class="flex items-center justify-between gap-3 pb-3 border-b border-slate-200/70">
                            <span class="text-xs font-medium text-muted">Telefon</span>
                            <a href="tel:<?= preg_replace('/[^0-9+]/', '', $config['contact']['phone']) ?>" class="font-semibold text-ink hover:text-brand transition-colors text-xs sm:text-sm">
                                <?= htmlspecialchars($config['contact']['phone']) ?>
                            </a>
                        </div>
                        <div class="flex items-center justify-between gap-3 pb-3 border-b border-slate-200/70">
                            <span class="text-xs font-medium text-muted">LinkedIn</span>
                            <a href="<?= htmlspecialchars($config['contact']['linkedin']) ?>" target="_blank" rel="noopener noreferrer" class="font-semibold text-ink hover:text-brand transition-colors text-xs sm:text-sm">
                                linkedin.com/in/sametuzun26
                            </a>
                        </div>
                        <div class="flex items-center justify-between gap-3 pb-3 border-b border-slate-200/70">
                            <span class="text-xs font-medium text-muted">GitHub</span>
                            <a href="<?= htmlspecialchars($config['contact']['github']) ?>" target="_blank" rel="noopener noreferrer" class="font-semibold text-ink hover:text-brand transition-colors text-xs sm:text-sm">
                                github.com/sametuzun26
                            </a>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-xs font-medium text-muted">Konum</span>
                            <span class="font-semibold text-ink text-xs sm:text-sm"><?= htmlspecialchars($config['site']['location']) ?></span>
                        </div>
                    </div>

                    <?php if (!empty($config['contact']['whatsapp'])):
                        $waTarget = ltrim($config['contact']['whatsapp'], '@');
                        $waUrl = 'https://wa.me/' . rawurlencode($waTarget) . '?text=' . urlencode($config['contact']['whatsapp_msg']);
                    ?>
                        <a href="<?= htmlspecialchars($waUrl) ?>" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition-colors">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                            <span>WhatsApp Üzerinden Yaz</span>
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Right 7 Cols: Contact Form -->
                <div class="lg:col-span-7 min-w-0 p-6 sm:p-8 rounded-2xl bg-canvas border border-line">
                    <form class="space-y-5" id="project-engagement-form">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-ink mb-1.5" for="client-name">Ad Soyad *</label>
                                <input class="w-full bg-white border border-slate-300 px-3.5 py-2.5 rounded-lg text-ink text-sm focus:outline-none focus:ring-2 focus:ring-brand/20 focus:border-brand transition-colors" id="client-name" name="name" placeholder="Örn: Ahmet Yılmaz" required type="text"/>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-ink mb-1.5" for="client-email">E-Posta Adresi *</label>
                                <input class="w-full bg-white border border-slate-300 px-3.5 py-2.5 rounded-lg text-ink text-sm focus:outline-none focus:ring-2 focus:ring-brand/20 focus:border-brand transition-colors" id="client-email" name="email" placeholder="ornek@firma.com" required type="email"/>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-ink mb-1.5">Konu</label>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                                <label class="flex items-center gap-2 bg-white border border-slate-300 px-3 py-2.5 rounded-lg cursor-pointer hover:border-brand transition-colors">
                                    <input checked class="accent-brand" name="scope" type="radio" value="İş / Ekip Görüşmesi"/>
                                    <span class="text-xs font-semibold text-ink">İş / Ekip Görüşmesi</span>
                                </label>
                                <label class="flex items-center gap-2 bg-white border border-slate-300 px-3 py-2.5 rounded-lg cursor-pointer hover:border-brand transition-colors">
                                    <input class="accent-brand" name="scope" type="radio" value="Yeni Web / Backend Projesi"/>
                                    <span class="text-xs font-semibold text-ink">Web / Backend Projesi</span>
                                </label>
                                <label class="flex items-center gap-2 bg-white border border-slate-300 px-3 py-2.5 rounded-lg cursor-pointer hover:border-brand transition-colors">
                                    <input class="accent-brand" name="scope" type="radio" value="Teknik Danışmanlık / Diğer"/>
                                    <span class="text-xs font-semibold text-ink">Diğer</span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-ink mb-1.5" for="project-notes">Mesajınız *</label>
                            <textarea class="w-full bg-white border border-slate-300 px-3.5 py-2.5 rounded-lg text-ink text-sm focus:outline-none focus:ring-2 focus:ring-brand/20 focus:border-brand transition-colors" id="project-notes" name="notes" placeholder="Pozisyon detaylarını, proje kapsamını veya görüşmek istediğiniz konuyu kısaca yazabilirsiniz..." required rows="4"></textarea>
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                            <span class="text-xs text-muted">Mesajınız doğrudan e-posta ve gelen kutuma iletilir.</span>
                            <button id="submit-form-btn" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-lg bg-brand hover:bg-brand-hover text-white text-sm font-semibold transition-colors" type="submit">
                                <span>Mesajı Gönder</span>
                                <span class="material-symbols-outlined" style="font-size: 16px;">arrow_forward</span>
                            </button>
                        </div>

                        <div class="hidden" id="form-feedback">
                            <span class="material-symbols-outlined" style="font-size: 18px;">info</span>
                            <span id="feedback-text"></span>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </section>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
