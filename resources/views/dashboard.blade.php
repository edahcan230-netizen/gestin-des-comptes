@extends('layouts.app')
@section('title', 'Accueil')
@push('styles')
<style>
    .dashboard-hero { background: #123d32; color: #fff; border-radius: .65rem; border-left: 4px solid #e6c46e; }
    .dashboard-hero h1 { font-family: Georgia, 'Times New Roman', serif; font-weight: 400; letter-spacing: 0; }
    .dashboard-stat { min-height: 132px; border-left: 3px solid #d5a642; }
    .dashboard-stat .stat-value { font-size: 1.65rem; font-weight: 650; color: #183c32; overflow-wrap: anywhere; }
    .dashboard-stat .stat-label { color: #617168; font-size: .82rem; }
    .dashboard-date { color: rgba(255,255,255,.72); }
    .dashboard-tools { gap: .5rem; }
    .dashboard-filter.active { color: #fff; background: #123d32; border-color: #123d32; }
    .dashboard-account-row[hidden] { display: none; }
    .dashboard-table thead th { white-space: nowrap; }
    @media (max-width: 575.98px) {
        .dashboard-hero { border-radius: .4rem; }
        .dashboard-hero .btn { width: 100%; }
        .dashboard-stat { min-height: 116px; }
        .dashboard-stat .stat-value { font-size: 1.35rem; }
    }
</style>
@endpush
@section('content')
<section class="dashboard-hero p-4 p-lg-5 mb-4">
    <div class="row align-items-end g-4 position-relative" style="z-index: 1">
        <div class="col-lg-8">
            <p class="text-uppercase small fw-semibold mb-2" style="color: #e6c46e; letter-spacing: .08em">RC Bank · Pilotage</p>
            <h1 class="display-6 mb-2">Votre activité, en un coup d’œil.</h1>
            <p id="dashboard-date" class="dashboard-date mb-0">Gestion des comptes et des clients</p>
        </div>
        <div class="col-lg-4 d-flex flex-column flex-sm-row justify-content-lg-end gap-2">
            <a class="btn btn-warning fw-semibold" href="{{ route('comptes.create') }}">＋ Nouveau compte</a>
            <a class="btn btn-outline-light" href="{{ route('clients.create') }}">Ajouter un client</a>
        </div>
    </div>
</section>

<section class="row g-3 mb-4" aria-label="Indicateurs clés">
    <div class="col-6 col-xl-3">
        <div class="dashboard-stat bg-white shadow-sm rounded-2 p-3 h-100">
            <div class="stat-label">Comptes actifs</div>
            <div class="stat-value mt-2">{{ number_format($comptesActifs, 0, ',', ' ') }}</div>
            <div class="small text-secondary mt-1">sur {{ number_format($totalComptes, 0, ',', ' ') }} comptes · {{ $tauxComptesActifs }} % actifs</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="dashboard-stat bg-white shadow-sm rounded-2 p-3 h-100" style="border-left-color: #4b9c84">
            <div class="stat-label">Clients actifs</div>
            <div class="stat-value mt-2">{{ number_format($clientsActifs, 0, ',', ' ') }}</div>
            <a class="small text-secondary" href="{{ route('clients.index') }}">Consulter les clients</a>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="dashboard-stat bg-white shadow-sm rounded-2 p-3 h-100" style="border-left-color: #d7785a">
            <div class="stat-label">Agences ouvertes</div>
            <div class="stat-value mt-2">{{ number_format($agencesOuvertes, 0, ',', ' ') }}</div>
            <a class="small text-secondary" href="{{ route('agences.index') }}">Consulter les agences</a>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="dashboard-stat bg-white shadow-sm rounded-2 p-3 h-100" style="border-left-color: #6386a0">
            <div class="stat-label">Encours des comptes actifs</div>
            <div class="stat-value mt-2">{{ number_format((float) $soldeTotal, 2, ',', ' ') }}</div>
            <div class="small text-secondary mt-1">FCFA</div>
        </div>
    </div>
</section>

<section class="mb-5" aria-labelledby="recent-accounts-title">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-3">
        <div>
            <h2 id="recent-accounts-title" class="h5 mb-1">Comptes récents</h2>
            <p class="text-secondary small mb-0">Les {{ $comptesRecents->count() }} derniers comptes enregistrés</p>
        </div>
        <div class="d-flex flex-column flex-sm-row dashboard-tools">
            <label class="visually-hidden" for="account-search">Rechercher un compte</label>
            <input id="account-search" class="form-control" type="search" placeholder="N° compte, agence, titulaire" autocomplete="off">
            <div class="btn-group" role="group" aria-label="Filtrer par type de compte">
                <button class="btn btn-outline-secondary dashboard-filter active" type="button" data-filter="all" aria-pressed="true">Tous</button>
                <button class="btn btn-outline-secondary dashboard-filter" type="button" data-filter="courant" aria-pressed="false">Courants</button>
                <button class="btn btn-outline-secondary dashboard-filter" type="button" data-filter="epargne" aria-pressed="false">Épargne</button>
            </div>
        </div>
    </div>

    <div class="bg-white shadow-sm rounded-2 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle dashboard-table mb-0">
                <thead><tr><th class="ps-3">Compte</th><th>Type</th><th>Agence</th><th>Titulaire principal</th><th>Solde</th><th>État</th><th></th></tr></thead>
                <tbody id="account-list">
                    @forelse($comptesRecents as $compte)
                        @php($titulaire = $compte->clients->firstWhere('pivot.titulaire_principal', true))
                        <tr class="dashboard-account-row" data-account-type="{{ $compte->type }}" data-search="{{ $compte->numero_compte }} {{ $compte->agence->designation }} {{ $titulaire?->prenom }} {{ $titulaire?->nom }}">
                            <td class="ps-3 fw-semibold">{{ $compte->numero_compte }}</td>
                            <td>{{ $compte->type === \App\Models\Compte::TYPE_COURANT ? 'Courant' : 'Épargne' }}</td>
                            <td>{{ $compte->agence->designation }}</td>
                            <td>{{ $titulaire?->prenom }} {{ $titulaire?->nom }}</td>
                            <td class="text-nowrap">{{ number_format((float) $compte->solde, 2, ',', ' ') }} FCFA</td>
                            <td><span class="badge {{ $compte->actif ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $compte->actif ? 'Actif' : 'Clôturé' }}</span></td>
                            <td class="text-end pe-3"><a class="btn btn-sm btn-outline-secondary" href="{{ route('comptes.show', $compte) }}" aria-label="Voir le compte {{ $compte->numero_compte }}">Voir</a></td>
                        </tr>
                    @empty
                        <tr id="no-accounts"><td colspan="7" class="text-center text-secondary py-5">Aucun compte enregistré pour le moment.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($comptesRecents->isNotEmpty())
            <div id="no-search-results" class="text-center text-secondary py-4" hidden>Aucun compte ne correspond à votre recherche.</div>
        @endif
    </div>
</section>
<div class="d-flex justify-content-end mb-3"><a href="{{ route('comptes.index') }}" class="link-secondary">Tous les comptes →</a></div>
@endsection
@push('scripts')
<script>
    const dateNode = document.getElementById('dashboard-date');
    if (dateNode) {
        dateNode.textContent = new Intl.DateTimeFormat('fr-FR', {
            weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
        }).format(new Date());
    }

    const accountSearch = document.getElementById('account-search');
    const accountRows = [...document.querySelectorAll('.dashboard-account-row')];
    const noSearchResults = document.getElementById('no-search-results');
    let activeFilter = 'all';

    function filterAccounts() {
        const query = accountSearch.value.trim().toLocaleLowerCase('fr-FR');
        let visibleCount = 0;

        accountRows.forEach((row) => {
            const matchesType = activeFilter === 'all' || row.dataset.accountType === activeFilter;
            const matchesSearch = row.dataset.search.toLocaleLowerCase('fr-FR').includes(query);
            row.hidden = !matchesType || !matchesSearch;
            if (!row.hidden) visibleCount++;
        });

        if (noSearchResults) noSearchResults.hidden = visibleCount > 0;
    }

    accountSearch?.addEventListener('input', filterAccounts);
    document.querySelectorAll('.dashboard-filter').forEach((button) => {
        button.addEventListener('click', () => {
            activeFilter = button.dataset.filter;
            document.querySelectorAll('.dashboard-filter').forEach((filterButton) => {
                const selected = filterButton === button;
                filterButton.classList.toggle('active', selected);
                filterButton.setAttribute('aria-pressed', String(selected));
            });
            filterAccounts();
        });
    });
</script>
@endpush