/* ============================================================
   BI Smart Lab — app.js  (Tailwind edition)
   JS vanilla — sem dependências externas
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

    /* ── SCROLL PROGRESS ──────────────────────────────────── */
    const progress = document.getElementById('scrollProgress');
    function updateProgress() {
        if (!progress) return;
        const pct = window.scrollY / (document.documentElement.scrollHeight - window.innerHeight) * 100;
        progress.style.width = pct + '%';
    }

    /* ── NAVBAR SCROLL ────────────────────────────────────── */
    const navbar = document.getElementById('mainNav');
    function updateNavbar() {
        if (!navbar) return;
        navbar.classList.toggle('navbar-scrolled', window.scrollY > 40);
    }

    window.addEventListener('scroll', () => {
        updateProgress();
        updateNavbar();
        revealOnScroll();
    }, { passive: true });

    updateNavbar();
    updateProgress();

    /* ── FAQ ACCORDION ────────────────────────────────────── */
    document.querySelectorAll('.faq-question').forEach(btn => {
        btn.addEventListener('click', function () {
            const answer = this.nextElementSibling;
            const isOpen = this.classList.contains('open');
            document.querySelectorAll('.faq-question').forEach(q => q.classList.remove('open'));
            document.querySelectorAll('.faq-answer').forEach(a => a.classList.remove('open'));
            if (!isOpen) {
                this.classList.add('open');
                if (answer) answer.classList.add('open');
            }
        });
    });

    /* ── MODAL ────────────────────────────────────────────── */
    window.openModel = function (name, category, url) {
        const overlay = document.getElementById('modelModal');
        if (!overlay) return;
        document.getElementById('modalTitle').textContent = name;
        const meta = document.getElementById('modalMeta');
        if (meta) meta.textContent = category;
        const body = document.getElementById('modalBody');
        if (url && url.startsWith('http')) {
            body.innerHTML = `<iframe src="${url}" class="w-full border-0 block" style="height:520px" allowfullscreen title="${name}"></iframe>`;
        } else {
            body.innerHTML = `<div class="flex flex-col items-center justify-center gap-4 text-center py-20 opacity-50">
                <div style="font-size:60px">📊</div>
                <div class="font-semibold text-white">${name}</div>
                <div class="text-sm">URL de embed não configurada.</div>
            </div>`;
        }
        overlay.classList.add('open');
        document.body.style.overflow = 'hidden';
    };

    window.closeModal = function () {
        const overlay = document.getElementById('modelModal');
        if (!overlay) return;
        overlay.classList.remove('open');
        document.getElementById('modalBody').innerHTML = '';
        document.body.style.overflow = '';
    };

    document.getElementById('modelModal')?.addEventListener('click', function (e) {
        if (e.target === this) closeModal();
    });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

    /* ── TOAST ────────────────────────────────────────────── */
    window.showToast = function (msg, type = 'success') {
        let wrap = document.getElementById('toastWrap');
        if (!wrap) {
            wrap = document.createElement('div');
            wrap.id = 'toastWrap';
            wrap.className = 'fixed bottom-6 right-6 z-50 flex flex-col gap-3';
            document.body.appendChild(wrap);
        }
        const t = document.createElement('div');
        t.className = `toast rounded-2xl px-5 py-4 text-sm font-medium text-white shadow-2xl min-w-56 ${
            type === 'error'
                ? 'bg-gradient-to-r from-red-900 to-red-700'
                : 'bg-gradient-to-r from-violet-700 to-fuchsia-600'
        }`;
        t.textContent = msg;
        wrap.appendChild(t);
        requestAnimationFrame(() => requestAnimationFrame(() => t.classList.add('show')));
        setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 400); }, 3800);
    };

    /* ── SCROLL REVEAL ────────────────────────────────────── */
    const reveals = document.querySelectorAll('[data-reveal]');
    function revealOnScroll() {
        const vp = window.innerHeight * 0.9;
        reveals.forEach(el => {
            if (el.getBoundingClientRect().top < vp) el.classList.add('revealed');
        });
    }
    revealOnScroll();

    /* ── SMOOTH SCROLL ────────────────────────────────────── */
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', function (e) {
            const t = document.querySelector(this.getAttribute('href'));
            if (t) { e.preventDefault(); t.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
        });
    });

    /* ── CONTATO AJAX ─────────────────────────────────────── */
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            const btn = this.querySelector('[type="submit"]');
            const orig = btn.textContent;
            btn.disabled = true; btn.textContent = 'Enviando…';
            try {
                const res  = await fetch(this.action, { method: 'POST', body: new FormData(this), headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                const data = await res.json();
                if (data.success) { showToast('✅ Mensagem enviada! Retornamos em breve.'); this.reset(); }
                else showToast('⚠️ Verifique os campos.', 'error');
            } catch { showToast('❌ Erro ao enviar.', 'error'); }
            finally { btn.disabled = false; btn.textContent = orig; }
        });
    }

    /* ── COUNTER ANIMATION ────────────────────────────────── */
    const counters = document.querySelectorAll('[data-count]');
    if (counters.length) {
        const io = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const el  = entry.target;
                const end = parseFloat(el.dataset.count);
                const dur = 1600;
                const start = performance.now();
                function step(now) {
                    const p = Math.min((now - start) / dur, 1);
                    const e = 1 - Math.pow(1 - p, 3);
                    el.textContent = end % 1 !== 0 ? (end * e).toFixed(1) : Math.floor(end * e);
                    if (p < 1) requestAnimationFrame(step); else el.textContent = end;
                }
                requestAnimationFrame(step);
                io.unobserve(el);
            });
        }, { threshold: 0.5 });
        counters.forEach(c => io.observe(c));
    }

    /* ── ADMIN: CONFIRM DELETE ────────────────────────────── */
    document.querySelectorAll('.confirm-delete').forEach(btn => {
        btn.addEventListener('click', function (e) {
            const name = this.closest('tr')?.querySelector('td:nth-child(2)')?.textContent?.trim() || 'este item';
            if (!confirm(`Remover "${name}"? Esta ação não pode ser desfeita.`)) e.preventDefault();
        });
    });

    /* ── ADMIN: EMBED PREVIEW ─────────────────────────────── */
    const urlInput   = document.getElementById('embed_url');
    const previewBtn = document.getElementById('previewEmbedBtn');
    const previewBox = document.getElementById('embedPreview');
    if (urlInput && previewBtn && previewBox) {
        previewBtn.addEventListener('click', () => {
            const url = urlInput.value.trim();
            if (!url || !url.startsWith('http')) {
                previewBox.innerHTML = '<p class="text-sm opacity-50 text-center py-8">⚠️ Informe uma URL válida.</p>';
                return;
            }
            previewBox.innerHTML = `<iframe src="${url}" class="w-full rounded-xl border-0" style="height:300px" allowfullscreen></iframe>`;
        });
    }

    /* ── ADMIN: TABLE SEARCH ──────────────────────────────── */
    const tableSearch = document.getElementById('tableSearch');
    if (tableSearch) {
        tableSearch.addEventListener('input', function () {
            const q = this.value.toLowerCase().trim();
            document.querySelectorAll('[data-search]').forEach(el => {
                el.style.display = (el.dataset.search || '').includes(q) ? '' : 'none';
            });
        });
    }

    /* ── ADMIN: AUTO DISMISS ALERTS ───────────────────────── */
    document.querySelectorAll('[data-alert]').forEach(el => {
        setTimeout(() => {
            el.style.transition = 'opacity .5s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        }, 5000);
    });

});
