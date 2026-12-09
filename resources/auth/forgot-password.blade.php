{{-- Étape 1 de "Mot de passe oublié" : saisie de l'email --}}
<h1>Mot de passe oublié</h1>
<p>Entrez votre adresse email : nous vous enverrons un lien pour choisir un nouveau mot de passe.</p>

<form method="POST" action="{{ route('password.email') }}">
    @csrf
    {{-- Confirmation d'envoi (renvoyée par le contrôleur) --}}
    @if (session('status')) <p>{{ session('status') }}</p> @endif
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
    <button type="submit">Envoyer le lien</button>
    @error('email') <p>{{ $message }}</p> @enderror
</form>
<p><a href="{{ route('login') }}">Retour à la connexion</a></p>
