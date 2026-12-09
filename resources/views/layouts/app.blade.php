<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'RC BANK') - RC BANK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @stack('styles')
    <style>
        body { background: #f4f6f9; }
        .navbar-brand { font-weight: 700; letter-spacing: .04em; }
        .card { border: 0; box-shadow: 0 .15rem .7rem rgba(20, 35, 55, .07); }
        .table th { color: #536273; font-size: .83rem; text-transform: uppercase; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">RC BANK</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navigation" aria-label="Ouvrir le menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navigation">
            <div class="navbar-nav ms-auto">
                <a class="nav-link {{ request()->routeIs('comptes.*') ? 'active' : '' }}" href="{{ route('comptes.index') }}">Comptes</a>
                <a class="nav-link {{ request()->routeIs('clients.*') ? 'active' : '' }}" href="{{ route('clients.index') }}">Clients</a>
                <a class="nav-link {{ request()->routeIs('agences.*') ? 'active' : '' }}" href="{{ route('agences.index') }}">Agences</a>
            </div>
        </div>
    </div>
</nav>
<main class="container py-4">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Vérifiez les informations :</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('[data-capitalize-words]').forEach((field) => {
        field.addEventListener('input', () => {
            field.value = field.value.split(/(\s+)/u).map((word) => {
                if (!/^\p{L}/u.test(word)) return word;
                const letters = Array.from(word);
                return letters[0].toLocaleUpperCase('fr-FR') + letters.slice(1).join('');
            }).join('');
        });
    });
</script>
@stack('scripts')
</body>
</html>
