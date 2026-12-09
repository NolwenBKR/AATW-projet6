{{-- Formulaire de connexion (version minimale, à restyler par la tâche 10 : UI/UX) --}}
<form method="POST" action="{{ route('login') }}">
    {{-- @csrf : jeton de sécurité obligatoire dans tout formulaire POST --}}
    @csrf

    {{-- Message de succès éventuel (ex : après un changement de mot de passe) --}}
    @if (session('status')) <p>{{ session('status') }}</p> @endif

    {{-- old('email') ré-affiche l'email saisi si la connexion a échoué --}}
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
    <input type="password" name="password" placeholder="Mot de passe" required>
    <label><input type="checkbox" name="remember"> Se souvenir de moi</label>
    <button type="submit">Connexion</button>

    {{-- Affiche l'erreur de validation liée au champ "email" --}}
    @error('email') <p>{{ $message }}</p> @enderror

    <p><a href="{{ route('password.request') }}">Mot de passe oublié ?</a></p>
    <p><a href="{{ route('register') }}">Créer un compte</a></p>
</form>
