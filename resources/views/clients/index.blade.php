@extends('layouts.app')
@section('title', 'Clients')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><h1 class="h3 mb-1">Clients</h1><p class="text-secondary mb-0">Dossiers et état des clients</p></div><a class="btn btn-primary" href="{{ route('clients.create') }}">Nouveau client</a></div>
<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Numéro</th><th>Nom</th><th>Date d’inscription</th><th>Comptes</th><th>État</th><th></th></tr></thead><tbody>
@forelse($clients as $client)
<tr><td>{{ $client->numero }}</td><td>{{ $client->prenom }} {{ $client->nom }}</td><td>{{ $client->date_inscrit->format('d/m/Y') }}</td><td>{{ $client->comptes_count }}</td><td><span class="badge {{ $client->actif ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $client->actif ? 'Actif' : 'Désactivé' }}</span></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('clients.show', $client) }}">Détails</a></td></tr>
@empty<tr><td colspan="6" class="text-center py-4 text-secondary">Aucun client enregistré.</td></tr>@endforelse
</tbody></table></div></div>
@include('partials.pagination', ['records' => $clients])
@endsection
