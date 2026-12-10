{{-- Étape 3 de "Mot de passe oublié" : choix du nouveau mot de passe (page ouverte depuis le lien de l'email) --}}
<h1>Nouveau mot de passe</h1>

<form method="POST" action="{{ route('password.update') }}">
    @csrf
    {{-- Jeton secret reçu dans le lien : prouve que la demande vient bien de l'email --}}
    <input type="hidden" name="token" value="{{ $token }}">
    <input type="email" name="email" value="{{ old('email', $email) }}" placeholder="Email" required>
    <input type="password" name="password" placeholder="Nouveau mot de passe" required>
    <input type="password" name="password_confirmation" placeholder="Confirmer le mot de passe" required>
    <button type="submit">Modifier le mot de passe</button>
    @foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
</form>
