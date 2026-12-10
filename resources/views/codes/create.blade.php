@extends('layouts.app')
@section('titre', 'Nouveau QR code')

@section('contenu')
<h1>Nouveau QR code</h1>

<form class="card" method="POST" action="{{ route('codes.store') }}">
  @csrf

  <label for="titre">Titre</label>
  <input type="text" id="titre" name="titre" value="{{ old('titre') }}" required maxlength="150">

  <label for="type">Type de contenu</label>
  <select id="type" name="type">
    @foreach (['URL' => 'Lien (URL)', 'TEXTE' => 'Texte', 'EMAIL' => 'Email', 'WIFI' => 'Wi-Fi', 'VCARD' => 'Carte de visite (vCard)'] as $val => $lib)
      <option value="{{ $val }}" @selected(old('type', 'URL') === $val)>{{ $lib }}</option>
    @endforeach
  </select>

  <div data-type="URL">
    <label for="url">Adresse du site</label>
    <input type="url" id="url" name="url" value="{{ old('url') }}" placeholder="https://exemple.com">
  </div>

  <div data-type="TEXTE">
    <label for="texte">Texte</label>
    <textarea id="texte" name="texte" rows="4" maxlength="1000" style="width:100%;max-width:480px">{{ old('texte') }}</textarea>
  </div>

  <div data-type="EMAIL">
    <label for="email">Adresse email</label>
    <input type="email" id="email" name="email" value="{{ old('email') }}">
  </div>

  <div data-type="WIFI">
    <label for="wifi_ssid">Nom du réseau (SSID)</label>
    <input type="text" id="wifi_ssid" name="wifi_ssid" value="{{ old('wifi_ssid') }}">
    <label for="wifi_password">Mot de passe</label>
    <input type="text" id="wifi_password" name="wifi_password" value="{{ old('wifi_password') }}">
    <label for="wifi_securite">Sécurité</label>
    <select id="wifi_securite" name="wifi_securite">
      @foreach (['WPA' => 'WPA/WPA2', 'WEP' => 'WEP', 'nopass' => 'Aucune'] as $val => $lib)
        <option value="{{ $val }}" @selected(old('wifi_securite', 'WPA') === $val)>{{ $lib }}</option>
      @endforeach
    </select>
    <p><small>Un QR Wi-Fi contient directement les identifiants : ses scans ne peuvent pas être comptés.</small></p>
  </div>

  <div data-type="VCARD">
    <label for="vcard_nom">Nom complet</label>
    <input type="text" id="vcard_nom" name="vcard_nom" value="{{ old('vcard_nom') }}">
    <label for="vcard_tel">Téléphone</label>
    <input type="text" id="vcard_tel" name="vcard_tel" value="{{ old('vcard_tel') }}">
    <label for="vcard_email">Email</label>
    <input type="email" id="vcard_email" name="vcard_email" value="{{ old('vcard_email') }}">
  </div>

  <h3>Limites</h3>
  <label for="nb_scans_max">Nombre de scans autorisés (0 = illimité)</label>
  <input type="number" id="nb_scans_max" name="nb_scans_max" min="0" value="{{ old('nb_scans_max', 0) }}">

  <label for="date_expiration">Date d'expiration (facultatif)</label>
  <input type="date" id="date_expiration" name="date_expiration" value="{{ old('date_expiration') }}">

  <h3>Apparence</h3>
  <label for="couleur_points">Couleur des points</label>
  <input type="color" id="couleur_points" name="couleur_points" value="{{ old('couleur_points', '#000000') }}">
  <label for="couleur_fond">Couleur du fond</label>
  <input type="color" id="couleur_fond" name="couleur_fond" value="{{ old('couleur_fond', '#FFFFFF') }}">
  <p><small>Gardez un fort contraste (points foncés sur fond clair) pour que le QR reste lisible.</small></p>

  <p><button class="btn" type="submit">Créer le QR code</button>
  <a class="btn btn-sec" href="{{ route('codes.index') }}">Annuler</a></p>
</form>

<script>
  // Affiche seulement les champs du type choisi
  const select = document.getElementById('type');
  function majChamps() {
    document.querySelectorAll('[data-type]').forEach(function (bloc) {
      bloc.style.display = bloc.dataset.type === select.value ? 'block' : 'none';
    });
  }
  select.addEventListener('change', majChamps);
  majChamps();
</script>
@endsection
