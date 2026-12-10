<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('titre', 'Plateforme QR')</title>
  <style>
    body{font-family:sans-serif;margin:0;background:#f5f6fa;color:#222}
    nav{background:#1f2937;padding:12px 20px;display:flex;flex-wrap:wrap;gap:16px;align-items:center}
    nav a,nav button{color:#fff;text-decoration:none;background:none;border:0;font-size:1rem;cursor:pointer;padding:0}
    nav form{margin:0;margin-left:auto}
    main{padding:20px;max-width:1100px;margin:0 auto}
    .card{background:#fff;padding:16px;border-radius:8px;margin-bottom:16px}
    .ok{background:#e6f6ea;border:1px solid #9bd3a8;padding:10px;border-radius:6px;margin-bottom:12px}
    .err{background:#fdecec;border:1px solid #e3a3a3;padding:10px;border-radius:6px;margin-bottom:12px}
    label{display:block;margin:10px 0 4px;font-weight:bold}
    input[type=text],input[type=url],input[type=email],input[type=number],input[type=date],select,textarea{width:100%;max-width:480px;padding:8px;box-sizing:border-box}
    table{width:100%;border-collapse:collapse}
    th,td{padding:8px;border-bottom:1px solid #eee;text-align:left;vertical-align:middle}
    .table-wrap{overflow-x:auto}
    .btn{display:inline-block;padding:8px 14px;background:#2563eb;color:#fff;border:0;border-radius:6px;cursor:pointer;text-decoration:none;font-size:.95rem}
    .btn-sec{background:#6b7280}
    .btn-danger{background:#dc2626}
    .badge{padding:2px 8px;border-radius:10px;font-size:.8rem;color:#fff}
    .ACTIF{background:#16a34a}.INACTIF{background:#6b7280}.EXPIRE{background:#dc2626}
    .inline{display:inline-flex;gap:6px;align-items:center;margin:2px 0}
    .inline input[type=number]{width:90px}
  </style>
</head>
<body>
<nav>
  <a href="{{ route('codes.index') }}">Mes codes</a>
  <a href="{{ route('codes.create') }}">Nouveau QR code</a>
  <a href="{{ route('dashboard') }}">Tableau de bord</a>
  <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Déconnexion</button>
  </form>
</nav>
<main>
  @if (session('status')) <div class="ok">{{ session('status') }}</div> @endif
  @if ($errors->any())
    <div class="err">
      @foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach
    </div>
  @endif
  @yield('contenu')
</main>
</body>
</html>
