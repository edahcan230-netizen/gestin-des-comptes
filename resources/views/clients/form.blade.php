<form action="{{ $action }}" method="POST">
    @csrf
    @if ($method !== 'POST') @method($method) @endif
    <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label" for="numero">Numéro client</label><input id="numero" name="numero" class="form-control" maxlength="30" required value="{{ old('numero', $client->numero) }}"></div>
        <div class="col-md-6 mb-3"><label class="form-label" for="date_inscrit">Date d’inscription</label><input id="date_inscrit" name="date_inscrit" type="date" class="form-control" required value="{{ old('date_inscrit', $client->date_inscrit?->format('Y-m-d') ?? now()->toDateString()) }}"></div>
        <div class="col-md-6 mb-3"><label class="form-label" for="nom">Nom</label><input id="nom" name="nom" class="form-control" maxlength="100" required data-capitalize-words value="{{ old('nom', $client->nom) }}"></div>
        <div class="col-md-6 mb-3"><label class="form-label" for="prenom">Prénom</label><input id="prenom" name="prenom" class="form-control" maxlength="100" required data-capitalize-words value="{{ old('prenom', $client->prenom) }}"></div>
        <div class="col-md-6 mb-3"><label class="form-label" for="lieu_naissance">Lieu de naissance</label><input id="lieu_naissance" name="lieu_naissance" class="form-control" maxlength="150" required data-capitalize-words value="{{ old('lieu_naissance', $client->lieu_naissance) }}"></div>
        <div class="col-md-6 mb-3"><label class="form-label" for="date_naissance">Date de naissance</label><input id="date_naissance" name="date_naissance" type="date" class="form-control" max="{{ now()->subDay()->toDateString() }}" required value="{{ old('date_naissance', $client->date_naissance?->format('Y-m-d')) }}"></div>
    </div>
    <p class="small text-secondary">Tout nouveau client est créé actif. La désactivation se fait depuis sa fiche.</p>
    <button class="btn btn-primary">Enregistrer</button><a class="btn btn-outline-secondary" href="{{ $client->exists ? route('clients.show', $client) : route('clients.index') }}">Annuler</a>
</form>
