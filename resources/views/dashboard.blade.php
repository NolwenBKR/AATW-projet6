@extends('layouts.app')
@section('titre','Tableau de bord')
@section('contenu')
<link rel="stylesheet" href="{{ asset('css/qr-studio-dashboard.css') }}">
<div class="dashboard-ui">
<div class="page-heading"><div><span class="eyebrow">VUE D’ENSEMBLE</span><h1>Tableau de bord des scans</h1><p>Suivez l’activité de vos QR codes et ajustez leurs quotas.</p></div><a class="btn" href="{{ route('codes.create') }}">＋ Nouveau QR code</a></div>

<section class="card dashboard-filters"><h2>Filtres d’analyse</h2>
  <form id="filters">
    <label>QR code (ID)<input type="number" name="qr_id" placeholder="Tous les codes"></label>
    <label>Du<input type="date" name="from"></label>
    <label>Au<input type="date" name="to"></label>
    <label>Période<select name="granularity">
      <option value="day">Jour</option>
      <option value="week">Semaine</option>
      <option value="month">Mois</option>
    </select></label>
    <label>Zone<select name="level">
      <option value="country">Par pays</option>
      <option value="city">Par ville</option>
    </select></label>
    <label>Pays<input type="text" name="country" placeholder="Pays"></label>
    <label>Adresse IP<input type="text" name="ip" placeholder="IP"></label>
    <div class="actions filter-actions"><button class="btn" type="submit">Appliquer</button>
    <button class="btn btn-sec" type="button" id="reset">Réinitialiser</button></div>
  </form>
</section>

<div class="dashboard-metrics">
  <article class="card metric"><span class="metric-icon">▦</span><p>QR codes</p><strong>{{ $qrCodes->count() }}</strong><small>Codes visibles dans votre espace</small></article>
  <article class="card metric"><span class="metric-icon green">✓</span><p>Scans valides</p><strong id="validCount">0</strong><small>Selon les filtres</small></article>
  <article class="card metric"><span class="metric-icon amber">⊘</span><p>Scans bloqués</p><strong id="blockedCount">0</strong><small>Selon les filtres</small></article>
</div>

<div class="dashboard-charts">
  <div class="card"><h3>Scans par période (valides)</h3><div class="chart-wrap"><canvas id="periodChart" aria-label="Scans par période"></canvas></div></div>
  <div class="card"><h3>Scans par zone (valides)</h3><div class="chart-wrap"><canvas id="zoneChart" aria-label="Scans par zone"></canvas></div></div>
</div>

<div class="card">
    <div class="section-heading"><div><h2>Mes QR codes</h2><p>Consultez les compteurs et ajustez les limites.</p></div><a href="{{ route('codes.index') }}">Voir mes codes →</a></div>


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
                            <button class="btn btn-sec" type="button"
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
                <button class="btn btn-sec" type="button" onclick="fermerModalQuota()">Annuler</button>
                <button class="btn" type="submit">Enregistrer et réactiver</button>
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
  <div class="section-heading"><div><h2>Historique des scans</h2><p>Consultez les interactions et exportez vos résultats.</p></div><div class="actions">
  <button class="btn btn-sec" id="csv">↓ Exporter CSV</button>
  <button class="btn btn-sec" id="pdf">↓ Exporter PDF</button></div></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Date</th><th>QR</th><th>IP</th><th>Pays</th><th>Ville</th><th>Statut</th></tr></thead>
      <tbody id="rows"></tbody>
    </table>
  </div>
  <p id="empty" style="display:none">Aucun scan trouvé.</p>
  <div class="pager"><button class="btn btn-sec" id="prev">Précédent</button>
  <span id="pageInfo"></span>
  <button class="btn btn-sec" id="next">Suivant</button></div>
</div>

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
@endsection
