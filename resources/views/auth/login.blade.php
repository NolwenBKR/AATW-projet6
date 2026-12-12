@extends('layouts.auth')
@section('titre','Bienvenue !')
@section('intro','Connectez-vous pour retrouver vos QR codes.')
@section('contenu')
<form method="POST" action="{{ route('login') }}" class="stack">
    @csrf
    <label for="email">Adresse e-mail<input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nom@exemple.com" autocomplete="email" required></label>
    <label for="password">Mot de passe<input type="password" id="password" name="password" placeholder="Votre mot de passe" autocomplete="current-password" required></label>
    <div class="between"><label class="check"><input type="checkbox" name="remember"> Se souvenir de moi</label><a href="{{ route('password.request') }}">Mot de passe oublié ?</a></div>
    <button class="btn" type="submit">Connexion →</button>
</form>
<p class="bottom">Pas encore de compte ? <a href="{{ route('register') }}">Créer un compte</a></p>
@endsection
