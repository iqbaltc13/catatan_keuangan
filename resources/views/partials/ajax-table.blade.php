<script>
(function () {
    const SEL = '[data-ajax-table]';
    let current = location.pathname + location.search;

    // selalu pakai path relatif (aman dari masalah http/https di belakang proxy)
    const rel = url => { const u = new URL(url, location.href); return u.pathname + u.search; };

    async function load(url, push) {
        const target = rel(url);
        const wrap = document.querySelector(SEL);
        if (!wrap) { location.href = target; return; }

        wrap.style.opacity = '.5';
        wrap.style.pointerEvents = 'none';
        try {
            const res = await fetch(target, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' } });
            const landed = new URL(res.url).pathname;
            if (!res.ok || landed !== new URL(target, location.href).pathname) { location.href = target; return; }

            const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
            const fresh = doc.querySelector(SEL);
            if (!fresh) { location.href = target; return; }

            wrap.replaceWith(document.adoptNode(fresh));
            if (push) history.pushState({}, '', target);
            current = target;
        } catch (e) {
            location.href = target;
        } finally {
            const w = document.querySelector(SEL);
            if (w) { w.style.opacity = ''; w.style.pointerEvents = ''; }
        }
    }

    // klik judul kolom (urutan) dan tombol halaman
    document.addEventListener('click', ev => {
        if (ev.defaultPrevented || ev.button !== 0 || ev.metaKey || ev.ctrlKey || ev.shiftKey || ev.altKey) return;
        const a = ev.target.closest(SEL + ' thead a, ' + SEL + ' .pagination a');
        if (!a || !a.href || a.target === '_blank') return;
        ev.preventDefault();
        load(a.href, true);
    });

    // form filter dan pilihan jumlah data per halaman
    document.addEventListener('submit', ev => {
        const form = ev.target;
        if (!form.matches('form[data-ajax-form], form.table-length-form')) return;
        ev.preventDefault();

        const params = new URLSearchParams(new FormData(form));
        for (const [k, v] of [...params]) if (v === '') params.delete(k);
        params.delete('page');

        if (!form.classList.contains('table-length-form')) {
            // form filter: pertahankan urutan & jumlah per halaman yang sedang aktif
            const cur = new URLSearchParams(location.search);
            ['sort', 'dir', 'per_page'].forEach(k => { params.delete(k); if (cur.has(k)) params.set(k, cur.get(k)); });
        }

        const qs = params.toString();
        load((form.getAttribute('action') || location.pathname) + (qs ? '?' + qs : ''), true);
    });

    // tombol Back / Forward
    window.addEventListener('popstate', () => {
        const now = location.pathname + location.search;
        if (now !== current && document.querySelector(SEL)) load(now, false);
    });
})();
</script>
