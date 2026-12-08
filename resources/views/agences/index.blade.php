@extends('layouts.app')

@section('title', 'Agences')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="h3 mb-1">Agences</h1><p class="text-secondary mb-0">Gestion des agences RC BANK</p></div>
    <a class="btn btn-primary" href="{{ route('agences.create') }}">Nouvelle agence</a>
</div>
<div class="card"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Code</th><th>Désignation</th><th>Comptes</th><th>État</th><th></th></tr></thead>
        <tbody>
        @forelse ($agences as $agence)
            <tr>
                <td class="fw-semibold">{{ $agence->code }}</td><td>{{ $agence->designation }}</td>
                <td>{{ $agence->comptes_count }}</td>
                <td><span class="badge {{ $agence->estCloturee() ? 'text-bg-secondary' : 'text-bg-success' }}">{{ $agence->estCloturee() ? 'Clôturée' : 'Ouverte' }}</span></td>
                <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('agences.show', $agence) }}">Détails</a></td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center py-4 text-secondary">Aucune agence enregistrée.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
@include('partials.pagination', ['records' => $agences])
@endsection
