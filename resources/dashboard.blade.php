{{-- Page PROVISOIRE : sera remplacée par le vrai tableau de bord (tâche 9) --}}
<h1>Tableau de bord (provisoire)</h1>
@if (session('status')) <p>{{ session('status') }}</p> @endif

{{-- auth()->user() donne accès à l'utilisateur connecté --}}
<p>Connecté en tant que {{ auth()->user()->name }} ({{ auth()->user()->role }})</p>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Déconnexion</button>
</form>
