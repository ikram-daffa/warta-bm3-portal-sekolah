import 'flowbite';
import { initFlowbite } from 'flowbite';

(function () {
    const root = document.documentElement;
    const prefersReducedMotion = () =>
        window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Zero-Flicker Dark Mode Switcher (.dark on <html>)
    function applyTheme(theme, withoutTransition = false) {
        if (withoutTransition) {
            root.setAttribute('data-theme-switching', '');
        }

        const isDark = theme === 'dark';
        root.classList.toggle('dark', isDark);
        root.setAttribute('data-theme', theme);
        try {
            localStorage.setItem('bm3_theme', theme);
        } catch (_) {}

        document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
            btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
        });

        if (withoutTransition) {
            void document.body.offsetHeight;
            requestAnimationFrame(() => {
                root.removeAttribute('data-theme-switching');
            });
        }
    }

    document.addEventListener('click', (event) => {
        const toggleBtn = event.target.closest('[data-theme-toggle]');
        if (toggleBtn) {
            const nextTheme = root.classList.contains('dark') ? 'light' : 'dark';
            applyTheme(nextTheme, true);
        }
    });

    applyTheme(root.classList.contains('dark') ? 'dark' : 'light');

    // 1b. Floating Auto-Dismiss Toast Notifications
    function dismissToast(toastEl) {
        if (!toastEl || toastEl.classList.contains('is-dismissing')) {
            return;
        }
        toastEl.classList.add('is-dismissing');
        setTimeout(() => {
            toastEl.remove();
        }, 200);
    }

    function wireToast(toastEl) {
        const duration = parseInt(toastEl.getAttribute('data-toast-duration') || '3800', 10);
        toastEl.style.setProperty('--toast-ms', `${duration}ms`);

        let remaining = duration;
        let startedAt = Date.now();
        let timerId = setTimeout(() => dismissToast(toastEl), remaining);

        toastEl.addEventListener('mouseenter', () => {
            clearTimeout(timerId);
            remaining = Math.max(600, remaining - (Date.now() - startedAt));
        });

        toastEl.addEventListener('mouseleave', () => {
            startedAt = Date.now();
            timerId = setTimeout(() => dismissToast(toastEl), remaining);
        });

        const closeBtn = toastEl.querySelector('[data-toast-close]');
        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                clearTimeout(timerId);
                dismissToast(toastEl);
            });
        }
    }

    document.querySelectorAll('[data-bm3-toast]').forEach(wireToast);

    function showToast(message) {
        const stack = document.getElementById('bm3-toast-stack');
        if (!stack || !message) {
            return;
        }
        const toast = document.createElement('div');
        toast.setAttribute('data-bm3-toast', '');
        toast.setAttribute('data-toast-duration', '3000');
        toast.setAttribute('role', 'status');
        toast.className = 'bm3-toast pointer-events-auto';
        toast.innerHTML = `
            <div class="flex items-center gap-3 px-3.5 py-3">
                <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 dark:bg-emerald-900/60 dark:text-emerald-300 shrink-0" aria-hidden="true">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 6 9 17l-5-5"/>
                    </svg>
                </span>
                <div class="text-xs sm:text-sm font-semibold text-slate-900 dark:text-slate-100 leading-snug grow min-w-0">${escapeHtml(message)}</div>
                <button type="button" data-toast-close aria-label="Tutup notifikasi" class="inline-flex items-center justify-center w-7 h-7 shrink-0 rounded-md text-slate-400 hover:text-slate-700 hover:bg-slate-100 dark:hover:text-slate-200 dark:hover:bg-slate-800 cursor-pointer">
                    <svg class="w-3.5 h-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                </button>
            </div>
            <div class="bm3-toast-timer" aria-hidden="true"></div>`;
        stack.appendChild(toast);
        wireToast(toast);
    }

    // 2. Smooth Mobile Header Drawer
    const mobileToggleBtn = document.querySelector('[data-mobile-menu-toggle]');
    const mobileDrawer = document.getElementById('mobile-nav-drawer');

    function setMobileDrawerOpen(open) {
        if (!mobileToggleBtn || !mobileDrawer) {
            return;
        }
        mobileDrawer.classList.toggle('is-open', open);
        mobileDrawer.setAttribute('aria-hidden', open ? 'false' : 'true');
        mobileToggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');

        const openIcon = mobileToggleBtn.querySelector('.drawer-icon-open');
        const closeIcon = mobileToggleBtn.querySelector('.drawer-icon-close');
        if (openIcon && closeIcon) {
            openIcon.classList.toggle('hidden', open);
            closeIcon.classList.toggle('hidden', !open);
        }
    }

    if (mobileToggleBtn && mobileDrawer) {
        mobileToggleBtn.addEventListener('click', () => {
            const isOpen = mobileDrawer.classList.contains('is-open');
            setMobileDrawerOpen(!isOpen);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && mobileDrawer.classList.contains('is-open')) {
                setMobileDrawerOpen(false);
                mobileToggleBtn.focus();
            }
        });

        document.addEventListener('click', (event) => {
            if (
                mobileDrawer.classList.contains('is-open') &&
                !mobileDrawer.contains(event.target) &&
                !mobileToggleBtn.contains(event.target)
            ) {
                setMobileDrawerOpen(false);
            }
        });
    }

    // 3. Smooth Multi-Page Navigation Feedback & Transitions
    const navProgress = document.getElementById('page-nav-progress');
    const pageStage = document.getElementById('page-stage');
    const supportsCrossDocVT =
        typeof CSS !== 'undefined' &&
        typeof CSS.supports === 'function' &&
        CSS.supports('view-transition-name: page-main');
    let navTimer = null;

    function resetPageTransitionState() {
        clearTimeout(navTimer);
        if (navProgress) {
            navProgress.classList.remove('is-active');
            navProgress.style.setProperty('--nav-progress', '0');
        }
        if (pageStage) {
            pageStage.classList.remove('is-leaving');
        }
    }

    window.addEventListener('pageshow', () => {
        resetPageTransitionState();
        setMobileDrawerOpen(false);
    });

    document.addEventListener('click', (event) => {
        if (
            event.defaultPrevented ||
            event.button !== 0 ||
            event.metaKey ||
            event.ctrlKey ||
            event.shiftKey ||
            event.altKey
        ) {
            return;
        }

        const link = event.target.closest('a[href]');
        if (!link) {
            return;
        }

        if (
            link.hasAttribute('download') ||
            (link.target && link.target !== '_self') ||
            link.hasAttribute('data-live-reset') ||
            link.closest('[data-live-target] nav[role="navigation"]')
        ) {
            return;
        }

        let targetUrl;
        try {
            targetUrl = new URL(link.href, window.location.href);
        } catch (_) {
            return;
        }

        if (targetUrl.origin !== window.location.origin) {
            return;
        }

        if (targetUrl.pathname.endsWith('.ics')) {
            return;
        }

        if (
            targetUrl.pathname === window.location.pathname &&
            targetUrl.search === window.location.search
        ) {
            return;
        }

        setMobileDrawerOpen(false);

        if (navProgress) {
            navProgress.classList.add('is-active');
            navProgress.style.setProperty('--nav-progress', '0.38');
            clearTimeout(navTimer);
            navTimer = setTimeout(() => {
                navProgress.style.setProperty('--nav-progress', '0.78');
            }, 90);
        }

        if (pageStage && !prefersReducedMotion() && !supportsCrossDocVT) {
            pageStage.classList.add('is-leaving');
        }
    });

    // 4. Live School Clock (WIB / Asia/Jakarta) & Countdown Timers
    const clockRoot = document.querySelector('[data-live-clock]');
    const clockTimeEl = clockRoot ? clockRoot.querySelector('[data-live-clock-time]') : null;
    const clockDateEl = clockRoot ? clockRoot.querySelector('[data-live-clock-date]') : null;
    const wibTimeFormatter =
        typeof Intl !== 'undefined'
            ? new Intl.DateTimeFormat('id-ID', {
                  timeZone: 'Asia/Jakarta',
                  hour: '2-digit',
                  minute: '2-digit',
                  second: '2-digit',
                  hour12: false,
              })
            : null;
    const wibDateFormatter =
        typeof Intl !== 'undefined'
            ? new Intl.DateTimeFormat('id-ID', {
                  timeZone: 'Asia/Jakarta',
                  weekday: 'short',
                  day: '2-digit',
                  month: 'short',
              })
            : null;

    function updateLiveClock() {
        if (!clockTimeEl || !wibTimeFormatter) {
            return;
        }
        const nowDate = new Date();
        const formattedTime = wibTimeFormatter.format(nowDate).replace(/\./g, ':');
        clockTimeEl.textContent = `${formattedTime} WIB`;
        clockTimeEl.setAttribute('datetime', nowDate.toISOString());

        if (clockDateEl && wibDateFormatter) {
            clockDateEl.textContent = wibDateFormatter.format(nowDate);
        }
    }

    updateLiveClock();

    function updateCountdowns() {
        const nodes = document.querySelectorAll('[data-countdown-target]');
        if (!nodes.length) {
            return;
        }

        const now = Date.now();
        nodes.forEach((node) => {
            const iso = node.getAttribute('data-countdown-target');
            if (!iso) {
                return;
            }
            const targetTime = new Date(iso).getTime();
            const diff = targetTime - now;

            const daysEl = node.querySelector('[data-cd-days]');
            const hoursEl = node.querySelector('[data-cd-hours]');
            const minsEl = node.querySelector('[data-cd-mins]');
            const secsEl = node.querySelector('[data-cd-secs]');
            const statusEl = node.querySelector('[data-cd-status]');

            if (Number.isNaN(targetTime)) {
                return;
            }

            if (diff <= 0) {
                if (daysEl) daysEl.textContent = '00';
                if (hoursEl) hoursEl.textContent = '00';
                if (minsEl) minsEl.textContent = '00';
                if (secsEl) secsEl.textContent = '00';
                if (statusEl) statusEl.textContent = 'Kegiatan sedang berlangsung';
                return;
            }

            const totalSeconds = Math.floor(diff / 1000);
            const days = Math.floor(totalSeconds / 86400);
            const hours = Math.floor((totalSeconds % 86400) / 3600);
            const mins = Math.floor((totalSeconds % 3600) / 60);
            const secs = totalSeconds % 60;

            if (daysEl) daysEl.textContent = String(days).padStart(2, '0');
            if (hoursEl) hoursEl.textContent = String(hours).padStart(2, '0');
            if (minsEl) minsEl.textContent = String(mins).padStart(2, '0');
            if (secsEl) secsEl.textContent = String(secs).padStart(2, '0');
        });
    }

    updateCountdowns();
    setInterval(() => {
        updateLiveClock();
        updateCountdowns();
    }, 1000);

    // Helper: run DOM update inside Same-Document View Transition or subtle entrance class
    function swapDomSmoothly(container, applyHtml) {
        if (document.startViewTransition && !prefersReducedMotion()) {
            document.startViewTransition(() => {
                applyHtml();
            });
            return;
        }

        applyHtml();
        if (!prefersReducedMotion()) {
            container.classList.remove('fragment-swap-enter');
            void container.offsetWidth;
            container.classList.add('fragment-swap-enter');
        }
    }

    // 5. Instant Blade-Fragment Filtering & Live Search (No Full Reload)
    function initLiveFilterForms() {
        document.querySelectorAll('form[data-live-filter]').forEach((form) => {
            const targetId = form.getAttribute('data-live-target');
            const container = targetId ? document.getElementById(targetId) : null;
            if (!container) {
                return;
            }

            let debounceTimer = null;
            let activeController = null;

            async function fetchFragment(url) {
                if (activeController) {
                    activeController.abort();
                }
                activeController = new AbortController();
                container.setAttribute('aria-busy', 'true');
                container.style.opacity = '0.6';

                try {
                    const response = await fetch(url, {
                        headers: {
                            'X-Fragment-Request': '1',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        signal: activeController.signal,
                    });

                    if (response.ok) {
                        const html = await response.text();
                        swapDomSmoothly(container, () => {
                            container.innerHTML = html;
                        });
                        window.history.replaceState({}, '', url);
                        try {
                            initFlowbite();
                        } catch (_) {}
                    }
                } catch (err) {
                    if (err.name !== 'AbortError') {
                        window.location.href = url;
                    }
                } finally {
                    container.removeAttribute('aria-busy');
                    container.style.opacity = '1';
                }
            }

            function buildUrlFromForm() {
                const formData = new FormData(form);
                const params = new URLSearchParams();
                for (const [key, value] of formData.entries()) {
                    const trimmed = String(value).trim();
                    if (trimmed !== '' && !(key === 'audiens' && trimmed === 'all')) {
                        params.set(key, trimmed);
                    }
                }
                const query = params.toString();
                return form.action + (query ? `?${query}` : '');
            }

            form.addEventListener('submit', (event) => {
                event.preventDefault();
                fetchFragment(buildUrlFromForm());
            });

            form.querySelectorAll('input[type="search"], input[name="q"]').forEach((input) => {
                input.addEventListener('input', () => {
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(() => {
                        fetchFragment(buildUrlFromForm());
                    }, 240);
                });
            });

            form.querySelectorAll('select').forEach((select) => {
                select.addEventListener('change', () => {
                    fetchFragment(buildUrlFromForm());
                });
            });

            form.addEventListener('click', (event) => {
                const pill = event.target.closest('[data-filter-set]');
                if (!pill) {
                    return;
                }
                event.preventDefault();
                const fieldName = pill.getAttribute('data-filter-field');
                const fieldValue = pill.getAttribute('data-filter-value') || '';
                const hiddenInput = form.querySelector(`input[name="${fieldName}"]`);
                if (hiddenInput) {
                    hiddenInput.value = fieldValue;
                }

                form.querySelectorAll(`[data-filter-field="${fieldName}"]`).forEach((btn) => {
                    const active = (btn.getAttribute('data-filter-value') || '') === fieldValue;
                    btn.classList.toggle('is-active', active);
                    btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                });

                fetchFragment(buildUrlFromForm());
            });

            container.addEventListener('click', (event) => {
                const resetLink = event.target.closest('[data-live-reset]');
                if (resetLink) {
                    event.preventDefault();
                    form.reset();
                    form.querySelectorAll('input[type="hidden"]').forEach((input) => {
                        input.value = input.name === 'audiens' ? 'all' : '';
                    });
                    form.querySelectorAll('[data-filter-set]').forEach((btn) => {
                        const field = btn.getAttribute('data-filter-field');
                        const val = btn.getAttribute('data-filter-value') || '';
                        const active = (field === 'audiens' && val === 'all') || (field !== 'audiens' && val === '');
                        btn.classList.toggle('is-active', active);
                        btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                    });
                    fetchFragment(form.action);
                    return;
                }

                const pageLink = event.target.closest('nav[role="navigation"] a');
                if (pageLink && pageLink.href) {
                    event.preventDefault();
                    fetchFragment(pageLink.href);
                }
            });
        });
    }

    initLiveFilterForms();

    // 6. Reading Progress, Font Scale, and Share Link Copy
    const articleBody = document.querySelector('[data-reading-article]');
    const progressRail = document.querySelector('[data-reading-progress]');
    if (articleBody && progressRail) {
        const updateReadingProgress = () => {
            const rect = articleBody.getBoundingClientRect();
            const viewportHeight = window.innerHeight || document.documentElement.clientHeight;
            const totalScrollable = Math.max(1, rect.height - viewportHeight * 0.55);
            const scrolled = Math.min(Math.max(0, -rect.top + viewportHeight * 0.2), totalScrollable);
            const ratio = Math.min(1, Math.max(0, scrolled / totalScrollable));
            progressRail.style.setProperty('--reading-progress', ratio.toFixed(4));
        };

        window.addEventListener('scroll', updateReadingProgress, { passive: true });
        window.addEventListener('resize', updateReadingProgress, { passive: true });
        updateReadingProgress();
    }

    let currentScale = parseFloat(localStorage.getItem('bm3_reading_scale') || '1') || 1;
    root.style.setProperty('--reading-scale', String(currentScale));

    document.addEventListener('click', (event) => {
        const scaleBtn = event.target.closest('[data-font-scale]');
        if (scaleBtn) {
            const dir = scaleBtn.getAttribute('data-font-scale');
            if (dir === 'up') {
                currentScale = Math.min(1.24, +(currentScale + 0.08).toFixed(2));
            } else if (dir === 'down') {
                currentScale = Math.max(0.92, +(currentScale - 0.08).toFixed(2));
            } else {
                currentScale = 1;
            }
            root.style.setProperty('--reading-scale', String(currentScale));
            try {
                localStorage.setItem('bm3_reading_scale', String(currentScale));
            } catch (_) {}
        }

        const copyBtn = event.target.closest('[data-copy-url]');
        if (copyBtn) {
            const url = copyBtn.getAttribute('data-copy-url') || window.location.href;
            const labelEl = copyBtn.querySelector('[data-copy-label]');
            if (navigator.clipboard) {
                navigator.clipboard.writeText(url).then(() => {
                    showToast('Tautan artikel berhasil disalin.');
                    if (labelEl) {
                        const prev = labelEl.textContent;
                        labelEl.textContent = 'Tautan disalin';
                        setTimeout(() => {
                            labelEl.textContent = prev;
                        }, 2000);
                    }
                });
            }
        }
    });

    // 7. Interactive Calendar Day Selection (with smooth transition & mobile scroll)
    const calendarDataScript = document.getElementById('bm3-agenda-events-json');
    const dayInspector = document.getElementById('calendar-day-inspector');
    if (calendarDataScript && dayInspector) {
        let eventsList = [];
        try {
            eventsList = JSON.parse(calendarDataScript.textContent || '[]');
        } catch (_) {}

        function renderDayEvents(dateKey, readableDate) {
            const matched = eventsList.filter((ev) => ev.date_key === dateKey);
            const headingEl = dayInspector.querySelector('[data-inspector-date]');
            const listEl = dayInspector.querySelector('[data-inspector-list]');
            if (!listEl) {
                return;
            }

            const html = !matched.length
                ? '<div class="p-5 rounded-lg bg-white dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 text-sm text-zinc-600 dark:text-zinc-400">Tidak ada agenda terjadwal pada tanggal ini. Pilih tanggal bertanda titik pada kalender.</div>'
                : matched
                      .map(
                          (ev) => `
                <article class="p-4 rounded-lg bg-white dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 space-y-2.5">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <span class="font-semibold text-teal-700 dark:text-teal-400">${escapeHtml(ev.category)}</span>
                        <span class="text-zinc-500 dark:text-zinc-400">${escapeHtml(ev.timing_label)}</span>
                    </div>
                    <h3 class="text-base font-bold leading-snug text-zinc-950 dark:text-white">
                        <a href="${escapeAttr(ev.detail_url)}" class="hover:text-teal-700 dark:hover:text-teal-300 transition-colors">${escapeHtml(ev.title)}</a>
                    </h3>
                    <p class="text-sm text-zinc-600 dark:text-zinc-400">${escapeHtml(ev.description)}</p>
                    <div class="text-xs text-zinc-600 dark:text-zinc-400 space-y-1 pt-2 border-t border-zinc-200 dark:border-zinc-800">
                        <div><strong class="text-zinc-900 dark:text-zinc-200">Waktu:</strong> ${escapeHtml(ev.starts_label)}</div>
                        <div><strong class="text-zinc-900 dark:text-zinc-200">Lokasi:</strong> ${escapeHtml(ev.location)}</div>
                        <div><strong class="text-zinc-900 dark:text-zinc-200">Lingkup:</strong> ${escapeHtml(ev.scope)}</div>
                    </div>
                    <div class="flex flex-wrap gap-2 pt-1">
                        <a href="${escapeAttr(ev.detail_url)}" class="uiv-btn-primary text-xs py-1.5 px-3">Detail &amp; Kehadiran</a>
                        <a href="${escapeAttr(ev.gcal_url)}" target="_blank" rel="noopener noreferrer" class="uiv-btn-secondary text-xs py-1.5 px-3">Google Calendar</a>
                        <a href="${escapeAttr(ev.ics_url)}" class="uiv-btn-secondary text-xs py-1.5 px-3">Unduh .ics</a>
                    </div>
                </article>`
                      )
                      .join('');

            swapDomSmoothly(listEl, () => {
                if (headingEl) {
                    headingEl.textContent = readableDate || dateKey;
                }
                listEl.innerHTML = html;
            });
        }

        document.addEventListener('click', (event) => {
            const cell = event.target.closest('[data-calendar-date]');
            if (!cell) {
                return;
            }
            document.querySelectorAll('[data-calendar-date]').forEach((btn) => {
                btn.classList.remove('ring-2', 'ring-zinc-900', 'dark:ring-white', 'z-10');
            });
            cell.classList.add('ring-2', 'ring-zinc-900', 'dark:ring-white', 'z-10');
            renderDayEvents(cell.getAttribute('data-calendar-date'), cell.getAttribute('data-calendar-label'));

            if (window.innerWidth < 1024) {
                dayInspector.scrollIntoView({ behavior: prefersReducedMotion() ? 'auto' : 'smooth', block: 'nearest' });
            }
        });
    }

    // 8. Quick-fill Demo Account Buttons on Login Page
    document.addEventListener('click', (event) => {
        const demoBtn = event.target.closest('[data-demo-email]');
        if (!demoBtn) {
            return;
        }
        const emailInput = document.querySelector('input[name="email"]');
        const passInput = document.querySelector('input[name="password"]');
        if (emailInput && passInput) {
            const pickedEmail = demoBtn.getAttribute('data-demo-email') || '';
            emailInput.value = pickedEmail;
            passInput.value = demoBtn.getAttribute('data-demo-password') || 'password123';
            emailInput.focus();
            showToast(`Akun uji ${pickedEmail} siap dimasukkan.`);
        }
    });

    // 9. Rich Editorial Toolbar & Live Word/Reading-Time Estimator
    const editorSurface = document.getElementById('editorial-rich-surface');
    const hiddenBodyInput = document.getElementById('editorial-body-input');
    if (editorSurface && hiddenBodyInput) {
        const wordCounter = document.getElementById('editor-word-count');
        const readTimeCounter = document.getElementById('editor-read-time');

        const syncEditor = () => {
            hiddenBodyInput.value = editorSurface.innerHTML.trim();
            const text = (editorSurface.innerText || '').trim();
            const words = text === '' ? 0 : text.split(/\s+/).length;
            const mins = Math.max(1, Math.ceil(words / 190));
            if (wordCounter) wordCounter.textContent = `${words} kata`;
            if (readTimeCounter) readTimeCounter.textContent = `Estimasi baca ${mins} menit`;
        };

        editorSurface.addEventListener('input', syncEditor);
        syncEditor();

        document.querySelectorAll('[data-editor-cmd]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const cmd = btn.getAttribute('data-editor-cmd');
                const val = btn.getAttribute('data-editor-val') || null;
                editorSurface.focus();
                document.execCommand(cmd, false, val);
                syncEditor();
            });
        });

        const form = editorSurface.closest('form');
        if (form) {
            form.addEventListener('submit', syncEditor);
        }
    }

    document.addEventListener('change', (event) => {
        if (event.target.matches('select[name="cover_preset"]')) {
            const previewImg = document.getElementById('cover-preset-preview');
            if (previewImg && event.target.value) {
                previewImg.src = event.target.value;
            }
        }
    });

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function escapeAttr(str) {
        return escapeHtml(str);
    }
})();
