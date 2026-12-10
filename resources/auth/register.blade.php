{{-- Formulaire d'inscription (version minimale, à restyler par la tâche 10) --}}
<form method="POST" action="{{ route('register') }}">
    @csrf
    <input type="text" name="name" value="{{ old('name') }}" placeholder="Nom" required>
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
    <input type="password" name="password" placeholder="Mot de passe" required>

    {{-- Le nom "password_confirmation" est exigé par la règle 'confirmed' --}}
    <input type="password" name="password_confirmation" placeholder="Confirmer le mot de passe" required>
    <button type="submit">Créer mon compte</button>

    {{-- Liste toutes les erreurs de validation --}}
    @foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
</form>
