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
    <h2>Mes QR codes</h2>

    @if (session('success'))
        <div style="padding: 10px; margin-bottom: 12px; background: #dcfce7; color: #166534; border-radius: 6px;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="padding: 10px; margin-bottom: 12px; background: #fee2e2; color: #991b1b; border-radius: 6px;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Code court</th>
                    <th>Scans</th>
                    <th>Quota max</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($qrCodes as $qr)
                    <tr>
                        <td>{{ $qr->titre }}</td>
                        <td><code>{{ $qr->code_court }}</code></td>
                        <td>{{ $qr->nb_scans_actuel }}</td>
                        <td>{{ $qr->nb_scans_max > 0 ? $qr->nb_scans_max : 'Illimité (0)' }}</td>
                        <td>
                            <span style="font-weight: bold; color: {{ $qr->statut === 'ACTIF' ? '#16a34a' : '#dc2626' }};">
                                {{ $qr->statut }}
                            </span>
                        </td>
                        <td>
                            <button type="button"
                                onclick="ouvrirModalQuota({{ $qr->id }}, '{{ addslashes($qr->titre) }}', '{{ $qr->code_court }}', {{ $qr->nb_scans_actuel }}, {{ $qr->nb_scans_max }})">
                                Ajuster le quota
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Aucun QR code trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div id="quotaModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); align-items:center; justify-content:center; z-index:999;">
    <div style="background:#fff; padding:20px; border-radius:8px; max-width:420px; width:90%;">
        <h3 style="margin-top:0;">Ajuster le quota du QR code</h3>
        <p id="quotaModalInfo" style="font-size:14px; color:#4b5563;"></p>

        <form id="quotaModalForm" method="POST" action="" style="flex-direction: column;">
            @csrf
            @method('PATCH')

            <div style="margin-bottom:14px;">
                <label for="nb_scans_max" style="display:block; margin-bottom:6px; font-weight:bold;">
                    Nouveau quota maximum (0 = illimité) :
                </label>
                <input type="number" id="nb_scans_max" name="nb_scans_max" min="0" required style="width:100%; padding:8px;">
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="fermerModalQuota()">Annuler</button>
                <button type="submit">Enregistrer et réactiver</button>
            </div>
        </form>
    </div>
</div>

<script>
    function ouvrirModalQuota(id, titre, codeCourt, actuel, max) {
        const modal = document.getElementById('quotaModal');
        const form = document.getElementById('quotaModalForm');
        const info = document.getElementById('quotaModalInfo');
        const input = document.getElementById('nb_scans_max');

        form.action = `/dashboard/qr-codes/${id}/quota`;
        info.textContent = `${titre} (${codeCourt}) — Scans actuels : ${actuel}. Le statut repassera automatiquement à ACTIF.`;
        input.value = max > actuel ? max : actuel + 1;
        modal.style.display = 'flex';
    }

    function fermerModalQuota() {
        document.getElementById('quotaModal').style.display = 'none';
    }
</script>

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