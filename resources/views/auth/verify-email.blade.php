@extends('layouts.auth')
@section('titre','Vérifiez votre adresse e-mail')
@section('intro','Confirmez votre adresse pour terminer votre inscription.')
@section('contenu')
<div class="email-box"><strong>{{ auth()->user()->email }}</strong>
@if(app()->environment('local') && config('mail.default') === 'log')
<p>En mode local, le lien de vérification est enregistré dans les journaux Laravel. Aucun e-mail réel n’est envoyé.</p>
@else
<p>Un lien de vérification a été envoyé à votre adresse. Consultez votre boîte de réception et les courriers indésirables.</p>
@endif
</div>
<form method="POST" action="{{ route('verification.send') }}" class="stack">@csrf<button class="btn" type="submit">Renvoyer l’e-mail</button></form>
<form method="POST" action="{{ route('logout') }}" class="bottom">@csrf<button class="link-button" type="submit">Se déconnecter</button></form>
@endsection
