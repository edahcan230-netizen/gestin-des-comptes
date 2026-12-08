@extends('layouts.app')
@section('title', $agence->designation)
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div><a href="{{ route('agences.index') }}" class="text-decoration-none">← Agences</a><h1 class="h3 mt-2 mb-1">{{ $agence->designation }}</h1><span class="text-secondary">Code : {{ $agence->code }}</span></div>
    <div class="d-flex gap-2">
        @if (!$agence->estCloturee())<a class="btn btn-outline-primary" href="{{ route('agences.edit', $agence) }}">Modifier</a>
            <form method="POST" action="{{ route('agences.cloturer', $agence) }}" onsubmit="return confirm('Clôturer cette agence ?')">@csrf<button class="btn btn-warning">Clôturer</button></form>
        @endif
        @if ($agence->comptes->isEmpty())<form method="POST" action="{{ route('agences.destroy', $agence) }}" onsubmit="return confirm('Supprimer cette agence ?')">@csrf @method('DELETE')<button class="btn btn-outline-danger">Supprimer</button></form>@endif
    </div>
</div>
<div class="card mb-4"><div class="card-body d-flex gap-5"><div><div class="text-secondary small">État</div><strong>{{ $agence->estCloturee() ? 'Clôturée le '.$agence->date_cloture->format('d/m/Y') : 'Ouverte' }}</strong></div><div><div class="text-secondary small">Comptes associés</div><strong>{{ $agence->comptes->count() }}</strong></div></div></div>
<h2 class="h5 mb-3">Comptes de l’agence</h2>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Numéro</th><th>Type</th><th>Solde</th><th>État</th><th></th></tr></thead><tbody>
@forelse($agence->comptes as $compte)<tr><td>{{ $compte->numero_compte }}</td><td>{{ ucfirst($compte->type) }}</td><td>{{ number_format((float)$compte->solde, 2, ',', ' ') }}</td><td>{{ $compte->actif ? 'Actif' : 'Clôturé' }}</td><td><a href="{{ route('comptes.show', $compte) }}">Voir</a></td></tr>
@empty<tr><td colspan="5" class="text-center py-4 text-secondary">Aucun compte dans cette agence.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
