<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const PALETTE = ['#1abc9c', '#4a81d4', '#f1556c', '#f7b84b', '#6c757d', '#9b59b6', '#34495e', '#e67e22', '#3bafda', '#98a6ad'];
const fmtRp = n => 'Rp ' + Number(n).toLocaleString('id-ID');

function emptyNote(el) {
    const p = document.createElement('p');
    p.className = 'text-muted text-center my-4';
    p.textContent = 'Belum ada data.';
    el.replaceWith(p);
}

/** d = {labels:[], data:[]}; urlOf(index) => url|null (klik irisan untuk melihat transaksinya) */
function renderDoughnut(id, d, urlOf) {
    const el = document.getElementById(id);
    if (!el) return;
    if (!d.labels.length) return emptyNote(el);
    new Chart(el, {
        type: 'doughnut',
        data: { labels: d.labels, datasets: [{ data: d.data, backgroundColor: PALETTE, borderWidth: 1 }] },
        options: {
            plugins: {
                legend: { position: 'bottom' },
                tooltip: { callbacks: { label: c => ' ' + c.label + ': ' + fmtRp(c.parsed) } },
            },
            onClick: (e, els) => {
                if (!els.length || !urlOf) return;
                const u = urlOf(els[0].index);
                if (u) window.location.href = u;
            },
        },
    });
}
</script>
