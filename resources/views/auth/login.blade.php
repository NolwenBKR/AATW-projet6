{{-- Formulaire de connexion (minimal, à restyler par la tâche 10 : UI/UX) --}}
<form method="POST" action="{{ route('login') }}">
    @csrf {{-- jeton de sécurité obligatoire dans tout formulaire POST --}}

    @if (session('status')) <p>{{ session('status') }}</p> @endif

    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
    <input type="password" name="password" placeholder="Mot de passe" required>
    <label><input type="checkbox" name="remember"> Se souvenir de moi</label>
    <button type="submit">Connexion</button>

    @error('email') <p>{{ $message }}</p> @enderror

    <p><a href="{{ route('password.request') }}">Mot de passe oublié ?</a></p>
    <p><a href="{{ route('register') }}">Créer un compte</a></p>
</form>
