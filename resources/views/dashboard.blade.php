<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tableau de bord des scans</title>
  <style>
    body{font-family:sans-serif;margin:20px;background:#f5f6fa}
    .card{background:#fff;padding:16px;border-radius:8px;margin-bottom:16px}
    .grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
    table{width:100%;border-collapse:collapse}
    th,td{padding:8px;border-bottom:1px solid #eee;text-align:left}
    form{display:flex;flex-wrap:wrap;gap:8px}
    .table-wrap{overflow-x:auto}
    @media(max-width:800px){.grid{grid-template-columns:1fr}}
  </style>
</head>
<body>
<h1>Tableau de bord des scans</h1>

<div class="card">
  <form id="filters">
    <input type="number" name="qr_id" placeholder="ID du QR">
    <input type="date" name="from">
    <input type="date" name="to">
    <select name="granularity">
      <option value="day">Jour</option>
      <option value="week">Semaine</option>
      <option value="month">Mois</option>
    </select>
    <select name="level">
      <option value="country">Par pays</option>
      <option value="city">Par ville</option>
    </select>
    <input type="text" name="country" placeholder="Pays">
    <input type="text" name="ip" placeholder="IP">
    <button type="submit">Appliquer</button>
    <button type="button" id="reset">Réinitialiser</button>
  </form>
</div>

<div class="card">
  <strong>Scans valides :</strong> <span id="validCount">0</span>
  &nbsp;|&nbsp;
  <strong>Scans bloqués :</strong> <span id="blockedCount">0</span>
</div>

<div class="grid">
  <div class="card"><h3>Scans par période (valides)</h3><canvas id="periodChart"></canvas></div>
  <div class="card"><h3>Scans par zone (valides)</h3><canvas id="zoneChart"></canvas></div>
</div>

<div class="card">
  <h3>Historique</h3>
  <button id="csv">Exporter CSV</button>
  <button id="pdf">Exporter PDF</button>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Date</th><th>QR</th><th>IP</th><th>Pays</th><th>Ville</th><th>Statut</th></tr></thead>
      <tbody id="rows"></tbody>
    </table>
  </div>
  <p id="empty" style="display:none">Aucun scan trouvé.</p>
  <button id="prev">Précédent</button>
  <span id="pageInfo"></span>
  <button id="next">Suivant</button>
</div>

<script src="{{ asset('js/chart.umd.min.js') }}"></script>
<script>
const form = document.getElementById('filters');

const qs = (extra = {}) => {
  const p = new URLSearchParams(new FormData(form));
  Object.entries(extra).forEach(([k, v]) => p.set(k, v));
  for (const [k, v] of [...p]) if (v === '') p.delete(k);
  return p.toString();
};

const getJSON = async url => {
  const r = await fetch(url, { headers: { Accept: 'application/json' } });
  if (!r.ok) throw new Error('Erreur ' + r.status);
  return r.json();
};

let periodChart, zoneChart, page = 1, lastPage = 1;

async function loadPeriod() {
  try {
    const d = await getJSON('/dashboard/stats/by-period?' + qs());
    periodChart?.destroy();
    periodChart = new Chart(document.getElementById('periodChart'), {
      type: 'line',
      data: {
        labels: d.map(x => x.period),
        datasets: [{ label: 'Scans', data: d.map(x => x.total), tension: .3, fill: true }]
      }
    });
  } catch (e) { console.error('Période', e); alert('Graphique période : ' + e.message); }
}

async function loadZone() {
  try {
    const d = await getJSON('/dashboard/stats/by-zone?' + qs());
    zoneChart?.destroy();
    zoneChart = new Chart(document.getElementById('zoneChart'), {
      type: 'bar',
      data: {
        labels: d.map(x => x.zone),
        datasets: [{ label: 'Scans', data: d.map(x => x.total) }]
      }
    });
  } catch (e) { console.error('Zone', e); alert('Graphique zone : ' + e.message); }
}

async function loadHistory() {
  try {
    const r = await getJSON('/dashboard/scans?' + qs({ page }));
    lastPage = r.last_page;
    document.getElementById('rows').innerHTML = r.data.map(s =>
      `<tr><td>${s.scanned_at}</td><td>${s.qr_id}</td>
       <td>${s.ip_address ?? ''}</td><td>${s.country ?? ''}</td><td>${s.city ?? ''}</td>
       <td>${s.bloque ? 'Bloqué' : 'Valide'}</td></tr>`
    ).join('');
    document.getElementById('empty').style.display = r.data.length ? 'none' : 'block';
    document.getElementById('pageInfo').textContent =
      `Page ${r.current_page} / ${r.last_page} (${r.total} scans)`;
  } catch (e) { console.error('Historique', e); alert('Historique : ' + e.message); }
}

async function loadSummary() {
  try {
    const d = await getJSON('/dashboard/stats/summary?' + qs());
    document.getElementById('validCount').textContent = d.valides;
    document.getElementById('blockedCount').textContent = d.bloques;
  } catch (e) { console.error('Compteurs', e); alert('Compteurs : ' + e.message); }
}

function loadAll() { loadPeriod(); loadZone(); loadHistory(); loadSummary(); }

form.addEventListener('submit', e => { e.preventDefault(); page = 1; loadAll(); });
document.getElementById('reset').onclick = () => { form.reset(); page = 1; loadAll(); };
document.getElementById('prev').onclick = () => { if (page > 1) { page--; loadHistory(); } };
document.getElementById('next').onclick = () => { if (page < lastPage) { page++; loadHistory(); } };
document.getElementById('csv').onclick = () => location.href = '/dashboard/scans/export?' + qs({ format: 'csv' });
document.getElementById('pdf').onclick = () => location.href = '/dashboard/scans/export?' + qs({ format: 'pdf' });

loadAll();
</script>
</body>
</html>