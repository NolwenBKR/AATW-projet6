{{-- Formulaire d'inscription (minimal, à restyler par la tâche 10) --}}
<form method="POST" action="{{ route('register') }}">
    @csrf
    <input type="text" name="nom" value="{{ old('nom') }}" placeholder="Nom" required>
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
    <input type="password" name="password" placeholder="Mot de passe" required>
    {{-- "password_confirmation" : nom exigé par la règle 'confirmed' --}}
    <input type="password" name="password_confirmation" placeholder="Confirmer le mot de passe" required>
    <button type="submit">Créer mon compte</button>

    @foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
</form>
