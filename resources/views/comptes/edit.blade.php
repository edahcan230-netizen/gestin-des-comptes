@extends('layouts.app')
@section('title', 'Modifier un compte')
@section('content')
<div class="mb-4"><a href="{{ route('comptes.show', $compte) }}" class="text-decoration-none">← Détails du compte</a><h1 class="h3 mt-2">Modifier le compte</h1></div>
<div class="card"><div class="card-body p-4">
<form action="{{ route('comptes.update', $compte) }}" method="POST">@csrf @method('PUT')
    <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label" for="numero_compte">Numéro de compte</label><input id="numero_compte" name="numero_compte" class="form-control" maxlength="30" required value="{{ old('numero_compte', $compte->numero_compte) }}"></div>
        <div class="col-md-6 mb-3"><label class="form-label" for="date_creation">Date de création</label><input id="date_creation" name="date_creation" type="date" class="form-control" required value="{{ old('date_creation', $compte->date_creation->format('Y-m-d')) }}"></div>
        <div class="col-md-6 mb-3"><label class="form-label" for="agence_code">Agence ouverte</label><select id="agence_code" name="agence_code" class="form-select" required>@foreach($agences as $agence)<option value="{{ $agence->code }}" @selected(old('agence_code', $compte->agence_code) === $agence->code)>{{ $agence->designation }} ({{ $agence->code }})</option>@endforeach</select></div>
        @if($compte instanceof \App\Models\CompteCourant)
        <div class="col-md-6 mb-3"><div class="form-check mt-4"><input type="hidden" name="autorise_pret" value="0"><input id="autorise_pret" name="autorise_pret" type="checkbox" class="form-check-input" value="1" @checked(old('autorise_pret', $compte->autorise_pret))><label for="autorise_pret" class="form-check-label">Prêts autorisés</label></div></div>
        @else
        <div class="col-md-6 mb-3"><label class="form-label" for="taux">Taux d’épargne (%)</label><input id="taux" name="taux" type="number" step="0.01" min="0" max="100" class="form-control" required value="{{ old('taux', $compte->taux) }}"></div>
        @endif
    </div>
    <button class="btn btn-primary">Enregistrer</button><a href="{{ route('comptes.show', $compte) }}" class="btn btn-outline-secondary">Annuler</a>
</form>
</div></div>
@endsection
