{{-- Page affichée tant que l'email n'est pas vérifié --}}
<h1>Vérifiez votre adresse email</h1>
<p>Un lien de vérification a été envoyé à {{ auth()->user()->email }}. Cliquez dessus pour activer votre compte.</p>

@if (session('status')) <p>{{ session('status') }}</p> @endif

{{-- Bouton pour recevoir un nouveau lien --}}
<form method="POST" action="{{ route('verification.send') }}">
    @csrf
    <button type="submit">Renvoyer l'email</button>
</form>

{{-- Permet de se déconnecter (par exemple si l'email saisi à l'inscription était faux) --}}
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Se déconnecter</button>
</form>
