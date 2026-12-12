@extends('layouts.auth')
@section('titre','Mot de passe oublié ?')
@section('intro','Renseignez votre e-mail pour recevoir un lien de réinitialisation.')
@section('contenu')
<form method="POST" action="{{ route('password.email') }}" class="stack">
    @csrf
    <label for="email">Adresse e-mail<input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nom@exemple.com" autocomplete="email" required></label>
    <button class="btn" type="submit">Envoyer le lien</button>
</form>
<p class="bottom"><a href="{{ route('login') }}">← Retour à la connexion</a></p>
@endsection
