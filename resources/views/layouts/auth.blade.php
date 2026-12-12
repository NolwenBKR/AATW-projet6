<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('titre') | QR Studio</title>
<link rel="stylesheet" href="{{ asset('css/qr-studio-auth.css') }}">
</head>
<body>
<div class="auth-shell">
<aside class="auth-side">
<a class="brand" href="{{ url('/') }}"><span class="mark" aria-hidden="true">▦</span> QR Studio</a>
<div class="pitch"><span class="eyebrow">UN LIEN. MILLE POSSIBILITÉS.</span><h1>Connectez le monde physique au digital.</h1><p>Créez, personnalisez et gérez vos QR codes. Retrouvez vos statistiques et maîtrisez leur diffusion.</p><div class="symbols" aria-hidden="true"><span>▦</span><span>↗</span><span>◎</span></div></div>
<small>Projet AATW 6</small>
</aside>
<main class="auth-main"><div class="auth-card">
<a class="back" href="{{ url('/') }}">← Retour à l’accueil</a>
<header><span class="eyebrow">VOTRE ESPACE</span><h1>@yield('titre')</h1><p>@yield('intro')</p></header>
@if(session('status'))<div class="notice success" role="status">{{ session('status') }}</div>@endif
@if($errors->any())<div class="notice error" role="alert"><strong>Veuillez vérifier les informations.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('contenu')
</div></main></div>
</body>
</html>
