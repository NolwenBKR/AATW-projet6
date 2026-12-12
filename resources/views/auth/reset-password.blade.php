@extends('layouts.auth')
@section('titre','Nouveau mot de passe')
@section('intro','Choisissez un nouveau mot de passe sécurisé.')
@section('contenu')
<form method="POST" action="{{ route('password.update') }}" class="stack">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <label for="email">Adresse e-mail<input type="email" id="email" name="email" value="{{ old('email', $email) }}" placeholder="nom@exemple.com" autocomplete="email" required></label>
    <label for="password">Nouveau mot de passe<input type="password" id="password" name="password" placeholder="Nouveau mot de passe" autocomplete="new-password" required></label>
    <label for="password_confirmation">Confirmer le mot de passe<input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required></label>
    <button class="btn" type="submit">Modifier le mot de passe</button>
</form>
@endsection
