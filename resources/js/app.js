// Warta BM3 Interactive Client Architecture
// - Theme mode persistence (Light Paper / Dark Pressroom)
// - Live countdown timers (tabular numerals)
// - Instant Blade-fragment news filtering & live search without full page reload
// - Reading mode progress bar & font-size scale controls
// - Interactive Calendar day inspector & Editorial Rich-Text composer toolbar

(function () {
    const root = document.documentElement;

    // 1. Theme Switcher
    function applyTheme(theme) {
        root.setAttribute('data-theme', theme);
        try {
            localStorage.setItem('bm3_theme', theme);
        } catch (_) {}

        document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
            const isDark = theme === 'dark';
            btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            const label = btn.querySelector('[data-theme-label]');
            if (label) {
                label.textContent = isDark ? 'Mode kertas' : 'Mode malam';
            }
        });
    }

    document.addEventListener('click', (event) => {
        const toggle = event.target.closest('[data-theme-toggle]');
        if (!toggle) {
            return;
        }
        const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        applyTheme(next);
    });

    applyTheme(root.getAttribute('data-theme') || 'light');

    // 2. Mobile Navigation Drawer Toggle
    document.addEventListener('click', (event) => {
        const menuBtn = event.target.closest('[data-mobile-nav-toggle]');
        if (!menuBtn) {
            return;
        }
        const panel = document.getElementById('mobile-nav-panel');
        if (!panel) {
            return;
        }
        const expanded = menuBtn.getAttribute('aria-expanded') === 'true';
        menuBtn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
        panel.hidden = expanded;
    });

    // 3. Live Countdown Timers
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
                if (statusEl) statusEl.textContent = 'Agenda sedang berlangsung atau telah dimulai';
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
    setInterval(updateCountdowns, 1000);

    // 4. Instant Blade-Fragment Filtering & Live Search (No Full Reload)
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
                container.style.opacity = '0.58';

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
                        container.innerHTML = html;
                        window.history.replaceState({}, '', url);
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
                    }, 260);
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

    // 5. Article Reading Progress & Font Scale Controls + Copy Share Link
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
                currentScale = Math.min(1.25, +(currentScale + 0.08).toFixed(2));
            } else if (dir === 'down') {
                currentScale = Math.max(0.9, +(currentScale - 0.08).toFixed(2));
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
                    if (labelEl) {
                        const prev = labelEl.textContent;
                        labelEl.textContent = 'Tautan tersalin';
                        setTimeout(() => {
                            labelEl.textContent = prev;
                        }, 2000);
                    }
                });
            }
        }
    });

    // 6. Interactive Calendar Day Selection (Agenda Page)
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
            if (headingEl) {
                headingEl.textContent = readableDate || dateKey;
            }
            if (!listEl) {
                return;
            }

            if (!matched.length) {
                listEl.innerHTML = '<p class="text-sm text-ink-muted py-4">Tidak ada agenda terjadwal pada tanggal ini. Pilih tanggal bertanda merah atau hijau pada kalender untuk melihat rincian kegiatan.</p>';
                return;
            }

            listEl.innerHTML = matched
                .map(
                    (ev) => `
                <article class="py-4 border-b border-rule last:border-b-0 space-y-2.5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="editorial-tag editorial-tag-vermilion">${escapeHtml(ev.category)}</span>
                        <span class="text-xs font-medium text-ink-muted">${escapeHtml(ev.timing_label)}</span>
                    </div>
                    <h3 class="font-editorial text-lg font-bold leading-snug text-ink">
                        <a href="${escapeAttr(ev.detail_url)}" class="hover:text-accent underline-offset-4 hover:underline">${escapeHtml(ev.title)}</a>
                    </h3>
                    <p class="text-sm text-ink-secondary">${escapeHtml(ev.description)}</p>
                    <dl class="text-xs text-ink-muted space-y-1 pt-1">
                        <div><strong class="text-ink">Waktu:</strong> ${escapeHtml(ev.starts_label)}</div>
                        <div><strong class="text-ink">Lokasi:</strong> ${escapeHtml(ev.location)}</div>
                        <div><strong class="text-ink">Sasaran:</strong> ${escapeHtml(ev.scope)}</div>
                    </dl>
                    <div class="flex flex-wrap gap-2 pt-2">
                        <a href="${escapeAttr(ev.detail_url)}" class="btn-press-ink text-xs py-1.5 px-3">Detail &amp; Kehadiran</a>
                        <a href="${escapeAttr(ev.gcal_url)}" target="_blank" rel="noopener noreferrer" class="btn-press-outline text-xs py-1.5 px-3">Simpan ke Google Calendar</a>
                        <a href="${escapeAttr(ev.ics_url)}" class="btn-press-outline text-xs py-1.5 px-3">Unduh .ics</a>
                    </div>
                </article>`
                )
                .join('');
        }

        document.addEventListener('click', (event) => {
            const cell = event.target.closest('[data-calendar-date]');
            if (!cell) {
                return;
            }
            document.querySelectorAll('[data-calendar-date]').forEach((btn) => {
                btn.classList.remove('ring-2', 'ring-accent');
            });
            cell.classList.add('ring-2', 'ring-accent');
            renderDayEvents(
                cell.getAttribute('data-calendar-date'),
                cell.getAttribute('data-calendar-label')
            );
        });
    }

    // 7. Quick-fill Demo Account Buttons on Login Page
    document.addEventListener('click', (event) => {
        const demoBtn = event.target.closest('[data-demo-email]');
        if (!demoBtn) {
            return;
        }
        const emailInput = document.querySelector('input[name="email"]');
        const passInput = document.querySelector('input[name="password"]');
        if (emailInput && passInput) {
            emailInput.value = demoBtn.getAttribute('data-demo-email') || '';
            passInput.value = demoBtn.getAttribute('data-demo-password') || 'password123';
            emailInput.focus();
        }
    });

    // 8. Rich Editorial Toolbar & Live Word/Reading-Time Estimator on Post Composer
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

    // Cover Preset Live Preview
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
