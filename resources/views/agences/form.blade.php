<form action="{{ $action }}" method="POST">
    @csrf
    @if ($method !== 'POST') @method($method) @endif
    <div class="mb-3">
        <label for="code" class="form-label">Code agence</label>
        <input id="code" name="code" class="form-control" maxlength="20" required value="{{ old('code', $agence->code) }}" @readonly($agence->exists && $agence->comptes()->exists())>
        @if ($agence->exists && $agence->comptes()->exists())<div class="form-text">Le code ne peut pas être changé après la création de comptes.</div>@endif
    </div>
    <div class="mb-4"><label for="designation" class="form-label">Désignation</label><input id="designation" name="designation" class="form-control" maxlength="150" required data-capitalize-words value="{{ old('designation', $agence->designation) }}"></div>
    <button class="btn btn-primary">Enregistrer</button>
    <a class="btn btn-outline-secondary" href="{{ $agence->exists ? route('agences.show', $agence) : route('agences.index') }}">Annuler</a>
</form>
