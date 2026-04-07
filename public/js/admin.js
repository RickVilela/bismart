/* ============================================================
   BI Smart Lab — admin.js
   Comportamentos específicos do painel administrativo
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

    /* ── CONFIRM DELETE ───────────────────────────────────── */
    document.querySelectorAll('.confirm-delete').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            const label = this.closest('tr')
                ? this.closest('tr').querySelector('td:nth-child(2)')?.textContent?.trim()
                : null;
            const msg = label
                ? `Tem certeza que deseja remover "${label}"? Esta ação não pode ser desfeita.`
                : 'Tem certeza que deseja remover este item? Esta ação não pode ser desfeita.';

            if (!confirm(msg)) {
                e.preventDefault();
            }
        });
    });

    /* ── EMBED PREVIEW ────────────────────────────────────── */
    const urlInput   = document.getElementById('embed_url');
    const previewBtn = document.getElementById('previewEmbedBtn');
    const previewBox = document.getElementById('embedPreview');

    if (urlInput && previewBtn && previewBox) {
        previewBtn.addEventListener('click', function () {
            const url = urlInput.value.trim();
            if (!url) {
                previewBox.innerHTML = '<span style="color:var(--muted);font-size:13px;">⚠️ Informe uma URL primeiro.</span>';
                return;
            }
            if (!url.startsWith('http')) {
                previewBox.innerHTML = '<span style="color:#f87171;font-size:13px;">⚠️ A URL deve começar com https://</span>';
                return;
            }
            previewBox.innerHTML = `
                <div style="text-align:center;padding:16px;color:var(--muted);font-size:13px;">Carregando...</div>
                <iframe
                    src="${url}"
                    style="width:100%;height:300px;border:none;border-radius:8px;display:block;"
                    allowfullscreen
                    title="Preview">
                </iframe>`;
        });
    }

    /* ── ICON EMOJI PREVIEW ───────────────────────────────── */
    const iconInput   = document.getElementById('icon');
    const iconPreview = document.getElementById('iconPreview');

    if (iconInput && iconPreview) {
        iconInput.addEventListener('input', function () {
            iconPreview.textContent = this.value || '📊';
        });
    }

    /* ── AUTO-DISMISS FLASH MESSAGES ─────────────────────── */
    const alerts = document.querySelectorAll('.alert-success, .alert-error');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity .5s ease';
            alert.style.opacity = '0';
            setTimeout(function () { alert.remove(); }, 500);
        }, 5000);
    });

    /* ── SIDEBAR ACTIVE LINK ──────────────────────────────── */
    const currentPath = window.location.pathname;
    document.querySelectorAll('.sidebar-link').forEach(function (link) {
        const href = link.getAttribute('href') || '';
        if (href !== '/' && currentPath.startsWith(href)) {
            link.classList.add('active');
        }
    });

    /* ── TABLE ROW CLICK (vai para editar) ───────────────── */
    document.querySelectorAll('tr[data-edit-url]').forEach(function (row) {
        row.style.cursor = 'pointer';
        row.addEventListener('click', function (e) {
            // Não navega se clicou num botão/link
            if (e.target.closest('button, a, form')) return;
            window.location.href = this.dataset.editUrl;
        });
    });

    /* ── CHAR COUNT PARA TEXTAREA ─────────────────────────── */
    document.querySelectorAll('textarea[maxlength]').forEach(function (ta) {
        const max     = parseInt(ta.getAttribute('maxlength'));
        const counter = document.createElement('div');
        counter.style.cssText = 'font-size:12px;color:var(--muted);text-align:right;margin-top:4px;';
        ta.parentNode.insertBefore(counter, ta.nextSibling);

        function update() {
            const remaining = max - ta.value.length;
            counter.textContent = `${ta.value.length} / ${max} caracteres`;
            counter.style.color = remaining < 50 ? '#f87171' : 'var(--muted)';
        }
        ta.addEventListener('input', update);
        update();
    });

    /* ── SEARCH/FILTER TABLE ──────────────────────────────── */
    const searchInput = document.getElementById('tableSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const query = this.value.toLowerCase().trim();
            document.querySelectorAll('table tbody tr').forEach(function (row) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        });
    }

});
