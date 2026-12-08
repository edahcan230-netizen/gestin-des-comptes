@extends('layouts.app')
@section('title', $client->prenom.' '.$client->nom)
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div><a href="{{ route('clients.index') }}" class="text-decoration-none">← Clients</a><h1 class="h3 mt-2 mb-1">{{ $client->prenom }} {{ $client->nom }}</h1><span class="text-secondary">N° {{ $client->numero }}</span></div>
    <div class="d-flex gap-2">
        @if($client->actif)<a href="{{ route('clients.edit', $client) }}" class="btn btn-outline-primary">Modifier</a><form method="POST" action="{{ route('clients.desactiver', $client) }}" onsubmit="return confirm('Désactiver ce client ?')">@csrf<button class="btn btn-warning">Désactiver</button></form>@endif
        @if($client->comptes->isEmpty())<form method="POST" action="{{ route('clients.destroy', $client) }}" onsubmit="return confirm('Supprimer ce client ?')">@csrf @method('DELETE')<button class="btn btn-outline-danger">Supprimer</button></form>@endif
    </div>
</div>
<div class="card mb-4"><div class="card-body"><div class="row g-3">
<div class="col-md-3"><div class="text-secondary small">État</div><strong>{{ $client->actif ? 'Actif' : 'Désactivé le '.$client->date_desactivation->format('d/m/Y') }}</strong></div>
<div class="col-md-3"><div class="text-secondary small">Date de naissance</div><strong>{{ $client->date_naissance->format('d/m/Y') }}</strong></div>
<div class="col-md-3"><div class="text-secondary small">Lieu de naissance</div><strong>{{ $client->lieu_naissance }}</strong></div>
<div class="col-md-3"><div class="text-secondary small">Inscrit le</div><strong>{{ $client->date_inscrit->format('d/m/Y') }}</strong></div>
</div></div></div>
<h2 class="h5 mb-3">Comptes associés</h2><div class="card"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Numéro</th><th>Type</th><th>Agence</th><th>Titularité</th><th>État</th><th></th></tr></thead><tbody>
@forelse($client->comptes as $compte)<tr><td>{{ $compte->numero_compte }}</td><td>{{ ucfirst($compte->type) }}</td><td>{{ $compte->agence->designation }}</td><td>{{ $compte->pivot->titulaire_principal ? 'Principal' : 'Co-titulaire' }}</td><td>{{ $compte->actif ? 'Actif' : 'Clôturé' }}</td><td><a href="{{ route('comptes.show', $compte) }}">Voir</a></td></tr>
@empty<tr><td colspan="6" class="text-center py-4 text-secondary">Ce client n’est titulaire d’aucun compte.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
