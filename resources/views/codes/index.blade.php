@extends('layouts.app')
@section('titre', 'Mes codes')

@section('contenu')
<h1>Mes codes</h1>
<p><a class="btn" href="{{ route('codes.create') }}">+ Nouveau QR code</a></p>

@forelse ($codes as $qr)
  <div class="card">
    <div class="table-wrap">
      <table>
        <tr>
          <td style="width:130px">
            <img src="{{ url('/qr/'.$qr->code_court.'/png') }}" alt="QR {{ $qr->code_court }}" width="120" height="120">
          </td>
          <td>
            <strong>{{ $qr->titre }}</strong>
            <span class="badge {{ $qr->statut }}">{{ $qr->statut }}</span><br>
            Type : {{ $qr->type }}<br>
            @if ($qr->type !== 'WIFI')
              Lien : <a href="{{ url('/q/'.$qr->code_court) }}" target="_blank">{{ url('/q/'.$qr->code_court) }}</a><br>
            @endif
            Scans : {{ $qr->nb_scans_actuel }} / {{ $qr->nb_scans_max > 0 ? $qr->nb_scans_max : 'illimité' }}
            @if ($qr->date_expiration) <br>Expire le : {{ $qr->date_expiration->format('d/m/Y H:i') }} @endif
            <br>
            Télécharger :
            <a href="{{ url('/qr/'.$qr->code_court.'/png') }}" download>PNG</a> |
            <a href="{{ url('/qr/'.$qr->code_court.'/svg') }}" download>SVG</a> |
            <a href="{{ url('/qr/'.$qr->code_court.'/pdf') }}" download>PDF</a>
          </td>
          <td>
            <form class="inline" method="POST" action="{{ route('codes.quota', $qr) }}">
              @csrf @method('PATCH')
              <input type="number" name="nb_scans_max" min="0" value="{{ $qr->nb_scans_max }}" title="0 = illimité">
              <button class="btn" type="submit">Ajuster le quota</button>
            </form><br>

            @if ($qr->statut !== 'EXPIRE')
              <form class="inline" method="POST" action="{{ route('codes.pause', $qr) }}">
                @csrf @method('PATCH')
                <button class="btn btn-sec" type="submit">{{ $qr->statut === 'ACTIF' ? 'Mettre en pause' : 'Réactiver' }}</button>
              </form>
            @endif

            <form class="inline" method="POST" action="{{ route('codes.destroy', $qr) }}"
                  onsubmit="return confirm('Supprimer ce QR code et tout son historique de scans ?')">
              @csrf @method('DELETE')
              <button class="btn btn-danger" type="submit">Supprimer</button>
            </form>
          </td>
        </tr>
      </table>
    </div>
  </div>
@empty
  <div class="card">Vous n'avez pas encore de QR code. <a href="{{ route('codes.create') }}">Créez le premier.</a></div>
@endforelse

@if ($codes->hasPages())
  <p>
    @if ($codes->previousPageUrl()) <a class="btn btn-sec" href="{{ $codes->previousPageUrl() }}">← Précédent</a> @endif
    Page {{ $codes->currentPage() }} / {{ $codes->lastPage() }}
    @if ($codes->nextPageUrl()) <a class="btn btn-sec" href="{{ $codes->nextPageUrl() }}">Suivant →</a> @endif
  </p>
@endif
@endsection
