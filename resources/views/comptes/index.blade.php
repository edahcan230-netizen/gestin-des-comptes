@extends('layouts.app')
@section('title', 'Comptes')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><h1 class="h3 mb-1">Comptes</h1><p class="text-secondary mb-0">Comptes courants et comptes épargne</p></div><a class="btn btn-primary" href="{{ route('comptes.create') }}">Nouveau compte</a></div>
<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Numéro</th><th>Type</th><th>Agence</th><th>Titulaire principal</th><th>Solde</th><th>État</th><th></th></tr></thead><tbody>
@forelse($comptes as $compte)
<tr><td class="fw-semibold">{{ $compte->numero_compte }}</td><td>{{ $compte instanceof \App\Models\CompteCourant ? 'Courant' : 'Épargne' }}</td><td>{{ $compte->agence->designation }}</td><td>{{ $compte->clients->firstWhere('pivot.titulaire_principal', true)?->prenom }} {{ $compte->clients->firstWhere('pivot.titulaire_principal', true)?->nom }}</td><td>{{ number_format((float)$compte->solde, 2, ',', ' ') }}</td><td><span class="badge {{ $compte->actif ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $compte->actif ? 'Actif' : 'Clôturé' }}</span></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('comptes.show', $compte) }}">Détails</a></td></tr>
@empty<tr><td colspan="7" class="text-center py-4 text-secondary">Aucun compte enregistré.</td></tr>@endforelse
</tbody></table></div></div>
@include('partials.pagination', ['records' => $comptes])
@endsection
