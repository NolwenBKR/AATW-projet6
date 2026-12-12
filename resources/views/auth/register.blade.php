@extends('layouts.auth')
@section('titre','Créer un compte')
@section('intro','Commencez à créer et gérer vos QR codes.')
@section('contenu')
<form method="POST" action="{{ route('register') }}" class="stack">
    @csrf
    <label for="nom">Nom complet<input type="text" id="nom" name="nom" value="{{ old('nom') }}" placeholder="Nom et prénom" autocomplete="name" maxlength="100" required></label>
    <label for="email">Adresse e-mail<input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nom@exemple.com" autocomplete="email" maxlength="150" required></label>
    <label for="password">Mot de passe<input type="password" id="password" name="password" placeholder="Votre mot de passe" autocomplete="new-password" minlength="8" required><small>8 caractères minimum, une majuscule, une minuscule et un chiffre.</small></label>
    <label for="password_confirmation">Confirmer le mot de passe<input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirmez le mot de passe" autocomplete="new-password" required></label>
    <button class="btn" type="submit">Créer mon compte →</button>
</form>
<p class="bottom">Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a></p>
@endsection
