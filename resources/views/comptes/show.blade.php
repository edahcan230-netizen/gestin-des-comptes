@extends('layouts.app')
@section('title', 'Compte '.$compte->numero_compte)
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div><a href="{{ route('comptes.index') }}" class="text-decoration-none">← Comptes</a><h1 class="h3 mt-2 mb-1">Compte {{ $compte->numero_compte }}</h1><span class="badge {{ $compte->actif ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $compte->actif ? 'Actif' : 'Clôturé' }}</span></div>
    @if($compte->actif)<div class="d-flex gap-2"><a class="btn btn-outline-primary" href="{{ route('comptes.edit', $compte) }}">Modifier</a><form method="POST" action="{{ route('comptes.cloturer', $compte) }}" onsubmit="return confirm('Clôturer ce compte ?')">@csrf<button class="btn btn-warning">Clôturer</button></form><form method="POST" action="{{ route('comptes.destroy', $compte) }}" onsubmit="return confirm('Supprimer définitivement ce compte et son historique ?')">@csrf @method('DELETE')<button class="btn btn-outline-danger">Supprimer</button></form></div>@endif
</div>
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card h-100"><div class="card-body"><div class="text-secondary small">Type</div><strong>{{ $compte instanceof \App\Models\CompteCourant ? 'Compte courant' : 'Compte épargne' }}</strong></div></div></div>
    <div class="col-md-3"><div class="card h-100"><div class="card-body"><div class="text-secondary small">Agence</div><strong>{{ $compte->agence->designation }}</strong></div></div></div>
    <div class="col-md-3"><div class="card h-100"><div class="card-body"><div class="text-secondary small">Solde</div><strong>{{ number_format((float)$compte->solde, 2, ',', ' ') }}</strong></div></div></div>
    <div class="col-md-3"><div class="card h-100"><div class="card-body"><div class="text-secondary small">{{ $compte instanceof \App\Models\CompteCourant ? 'Prêt' : 'Taux' }}</div><strong>{{ $compte instanceof \App\Models\CompteCourant ? ($compte->autorise_pret ? 'Autorisé' : 'Non autorisé') : $compte->taux.' %' }}</strong></div></div></div>
</div>
@if($compte instanceof \App\Models\CompteCourant)
<div class="card mb-4"><div class="card-body">
    <h2 class="h5 mb-3">Suivi des prêts</h2>
    <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Prêt</th><th>Montant initial</th><th>Reste à rembourser</th><th>Remboursement</th></tr></thead><tbody>
    @forelse($compte->prets as $pret)
        <tr>
            <td class="fw-semibold">Prêt n° {{ $pret->id }}</td>
            <td>{{ number_format((float) $pret->montant_initial, 2, ',', ' ') }}</td>
            <td>{{ number_format((float) $pret->reste_a_rembourser, 2, ',', ' ') }}</td>
            <td>
                @if((float) $pret->reste_a_rembourser <= 0)
                    <span class="badge text-bg-success">Remboursé</span>
                @elseif($compte->actif)
                    <form class="d-flex align-items-center gap-2" method="POST" action="{{ route('comptes.operations.store', $compte) }}">
                        @csrf
                        <input type="hidden" name="type" value="remboursement">
                        <input type="hidden" name="pret_id" value="{{ $pret->id }}">
                        <label class="visually-hidden" for="remboursement-{{ $pret->id }}">Montant à rembourser pour le prêt {{ $pret->id }}</label>
                        <input id="remboursement-{{ $pret->id }}" name="montant" type="number" step="0.01" min="0.01" max="{{ $pret->reste_a_rembourser }}" class="form-control" style="max-width: 150px" required value="{{ old('pret_id') == $pret->id ? old('montant') : '' }}">
                        <button class="btn btn-sm btn-outline-primary">Rembourser</button>
                    </form>
                @else
                    <span class="text-secondary">Compte clôturé</span>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center text-secondary py-3">Aucun prêt enregistré pour ce compte.</td></tr>
    @endforelse
    </tbody></table></div>
</div></div>
@endif
@if($compte->actif)
<div class="card mb-4"><div class="card-body"><h2 class="h5">Enregistrer {{ $compte instanceof \App\Models\CompteCourant ? 'un prêt' : 'une épargne' }}</h2>
    @if($compte instanceof \App\Models\CompteCourant && !$compte->autorise_pret)<p class="text-secondary mb-0">Les prêts ne sont pas autorisés sur ce compte.</p>
    @else<form class="row g-2 align-items-end" method="POST" action="{{ route('comptes.operations.store', $compte) }}">@csrf<div class="col-auto"><label for="montant" class="form-label">Montant</label><input id="montant" name="montant" type="number" step="0.01" min="0.01" max="1000000000000" class="form-control" required value="{{ old('montant') }}"></div><div class="col-auto"><button class="btn btn-primary">Valider l’opération</button></div></form>@endif
</div></div>
@endif
<div class="row g-4">
<div class="col-lg-6"><div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 mb-0">Titulaires</h2>@if($compte->actif)<button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#ajout-titulaire">Ajouter un titulaire</button>@endif</div>
@if($compte->actif)<div class="collapse mb-3" id="ajout-titulaire"><div class="card"><div class="card-body"><form method="POST" action="{{ route('comptes.titulaires.store', $compte) }}">@csrf
    <label class="form-label" for="client_id">Client actif</label><select id="client_id" name="client_id" class="form-select mb-3" required><option value="">Choisir un client</option>@foreach($clientsDisponibles as $client)<option value="{{ $client->id }}">{{ $client->prenom }} {{ $client->nom }} ({{ $client->numero }})</option>@endforeach</select>
    @if($compte->clients->contains(fn($client) => $client->pivot->titulaire_principal))<div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="titulaire_principal" value="1" id="titulaire_principal"><label class="form-check-label" for="titulaire_principal">Remplacer le titulaire principal actuel</label></div>@endif
    <button class="btn btn-primary" @disabled($clientsDisponibles->isEmpty())>Ajouter</button>
</form></div></div></div>@endif
<div class="card"><ul class="list-group list-group-flush">
@forelse($compte->clients as $client)<li class="list-group-item d-flex justify-content-between"><span>{{ $client->prenom }} {{ $client->nom }} <small class="text-secondary">({{ $client->numero }})</small></span><span class="badge {{ $client->pivot->titulaire_principal ? 'text-bg-primary' : 'text-bg-light' }}">{{ $client->pivot->titulaire_principal ? 'Principal' : 'Co-titulaire' }}</span></li>
@empty<li class="list-group-item text-secondary">Aucun titulaire associé.</li>@endforelse
</ul></div></div>
<div class="col-lg-6"><h2 class="h5 mb-3">Historique des opérations</h2><div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Date</th><th>Opération</th><th>Montant</th><th>Solde après</th></tr></thead><tbody>
@forelse($compte->operations as $operation)<tr><td>{{ $operation->created_at->format('d/m/Y H:i') }}</td><td>{{ ucfirst($operation->type) }}@if($operation->pret) <small class="text-secondary">(Prêt n° {{ $operation->pret->id }})</small>@endif</td><td>{{ number_format((float)$operation->montant, 2, ',', ' ') }}</td><td>{{ number_format((float)$operation->solde_apres, 2, ',', ' ') }}</td></tr>
@empty<tr><td colspan="4" class="text-center py-4 text-secondary">Aucune opération.</td></tr>@endforelse
</tbody></table></div></div></div>
</div>
@endsection
