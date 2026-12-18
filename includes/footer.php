<?php
/**
 * Footer & Etkileşim Bileşeni — Samet Uzun Portföy
 * @var array $config
 */
?>
</main>

<!-- Executive Minimal Dark Footer -->
<footer class="w-full bg-ink text-slate-300 border-t border-slate-800 mt-auto" id="footer">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 pb-10 border-b border-slate-800/80">

            <!-- Brand & Positioning -->
            <div class="space-y-3.5 lg:col-span-2">
                <a class="inline-flex items-center gap-2.5 group" href="#">
                    <span class="w-8 h-8 rounded-lg bg-slate-800 border border-slate-700 text-white flex items-center justify-center font-code text-xs font-bold">
                        <?= htmlspecialchars($config['profile']['monogram'] ?? 'SU') ?>
                    </span>
                    <span class="font-display font-bold text-white text-base tracking-tight">
                        <?= htmlspecialchars($config['profile']['brand']) ?>
                    </span>
                </a>
                <p class="text-sm text-slate-400 leading-relaxed max-w-md">
                    PHP 8, CodeIgniter 4 ve MySQL/MariaDB odağında canlı web platformları, yönetim panelleri ve kuyruk tabanlı otomasyon sistemleri geliştiren yazılım geliştirici.
                </p>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-medium">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    <span><?= htmlspecialchars($config['site']['status_badge']) ?></span>
                </div>
            </div>

            <!-- Navigation -->
            <div>
                <h4 class="text-xs font-code font-semibold text-slate-200 uppercase tracking-wider mb-3.5">Bölümler</h4>
                <ul class="space-y-2 text-sm text-slate-400">
                    <?php foreach ($config['nav'] as $item): ?>
                        <li>
                            <a class="hover:text-white transition-colors" href="<?= htmlspecialchars($item['href']) ?>">
                                <?= htmlspecialchars($item['label']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <?php if (!empty($config['profile']['cv_url'])): ?>
                        <li>
                            <a class="hover:text-white transition-colors" href="<?= htmlspecialchars($config['profile']['cv_url']) ?>" target="_blank" rel="noopener noreferrer">
                                Özgeçmiş (PDF)
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Professional Profiles & Contact -->
            <div>
                <h4 class="text-xs font-code font-semibold text-slate-200 uppercase tracking-wider mb-3.5">Bağlantılar</h4>
                <ul class="space-y-2.5 text-sm text-slate-400">
                    <?php if (!empty($config['contact']['linkedin'])): ?>
                        <li>
                            <a class="hover:text-white transition-colors inline-flex items-center gap-2" href="<?= htmlspecialchars($config['contact']['linkedin']) ?>" target="_blank" rel="noopener noreferrer">
                                <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                                <span>LinkedIn / <?= htmlspecialchars($config['contact']['linkedin_username'] ?? 'sametuzun26') ?></span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if (!empty($config['contact']['github'])): ?>
                        <li>
                            <a class="hover:text-white transition-colors inline-flex items-center gap-2" href="<?= htmlspecialchars($config['contact']['github']) ?>" target="_blank" rel="noopener noreferrer">
                                <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/></svg>
                                <span>GitHub / <?= htmlspecialchars($config['contact']['github_username'] ?? 'sametuzun26') ?></span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if (!empty($config['contact']['email'])): ?>
                        <li>
                            <a class="hover:text-white transition-colors inline-flex items-center gap-2" href="mailto:<?= htmlspecialchars($config['contact']['email']) ?>">
                                <span class="material-symbols-outlined shrink-0" style="font-size: 16px;">mail</span>
                                <span><?= htmlspecialchars($config['contact']['email']) ?></span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if (!empty($config['contact']['phone'])): ?>
                        <li>
                            <a class="hover:text-white transition-colors inline-flex items-center gap-2" href="tel:<?= preg_replace('/[^0-9+]/', '', $config['contact']['phone']) ?>">
                                <span class="material-symbols-outlined shrink-0" style="font-size: 16px;">call</span>
                                <span><?= htmlspecialchars($config['contact']['phone']) ?></span>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

        </div>

        <!-- Bottom Legal & Stack -->
        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($config['profile']['name']) ?>. Tüm hakları saklıdır.</p>
            <p class="font-code text-[11px] text-slate-500">PHP 8 &bull; Tailwind CSS &bull; sametuzun.com.tr</p>
        </div>
    </div>
</footer>

<!-- Project Case Study Modal -->
<div id="project-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-ink/70 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div class="relative w-full max-w-2xl max-h-[90vh] bg-white rounded-2xl border border-line shadow-2xl overflow-y-auto flex flex-col text-ink">
        <!-- Modal Header -->
        <div class="sticky top-0 z-10 bg-white/95 backdrop-blur-md px-6 py-4 border-b border-line flex items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <span id="modal-category" class="font-code text-[11px] font-semibold text-brand uppercase tracking-wider px-2.5 py-1 rounded-md bg-slate-100">PROJE DETAYI</span>
                <span id="modal-status" class="text-xs font-medium text-muted"></span>
            </div>
            <button type="button" id="close-modal-btn" class="w-8 h-8 rounded-lg border border-slate-200 text-muted hover:text-ink hover:bg-slate-50 flex items-center justify-center transition-colors" aria-label="Kapat">
                <span class="material-symbols-outlined" style="font-size: 18px;">close</span>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="p-6 space-y-5">
            <div>
                <h3 id="modal-title" class="font-display text-xl sm:text-2xl font-bold text-ink leading-snug"></h3>
                <p id="modal-desc" class="text-sm text-ink-soft mt-2 leading-relaxed"></p>
            </div>

            <!-- Problem & Architectural Solution -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-4 rounded-xl bg-slate-50 border border-line">
                    <span class="font-code text-[11px] font-semibold text-ink uppercase tracking-wider block mb-1.5">İhtiyaç / Problem</span>
                    <p id="modal-problem" class="text-xs sm:text-sm text-ink-soft leading-relaxed"></p>
                </div>
                <div class="p-4 rounded-xl bg-accent-soft/60 border border-blue-200/70">
                    <span class="font-code text-[11px] font-semibold text-brand uppercase tracking-wider block mb-1.5">Mimari Çözüm</span>
                    <p id="modal-solution" class="text-xs sm:text-sm text-ink-soft leading-relaxed"></p>
                </div>
            </div>

            <!-- Highlights List -->
            <div id="modal-highlights-wrap" class="hidden">
                <span class="font-code text-[11px] font-semibold text-muted uppercase tracking-wider block mb-2.5">Teknik Öne Çıkanlar</span>
                <ul id="modal-highlights" class="space-y-1.5 text-xs sm:text-sm text-ink-soft list-disc pl-5"></ul>
            </div>

            <!-- Metrics & Tech Stack -->
            <div class="p-4 rounded-xl bg-slate-50 border border-line space-y-3.5">
                <div id="modal-metrics" class="grid grid-cols-1 sm:grid-cols-3 gap-2.5"></div>
                <div class="pt-3 border-t border-slate-200/80">
                    <span class="font-code text-[10px] font-semibold text-muted uppercase tracking-wider block mb-2">Teknoloji Yığını</span>
                    <div id="modal-tags" class="flex flex-wrap gap-1.5"></div>
                </div>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="sticky bottom-0 bg-white/95 backdrop-blur-md px-6 py-4 border-t border-line flex flex-wrap items-center justify-between gap-3">
            <a id="modal-live-btn" href="#" target="_blank" rel="noopener noreferrer" class="hidden inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-ink text-xs font-semibold transition-colors">
                <span id="modal-live-label">Canlı İncele</span>
                <span class="material-symbols-outlined" style="font-size: 15px;">arrow_outward</span>
            </a>
            <div class="flex items-center gap-2 ml-auto">
                <button type="button" id="close-modal-bottom-btn" class="px-4 py-2 rounded-lg border border-slate-200 text-ink-soft hover:text-ink hover:bg-slate-50 text-xs font-semibold transition-colors">
                    Kapat
                </button>
                <a id="modal-action-btn" href="#contact-section" class="px-4 py-2 rounded-lg bg-brand hover:bg-brand-hover text-white text-xs font-semibold transition-colors">
                    Bu Proje Hakkında İletişime Geç
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script>
    // Toast Notification
    window.showToast = function(msg) {
        let toast = document.getElementById('global-toast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'global-toast';
            toast.className = 'fixed bottom-5 right-5 z-50 px-4 py-2.5 rounded-lg bg-ink border border-slate-700 text-white text-xs sm:text-sm font-medium shadow-xl flex items-center gap-2 transform translate-y-8 opacity-0 transition-all duration-200 pointer-events-none';
            document.body.appendChild(toast);
        }
        toast.innerHTML = `<span class="material-symbols-outlined text-emerald-400" style="font-size: 18px;">check_circle</span><span>${msg}</span>`;
        toast.classList.remove('translate-y-8', 'opacity-0');
        toast.classList.add('translate-y-0', 'opacity-100');
        clearTimeout(window._toastTimeout);
        window._toastTimeout = setTimeout(() => {
            toast.classList.remove('translate-y-0', 'opacity-100');
            toast.classList.add('translate-y-8', 'opacity-0');
        }, 2600);
    };

    // Mobile Menu Toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden');
            mobileMenuBtn.setAttribute('aria-expanded', String(!isHidden));
        });
        document.querySelectorAll('.mobile-nav-link').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                mobileMenuBtn.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // Click to Copy Helper
    document.addEventListener('click', (e) => {
        const copyTarget = e.target.closest('[data-copy]');
        if (copyTarget) {
            e.preventDefault();
            const textToCopy = copyTarget.getAttribute('data-copy');
            if (textToCopy && navigator.clipboard) {
                navigator.clipboard.writeText(textToCopy).then(() => {
                    showToast(`Kopyalandı: ${textToCopy}`);
                }).catch(() => {
                    showToast('Panoya kopyalanamadı.');
                });
            }
        }
    });

    // Copy Hero Profile JSON
    const copyProfileBtn = document.getElementById('copy-profile-btn');
    if (copyProfileBtn) {
        copyProfileBtn.addEventListener('click', () => {
            const profileText = `{\n  "name": "Samet Uzun",\n  "role": "PHP / Backend & Full-Stack Web Developer",\n  "location": "Bilecik, TR (Remote / Hybrid)",\n  "core_stack": ["PHP 8", "CodeIgniter 4", "MySQL/MariaDB", "JavaScript", "Tailwind CSS"],\n  "qa_and_ops": ["PHPUnit", "GitHub Actions CI", "Plesk", "Cloudflare"],\n  "enterprise": "Porland Ar-Ge (3 Yil, IBM AS/400)",\n  "projects": ["@kamutakip_bot", "yazariz.com", "polatliankatur.com"],\n  "email": "sametuzun2626@gmail.com",\n  "linkedin": "https://linkedin.com/in/sametuzun26"\n}`;
            if (navigator.clipboard) {
                navigator.clipboard.writeText(profileText).then(() => {
                    showToast('Geliştirici profili panoya kopyalandı.');
                });
            }
        });
    }

    // Project Category Filter
    const filterButtons = document.querySelectorAll('.filter-tab');
    const projectCards = document.querySelectorAll('.project-card');
    if (filterButtons.length && projectCards.length) {
        filterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                filterButtons.forEach(b => {
                    b.classList.remove('bg-brand', 'text-white', 'border-brand');
                    b.classList.add('bg-white', 'text-ink-soft', 'border-slate-200', 'hover:border-slate-300', 'hover:text-ink');
                });
                btn.classList.add('bg-brand', 'text-white', 'border-brand');
                btn.classList.remove('bg-white', 'text-ink-soft', 'border-slate-200', 'hover:border-slate-300', 'hover:text-ink');

                const filterVal = btn.getAttribute('data-filter');
                projectCards.forEach(card => {
                    const match = (filterVal === 'all' || card.getAttribute('data-category') === filterVal);
                    card.classList.toggle('hidden', !match);
                });
            });
        });
    }

    // Contact Form AJAX Handler
    const contactForm = document.getElementById('project-engagement-form');
    const feedbackBox = document.getElementById('form-feedback');
    const feedbackText = document.getElementById('feedback-text');
    const submitBtn = document.getElementById('submit-form-btn');

    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="material-symbols-outlined animate-spin" style="font-size: 16px;">progress_activity</span><span>Gönderiliyor...</span>';
            }

            const formData = new FormData(contactForm);

            try {
                const response = await fetch('contact.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                feedbackBox.classList.remove('hidden');
                if (result.success) {
                    feedbackBox.className = 'p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center gap-2.5 text-xs sm:text-sm font-medium';
                    feedbackText.textContent = result.message || 'Mesajınız başarıyla iletildi.';
                    contactForm.reset();
                    showToast('Mesajınız başarıyla iletildi.');
                } else {
                    feedbackBox.className = 'p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center gap-2.5 text-xs sm:text-sm font-medium';
                    feedbackText.textContent = result.message || 'Bir hata oluştu. Lütfen tekrar deneyin.';
                }
            } catch (err) {
                feedbackBox.classList.remove('hidden');
                feedbackBox.className = 'p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center gap-2.5 text-xs sm:text-sm font-medium';
                feedbackText.textContent = 'Sunucuya bağlanılamadı. Lütfen doğrudan e-posta üzerinden ulaşın.';
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<span>Mesajı Gönder</span><span class="material-symbols-outlined" style="font-size: 16px;">arrow_forward</span>';
                }
            }
        });
    }

    // FAQ Accordion
    document.querySelectorAll('.faq-toggle').forEach(btn => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-target');
            const content = document.getElementById(targetId);
            const icon = btn.querySelector('.faq-icon');
            if (!content) return;

            const isHidden = content.classList.contains('hidden');
            document.querySelectorAll('.faq-content').forEach(c => c.classList.add('hidden'));
            document.querySelectorAll('.faq-icon').forEach(i => i.classList.remove('rotate-180'));

            if (isHidden) {
                content.classList.remove('hidden');
                if (icon) icon.classList.add('rotate-180');
            }
        });
    });

    // Project Modal Handler
    const projectModal = document.getElementById('project-modal');
    const closeModalBtn = document.getElementById('close-modal-btn');
    const closeModalBottomBtn = document.getElementById('close-modal-bottom-btn');
    const modalCategory = document.getElementById('modal-category');
    const modalStatus = document.getElementById('modal-status');
    const modalTitle = document.getElementById('modal-title');
    const modalDesc = document.getElementById('modal-desc');
    const modalProblem = document.getElementById('modal-problem');
    const modalSolution = document.getElementById('modal-solution');
    const modalHighlightsWrap = document.getElementById('modal-highlights-wrap');
    const modalHighlights = document.getElementById('modal-highlights');
    const modalTags = document.getElementById('modal-tags');
    const modalMetrics = document.getElementById('modal-metrics');
    const modalLiveBtn = document.getElementById('modal-live-btn');
    const modalLiveLabel = document.getElementById('modal-live-label');
    const modalActionBtn = document.getElementById('modal-action-btn');

    window.openProjectModal = function(data) {
        if (!projectModal) return;
        modalCategory.textContent = data.category_label || 'PROJE DETAYI';
        modalStatus.textContent = data.status ? `• ${data.status}` : '';
        modalTitle.textContent = data.title || '';
        modalDesc.textContent = data.desc || '';
        modalProblem.textContent = data.problem || '';
        modalSolution.textContent = data.solution || '';

        // Highlights
        modalHighlights.innerHTML = '';
        if (Array.isArray(data.highlights) && data.highlights.length > 0) {
            modalHighlightsWrap.classList.remove('hidden');
            data.highlights.forEach(item => {
                const li = document.createElement('li');
                li.textContent = item;
                modalHighlights.appendChild(li);
            });
        } else {
            modalHighlightsWrap.classList.add('hidden');
        }

        // Metrics
        modalMetrics.innerHTML = '';
        (data.metrics || []).forEach(m => {
            const div = document.createElement('div');
            div.className = 'p-3 rounded-lg bg-white border border-slate-200';
            div.innerHTML = `<span class="font-code text-[10px] text-muted uppercase block font-semibold">${m.label}</span><span class="text-xs font-bold text-ink mt-0.5 block">${m.val}</span>`;
            modalMetrics.appendChild(div);
        });

        // Tags
        modalTags.innerHTML = '';
        (data.tags || []).forEach(tag => {
            const span = document.createElement('span');
            span.className = 'px-2.5 py-1 rounded-md bg-white border border-slate-200 font-code text-[11px] font-medium text-ink-soft';
            span.textContent = tag;
            modalTags.appendChild(span);
        });

        // Live URL
        if (modalLiveBtn) {
            if (data.demo_url && data.demo_url.trim() !== '' && data.demo_url !== '#') {
                modalLiveBtn.href = data.demo_url;
                if (modalLiveLabel) modalLiveLabel.textContent = data.demo_label || 'Canlı İncele';
                modalLiveBtn.classList.remove('hidden');
                modalLiveBtn.classList.add('inline-flex');
            } else {
                modalLiveBtn.classList.add('hidden');
                modalLiveBtn.classList.remove('inline-flex');
            }
        }

        // Contact pre-fill
        if (modalActionBtn) {
            modalActionBtn.onclick = function() {
                closeProjectModal();
                const notes = document.getElementById('project-notes');
                if (notes) {
                    notes.value = `Merhaba Samet, portföyündeki "${data.short_name || data.title}" projesini inceledim; detaylar veya iş birliği hakkında görüşmek istiyorum.`;
                    notes.focus();
                }
            };
        }

        projectModal.classList.remove('hidden');
        projectModal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    };

    function closeProjectModal() {
        if (projectModal) {
            projectModal.classList.add('hidden');
            projectModal.classList.remove('flex');
            document.body.style.overflow = '';
        }
    }

    if (closeModalBtn) closeModalBtn.addEventListener('click', closeProjectModal);
    if (closeModalBottomBtn) closeModalBottomBtn.addEventListener('click', closeProjectModal);
    if (projectModal) {
        projectModal.addEventListener('click', (e) => {
            if (e.target === projectModal) closeProjectModal();
        });
    }
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && projectModal && !projectModal.classList.contains('hidden')) {
            closeProjectModal();
        }
    });
</script>
</body>
</html>
