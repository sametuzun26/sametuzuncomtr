<?php
/**
 * Header Bileşeni — Samet Uzun Portföy (Executive Engineering Light)
 * @var array $config
 */
?>
<!DOCTYPE html>
<html class="scroll-smooth" lang="<?= htmlspecialchars($config['site']['lang']) ?>">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0"/>
    <meta name="theme-color" content="#f8fafc"/>
    <meta name="color-scheme" content="light"/>
    <meta name="description" content="<?= htmlspecialchars($config['site']['description']) ?>"/>
    <meta name="keywords" content="<?= htmlspecialchars($config['site']['keywords'] ?? '') ?>"/>
    <meta name="author" content="<?= htmlspecialchars($config['site']['author']) ?>"/>
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1"/>
    <link rel="canonical" href="<?= htmlspecialchars($config['site']['canonical'] ?? $config['site']['url']) ?>/"/>
    <?php if (!empty($config['site']['google_verification'])): ?>
    <meta name="google-site-verification" content="<?= htmlspecialchars($config['site']['google_verification']) ?>"/>
    <?php endif; ?>
    <link rel="manifest" href="manifest.json"/>

    <!-- OpenGraph & Social Sharing Meta Tags -->
    <meta property="og:title" content="<?= htmlspecialchars($config['site']['title']) ?>"/>
    <meta property="og:description" content="<?= htmlspecialchars($config['site']['description']) ?>"/>
    <meta property="og:type" content="website"/>
    <meta property="og:url" content="<?= htmlspecialchars($config['site']['canonical'] ?? $config['site']['url']) ?>/"/>
    <meta property="og:site_name" content="<?= htmlspecialchars($config['profile']['brand']) ?>"/>
    <meta property="og:locale" content="tr_TR"/>
    <meta name="twitter:card" content="summary_large_image"/>
    <meta name="twitter:title" content="<?= htmlspecialchars($config['site']['title']) ?>"/>
    <meta name="twitter:description" content="<?= htmlspecialchars($config['site']['description']) ?>"/>

    <title><?= htmlspecialchars($config['site']['title']) ?></title>

    <!-- Structured Data (JSON-LD) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "Person",
          "@id": "<?= htmlspecialchars($config['site']['canonical'] ?? $config['site']['url']) ?>/#person",
          "name": "Samet Uzun",
          "alternateName": ["sametuzun26"],
          "url": "<?= htmlspecialchars($config['site']['canonical'] ?? $config['site']['url']) ?>/",
          "jobTitle": "PHP Backend Geliştirici",
          "description": "<?= htmlspecialchars($config['site']['description']) ?>",
          "address": {
            "@type": "PostalAddress",
            "addressLocality": "Bilecik",
            "addressCountry": "TR"
          },
          "alumniOf": [
            {
              "@type": "EducationalOrganization",
              "name": "Manisa Celal Bayar Üniversitesi",
              "department": "Bilgisayar Programcılığı"
            },
            {
              "@type": "EducationalOrganization",
              "name": "Anadolu Üniversitesi"
            }
          ],
          "knowsAbout": [
            "PHP 8",
            "CodeIgniter 4",
            "MySQL",
            "MariaDB",
            "JavaScript",
            "Tailwind CSS",
            "REST API",
            "Telegram Bot API",
            "Gemini API",
            "PHPUnit",
            "GitHub Actions",
            "Plesk",
            "Cloudflare",
            "IBM AS/400"
          ],
          "sameAs": <?= json_encode(array_values(array_filter([
              $config['contact']['github'] ?? '',
              $config['contact']['linkedin'] ?? ''
          ])), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
        },
        {
          "@type": "WebSite",
          "@id": "<?= htmlspecialchars($config['site']['canonical'] ?? $config['site']['url']) ?>/#website",
          "url": "<?= htmlspecialchars($config['site']['canonical'] ?? $config['site']['url']) ?>/",
          "name": "Samet Uzun — PHP Backend Geliştirici",
          "description": "<?= htmlspecialchars($config['site']['description']) ?>",
          "publisher": {
            "@id": "<?= htmlspecialchars($config['site']['canonical'] ?? $config['site']['url']) ?>/#person"
          },
          "inLanguage": "tr"
        }
      ]
    }
    </script>

    <!-- Google Fonts: Plus Jakarta Sans + Inter + JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ink: "#0f172a",
                        "ink-soft": "#334155",
                        muted: "#64748b",
                        canvas: "#f8fafc",
                        surface: "#ffffff",
                        line: "#e2e8f0",
                        brand: "#1e3a5f",
                        "brand-hover": "#162c49",
                        accent: "#2563eb",
                        "accent-soft": "#eff6ff",
                    },
                    fontFamily: {
                        sans: ["Inter", "system-ui", "-apple-system", "sans-serif"],
                        display: ["Plus Jakarta Sans", "Inter", "system-ui", "sans-serif"],
                        code: ["JetBrains Mono", "ui-monospace", "monospace"],
                    }
                }
            }
        };
    </script>

    <style>
        @layer base {
            html, body { margin: 0; padding: 0; }
        }

        /* Crisp Scrollbar */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #f8fafc; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; border: 2px solid #f8fafc; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        * { scrollbar-width: thin; scrollbar-color: #cbd5e1 #f8fafc; }

        /* Subtle Architectural Grid Pattern for Hero */
        .hero-grid {
            background-image:
                linear-gradient(to right, rgba(15, 23, 42, 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(15, 23, 42, 0.04) 1px, transparent 1px);
            background-size: 36px 36px;
        }

        /* Subtle Card Elevation */
        .card-pro {
            transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }
        .card-pro:hover {
            border-color: #cbd5e1;
            box-shadow: 0 12px 32px -12px rgba(15, 23, 42, 0.1);
            transform: translateY(-2px);
        }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-canvas font-sans text-ink antialiased min-h-screen flex flex-col justify-between overflow-x-clip selection:bg-accent/15 selection:text-brand">

<!-- Clean Sticky Top Navigation -->
<header class="sticky top-0 z-50 w-full bg-white/90 backdrop-blur-md border-b border-line">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">

        <!-- Brand Monogram + Name -->
        <a class="flex items-center gap-2.5 group shrink-0" href="#">
            <span class="w-8 h-8 rounded-lg bg-brand text-white flex items-center justify-center font-code text-xs font-bold tracking-tight group-hover:bg-accent transition-colors">
                <?= htmlspecialchars($config['profile']['monogram'] ?? 'SU') ?>
            </span>
            <div class="flex flex-col leading-none">
                <span class="font-display font-bold text-ink text-sm sm:text-base tracking-tight">
                    <?= htmlspecialchars($config['profile']['brand']) ?>
                </span>
                <span class="hidden sm:inline text-[11px] text-muted font-medium mt-0.5">
                    PHP Backend Geliştirici
                </span>
            </div>
        </a>

        <!-- Desktop Navigation -->
        <nav class="hidden md:flex items-center gap-1" aria-label="Ana Gezinme">
            <?php foreach ($config['nav'] as $item): ?>
                <a class="text-sm font-medium text-ink-soft hover:text-ink hover:bg-slate-100 px-3 py-1.5 rounded-lg transition-colors" href="<?= htmlspecialchars($item['href']) ?>">
                    <?= htmlspecialchars($item['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <!-- Actions -->
        <div class="flex items-center gap-2">
            <?php if (!empty($config['profile']['cv_url'])): ?>
                <a class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-ink bg-white hover:bg-slate-50 text-xs sm:text-sm font-semibold border border-slate-300 transition-colors shrink-0"
                   href="<?= htmlspecialchars($config['profile']['cv_url']) ?>"
                   target="_blank"
                   rel="noopener noreferrer"
                   title="Samet Uzun Güncel CV (PDF)">
                    <span class="material-symbols-outlined text-brand" style="font-size: 16px;">description</span>
                    <span>CV<span class="hidden sm:inline"> İndir</span></span>
                </a>
            <?php endif; ?>

            <a class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-brand hover:bg-brand-hover text-white text-xs sm:text-sm font-semibold transition-colors shrink-0"
               href="#contact-section">
                <span>İletişime Geç</span>
            </a>

            <!-- Mobile Menu Toggle -->
            <button type="button"
                    id="mobile-menu-btn"
                    class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 text-ink-soft hover:text-ink hover:bg-slate-100 transition-colors"
                    aria-label="Menüyü Aç"
                    aria-expanded="false">
                <span class="material-symbols-outlined" style="font-size: 20px;">menu</span>
            </button>
        </div>
    </div>

    <!-- Mobile Dropdown Navigation -->
    <div id="mobile-menu" class="hidden md:hidden border-t border-line bg-white px-4 py-3 space-y-1">
        <?php foreach ($config['nav'] as $item): ?>
            <a class="mobile-nav-link block px-3 py-2 rounded-lg text-sm font-medium text-ink-soft hover:text-ink hover:bg-slate-50 transition-colors" href="<?= htmlspecialchars($item['href']) ?>">
                <?= htmlspecialchars($item['label']) ?>
            </a>
        <?php endforeach; ?>
        <div class="pt-2 mt-2 border-t border-slate-100 flex items-center gap-2">
            <a href="<?= htmlspecialchars($config['contact']['github']) ?>" target="_blank" rel="noopener noreferrer" class="flex-1 text-center px-3 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-ink-soft hover:text-ink">GitHub</a>
            <a href="<?= htmlspecialchars($config['contact']['linkedin']) ?>" target="_blank" rel="noopener noreferrer" class="flex-1 text-center px-3 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-ink-soft hover:text-ink">LinkedIn</a>
        </div>
    </div>
</header>

<main class="w-full flex-1">
