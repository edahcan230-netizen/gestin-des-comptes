@extends('layouts.app')
@section('title', 'Créer un compte')
@section('content')
<div class="mb-4"><a href="{{ route('comptes.index') }}" class="text-decoration-none">← Comptes</a><h1 class="h3 mt-2">Créer un compte</h1></div>
@if($agences->isEmpty() || $clients->isEmpty())
<div class="alert alert-warning">La création requiert au moins une agence ouverte et un client actif.
    @if($agences->isEmpty())<a href="{{ route('agences.create') }}">Créer une agence</a>@endif
    @if($clients->isEmpty())<a href="{{ route('clients.create') }}">Créer un client</a>@endif
</div>
@endif
<div class="card"><div class="card-body p-4">
<form action="{{ route('comptes.store') }}" method="POST">@csrf
    <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label" for="numero_compte">Numéro de compte</label><input id="numero_compte" name="numero_compte" class="form-control" maxlength="30" required value="{{ old('numero_compte') }}"></div>
        <div class="col-md-6 mb-3"><label class="form-label" for="date_creation">Date de création</label><input id="date_creation" name="date_creation" type="date" class="form-control" required value="{{ old('date_creation', now()->toDateString()) }}"></div>
        <div class="col-md-6 mb-3"><label class="form-label" for="agence_code">Agence</label><select id="agence_code" name="agence_code" class="form-select" required><option value="">Sélectionner une agence ouverte</option>@foreach($agences as $agence)<option value="{{ $agence->code }}" @selected(old('agence_code') === $agence->code)>{{ $agence->designation }} ({{ $agence->code }})</option>@endforeach</select></div>
        <div class="col-md-6 mb-3"><label class="form-label" for="client_id">Titulaire principal</label><select id="client_id" name="client_id" class="form-select" required><option value="">Sélectionner un client actif</option>@foreach($clients as $client)<option value="{{ $client->id }}" @selected((string)old('client_id') === (string)$client->id)>{{ $client->prenom }} {{ $client->nom }} — {{ $client->numero }}</option>@endforeach</select></div>
        <div class="col-md-6 mb-3"><label class="form-label" for="type">Type de compte</label><select id="type" name="type" class="form-select" required><option value="courant" @selected(old('type', 'courant') === 'courant')>Courant</option><option value="epargne" @selected(old('type') === 'epargne')>Épargne</option></select></div>
        <div id="pret-field" class="col-md-6 mb-3"><div class="form-check mt-4"><input type="hidden" name="autorise_pret" value="0"><input id="autorise_pret" name="autorise_pret" type="checkbox" class="form-check-input" value="1" @checked(old('autorise_pret'))><label for="autorise_pret" class="form-check-label">Prêts autorisés</label></div></div>
        <div id="taux-field" class="col-md-6 mb-3"><label class="form-label" for="taux">Taux d’épargne (%)</label><input id="taux" name="taux" type="number" step="0.01" min="0" max="100" class="form-control" value="{{ old('taux', '0.00') }}"></div>
    </div>
    <p class="small text-secondary">Le solde initial est de 0.00. Le titulaire principal est obligatoire.</p>
    <button class="btn btn-primary" @disabled($agences->isEmpty() || $clients->isEmpty())>Créer le compte</button><a href="{{ route('comptes.index') }}" class="btn btn-outline-secondary">Annuler</a>
</form>
</div></div>
@push('scripts')
<script>
    const typeSelect = document.getElementById('type');
    const pretField = document.getElementById('pret-field');
    const tauxField = document.getElementById('taux-field');
    function updateTypeFields() {
        const courant = typeSelect.value === 'courant';
        pretField.hidden = !courant;
        tauxField.hidden = courant;
        document.getElementById('autorise_pret').disabled = !courant;
        document.getElementById('taux').required = !courant;
    }
    typeSelect.addEventListener('change', updateTypeFields);
    updateTypeFields();
</script>
@endpush
@endsection
